<?php

namespace Tests\Feature;

use App\Models\Aluno;
use App\Models\AlunoFace;
use App\Models\Filial;
use App\Models\GaleriaFoto;
use App\Models\ListaPresenca;
use App\Models\Presenca;
use App\Models\User;
use App\Support\PresencaService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ReconhecimentoFacialTest extends TestCase
{
    use RefreshDatabase;

    private const PNG_1X1 = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAFgwJ/lK3Q6wAAAABJRU5ErkJggg==';

    private function criarFilial(string $nome): Filial
    {
        return Filial::create([
            'nome' => $nome,
            'status' => 'ativo',
            'is_filial' => true,
        ]);
    }

    private function criarProfessor(Filial $filial): User
    {
        return User::create([
            'name' => 'Professor ' . $filial->nome,
            'email' => 'prof-' . uniqid() . '@avante.test',
            'password' => Hash::make('password123'),
            'role' => 'professor',
            'filial_id' => $filial->id,
        ]);
    }

    private function criarAdmin(): User
    {
        return User::create([
            'name' => 'Super Admin',
            'email' => 'admin-' . uniqid() . '@avante.test',
            'password' => Hash::make('password123'),
            'role' => 'super_admin',
            'filial_id' => null,
        ]);
    }

    private function criarAluno(Filial $filial, array $extras = []): Aluno
    {
        return Aluno::create(array_merge([
            'nome' => 'Aluno ' . uniqid(),
            'data_inicio' => '2026-01-01',
            'status' => 'ativo',
            'filial_id' => $filial->id,
            'cpf' => (string) random_int(10000000000, 99999999999),
        ], $extras));
    }

    private function criarAlunoComAcesso(Filial $filial, array $extras = []): array
    {
        $cpf = (string) random_int(10000000000, 99999999999);
        $email = 'aluno-' . uniqid() . '@avante.test';
        $aluno = $this->criarAluno($filial, array_merge([
            'cpf' => $cpf,
            'email' => $email,
        ], $extras));
        $user = User::create([
            'name' => $aluno->nome,
            'email' => $email,
            'cpf' => $cpf,
            'password' => Hash::make('password123'),
            'role' => 'aluno',
            'filial_id' => $filial->id,
        ]);

        return [$aluno, $user];
    }

    private function criarFace(Aluno $aluno, bool $ativo = true, bool $consentido = true): AlunoFace
    {
        return AlunoFace::create([
            'aluno_id' => $aluno->id,
            'descriptor' => array_fill(0, 128, 0.123456),
            'ativo' => $ativo,
            'consentimento_aceito_em' => $consentido ? now() : null,
        ]);
    }

    private function fotoPng(string $nome = 'rosto.png'): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($nome, base64_decode(self::PNG_1X1));
    }

    private function hojeYmd(): string
    {
        return app(PresencaService::class)->hoje()->toDateString();
    }

    public function test_professor_salva_descriptor_facial_com_consentimento(): void
    {
        Storage::fake('public');
        $filial = $this->criarFilial('Matrix');
        $professor = $this->criarProfessor($filial);
        $aluno = $this->criarAluno($filial, ['nome' => 'João Face']);

        $descriptor = array_fill(0, 128, 0.25);
        $response = $this->actingAs($professor)->post(route('alunos.face.store', $aluno), [
            'foto' => $this->fotoPng(),
            'descriptor' => json_encode($descriptor),
            'consentimento' => '1',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $face = AlunoFace::where('aluno_id', $aluno->id)->firstOrFail();
        $this->assertTrue($face->ativo);
        $this->assertNotNull($face->consentimento_aceito_em);
        $this->assertSame($professor->id, $face->registrado_por_user_id);
        $this->assertCount(128, $face->descriptor);
        $this->assertNotEmpty($face->foto_arquivo);
        Storage::disk('public')->assertExists($face->foto_arquivo);

        $this->actingAs($professor)->get(route('alunos.face.foto', $aluno))->assertOk();

        $page = $this->actingAs($professor)->get(route('alunos.show', $aluno));
        $page->assertOk();
        $page->assertSee('Reconhecimento facial');
        $page->assertSee('Cadastro facial ativo');
        $page->assertSee('Remover dados faciais');
    }

    public function test_nao_salva_sem_consentimento_ou_descriptor_invalido(): void
    {
        Storage::fake('public');
        $filial = $this->criarFilial('Matrix');
        $outraUnidade = $this->criarFilial('Outra');
        $professor = $this->criarProfessor($filial);
        $professorOutro = $this->criarProfessor($outraUnidade);
        $aluno = $this->criarAluno($filial);
        $descriptor = array_fill(0, 128, 0.1);

        $this->actingAs($professor)->post(route('alunos.face.store', $aluno), [
            'foto' => $this->fotoPng(),
            'descriptor' => json_encode($descriptor),
        ])->assertSessionHasErrors('consentimento');

        $this->actingAs($professor)->post(route('alunos.face.store', $aluno), [
            'foto' => $this->fotoPng(),
            'descriptor' => json_encode([0.1, 0.2]),
            'consentimento' => '1',
        ])->assertSessionHasErrors('foto');

        $this->actingAs($professorOutro)->post(route('alunos.face.store', $aluno), [
            'foto' => $this->fotoPng(),
            'descriptor' => json_encode($descriptor),
            'consentimento' => '1',
        ])->assertForbidden();

        [, $userAluno] = $this->criarAlunoComAcesso($filial);
        $this->actingAs($userAluno)->post(route('alunos.face.store', $aluno), [
            'foto' => $this->fotoPng(),
            'descriptor' => json_encode($descriptor),
            'consentimento' => '1',
        ])->assertForbidden();

        $this->assertSame(0, AlunoFace::count());
    }

    public function test_descritores_retorna_somente_alunos_ativos_com_consentimento_da_unidade(): void
    {
        $filialA = $this->criarFilial('Unidade A');
        $filialB = $this->criarFilial('Unidade B');
        $professorA = $this->criarProfessor($filialA);
        $professorB = $this->criarProfessor($filialB);

        $ativoComConsentimento = $this->criarAluno($filialA, ['nome' => 'Ativo Certo']);
        $this->criarFace($ativoComConsentimento, true, true);

        $inativo = $this->criarAluno($filialA, ['nome' => 'Inativo', 'status' => 'inativo']);
        $this->criarFace($inativo, true, true);

        $semConsentimento = $this->criarAluno($filialA, ['nome' => 'Sem Consentimento']);
        $this->criarFace($semConsentimento, true, false);

        $outraUnidade = $this->criarAluno($filialB, ['nome' => 'Outra Unidade']);
        $this->criarFace($outraUnidade, true, true);

        $json = $this->actingAs($professorA)
            ->getJson(route('reconhecimento.faces', ['filial_id' => $filialA->id]));

        $json->assertOk();
        $json->assertJsonCount(1, 'alunos');
        $json->assertJsonPath('alunos.0.id', $ativoComConsentimento->id);
        $this->assertCount(128, $json->json('alunos.0.descriptor'));

        $this->actingAs($professorB)
            ->getJson(route('reconhecimento.faces', ['filial_id' => $filialA->id]))
            ->assertForbidden();

        [, $userAluno] = $this->criarAlunoComAcesso($filialA);
        $this->actingAs($userAluno)
            ->getJson(route('reconhecimento.faces', ['filial_id' => $filialA->id]))
            ->assertForbidden();
    }

    public function test_aluno_pode_remover_proprios_dados_faciais_e_outro_nao(): void
    {
        Storage::fake('public');
        $filial = $this->criarFilial('Matrix');
        [$aluno, $userAluno] = $this->criarAlunoComAcesso($filial);
        [$outroAluno, $userOutro] = $this->criarAlunoComAcesso($filial);
        $professor = $this->criarProfessor($filial);
        $face = $this->criarFace($aluno);
        Storage::disk('public')->put('reconhecimento-facial/foto.png', 'x');
        $face->update(['foto_arquivo' => 'reconhecimento-facial/foto.png']);

        $page = $this->actingAs($userAluno)->get(route('alunos.show', $aluno));
        $page->assertOk();
        $page->assertSee('Remover meus dados faciais');

        $this->actingAs($userOutro)->delete(route('alunos.face.destroy', $aluno))->assertForbidden();

        $this->actingAs($userAluno)->delete(route('alunos.face.destroy', $aluno))->assertRedirect();
        $this->assertSame(0, AlunoFace::where('aluno_id', $aluno->id)->count());
        Storage::disk('public')->assertMissing('reconhecimento-facial/foto.png');

        $faceOutro = $this->criarFace($outroAluno);
        $this->actingAs($professor)->delete(route('alunos.face.destroy', $outroAluno))->assertRedirect();
        $this->assertDatabaseMissing('alunos_faces', ['id' => $faceOutro->id]);
    }

    public function test_upload_na_galeria_com_reconhecimentos_marca_presenca_facial(): void
    {
        Storage::fake('public');
        $filial = $this->criarFilial('Matrix');
        $outraUnidade = $this->criarFilial('Outra');
        $professor = $this->criarProfessor($filial);

        [$alunoA, $userAlunoA] = $this->criarAlunoComAcesso($filial, ['nome' => 'Aluno Reconhecido']);
        $this->criarFace($alunoA, true, true);

        $alunoSemFace = $this->criarAluno($filial, ['nome' => 'Sem Face']);
        $alunoInativo = $this->criarAluno($filial, ['nome' => 'Inativo', 'status' => 'inativo']);
        $this->criarFace($alunoInativo, true, true);
        $alunoOutraUnidade = $this->criarAluno($outraUnidade, ['nome' => 'Outra Unidade']);
        $this->criarFace($alunoOutraUnidade, true, true);

        $reconhecimentos = [[
            ['aluno_id' => $alunoA->id, 'distancia' => 0.42],
            ['aluno_id' => $alunoSemFace->id, 'distancia' => 0.40],
            ['aluno_id' => $alunoInativo->id, 'distancia' => 0.41],
            ['aluno_id' => $alunoOutraUnidade->id, 'distancia' => 0.43],
        ]];

        $response = $this->actingAs($professor)->post(route('galeria.store'), [
            'filial_id' => $filial->id,
            'data' => $this->hojeYmd(),
            'legenda' => 'Treino com reconhecimento',
            'fotos' => [$this->fotoPng('treino.png')],
            'reconhecimentos' => json_encode($reconhecimentos),
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');
        $this->assertStringContainsString('1 presença marcada automaticamente por reconhecimento facial', session('success'));

        $foto = GaleriaFoto::firstOrFail();
        $lista = ListaPresenca::where('filial_id', $filial->id)->whereDate('data', $this->hojeYmd())->firstOrFail();
        $presenca = Presenca::firstOrFail();
        $this->assertSame($lista->id, $presenca->lista_presenca_id);
        $this->assertSame($alunoA->id, $presenca->aluno_id);
        $this->assertSame('facial', $presenca->origem);
        $this->assertSame($foto->id, $presenca->galeria_foto_id);
        $this->assertEqualsWithDelta(0.42, $presenca->reconhecimento_distancia, 0.0001);
        $this->assertStringContainsString('reconhecida automaticamente', $presenca->observacao);
        $this->assertSame(1, Presenca::count());

        $show = $this->actingAs($professor)->get(route('presencas.show', $lista));
        $show->assertOk();
        $show->assertSee('Aluno Reconhecido');
        $show->assertSee('Foto');
        $show->assertSee('Ver foto');

        $studentPage = $this->actingAs($userAlunoA)->get(route('alunos.show', $alunoA));
        $studentPage->assertOk();
        $studentPage->assertSee('Presença confirmada hoje');
        $studentPage->assertSee('Foto');
    }

    public function test_reconhecimento_nao_duplica_presenca_existente(): void
    {
        Storage::fake('public');
        $filial = $this->criarFilial('Matrix');
        $professor = $this->criarProfessor($filial);
        $aluno = $this->criarAluno($filial, ['nome' => 'Já Presente']);
        $this->criarFace($aluno);

        $this->actingAs($professor)->post(route('presencas.store'), [
            'filial_id' => $filial->id,
            'data' => $this->hojeYmd(),
            'horario_treino_id' => '',
        ]);
        $lista = ListaPresenca::firstOrFail();
        $this->actingAs($professor)->post(route('presencas.toggle', [$lista, $aluno->id]));

        $response = $this->actingAs($professor)->post(route('galeria.store'), [
            'filial_id' => $filial->id,
            'data' => $this->hojeYmd(),
            'fotos' => [$this->fotoPng()],
            'reconhecimentos' => json_encode([[
                ['aluno_id' => $aluno->id, 'distancia' => 0.4],
            ]]),
        ]);

        $response->assertRedirect();
        $this->assertSame(1, Presenca::count());
        $this->assertDatabaseHas('presencas', [
            'lista_presenca_id' => $lista->id,
            'aluno_id' => $aluno->id,
            'origem' => 'manual',
        ]);
    }

    public function test_reconhecimento_nao_marca_quando_lista_esta_fechada(): void
    {
        Storage::fake('public');
        $filial = $this->criarFilial('Matrix');
        $professor = $this->criarProfessor($filial);
        $aluno = $this->criarAluno($filial, ['nome' => 'Lista Fechada']);
        $this->criarFace($aluno);

        $this->actingAs($professor)->post(route('presencas.store'), [
            'filial_id' => $filial->id,
            'data' => $this->hojeYmd(),
            'horario_treino_id' => '',
        ]);
        $lista = ListaPresenca::firstOrFail();
        $this->actingAs($professor)->post(route('presencas.fechar', $lista));

        $response = $this->actingAs($professor)->post(route('galeria.store'), [
            'filial_id' => $filial->id,
            'data' => $this->hojeYmd(),
            'fotos' => [$this->fotoPng()],
            'reconhecimentos' => json_encode([[
                ['aluno_id' => $aluno->id, 'distancia' => 0.4],
            ]]),
        ]);

        $response->assertRedirect();
        $this->assertStringContainsString('não marcada porque a lista está fechada', session('success'));
        $this->assertSame(0, Presenca::count());
    }

    public function test_upload_sem_aluno_com_face_ativa_nao_marca_presenca(): void
    {
        Storage::fake('public');
        $filial = $this->criarFilial('Matrix');
        $professor = $this->criarProfessor($filial);
        $aluno = $this->criarAluno($filial);
        $this->criarFace($aluno, true, false);

        $response = $this->actingAs($professor)->post(route('galeria.store'), [
            'filial_id' => $filial->id,
            'data' => $this->hojeYmd(),
            'fotos' => [$this->fotoPng()],
            'reconhecimentos' => json_encode([[
                ['aluno_id' => $aluno->id, 'distancia' => 0.4],
            ]]),
        ]);

        $response->assertRedirect();
        $this->assertSame(0, Presenca::count());
        $this->assertSame(1, GaleriaFoto::count());
    }
}
