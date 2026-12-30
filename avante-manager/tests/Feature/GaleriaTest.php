<?php

namespace Tests\Feature;

use App\Models\Aluno;
use App\Models\Filial;
use App\Models\GaleriaFoto;
use App\Models\User;
use App\Support\PresencaService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GaleriaTest extends TestCase
{
    use RefreshDatabase;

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

    private function criarAlunoComAcesso(Filial $filial, array $extras = []): array
    {
        $cpf = (string) random_int(10000000000, 99999999999);
        $email = 'aluno-' . uniqid() . '@avante.test';

        $aluno = Aluno::create(array_merge([
            'nome' => 'Aluno ' . uniqid(),
            'data_inicio' => '2026-01-01',
            'status' => 'ativo',
            'filial_id' => $filial->id,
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


    private function hojeYmd(): string
    {
        return app(PresencaService::class)->hoje()->toDateString();
    }

    private function criarFoto(Filial $filial, string $dataYmd, ?User $autor = null, ?string $legenda = null): GaleriaFoto
    {
        $arquivo = 'galeria/' . $filial->id . '/' . $dataYmd . '/' . uniqid() . '.jpg';
        Storage::disk('public')->put($arquivo, 'fake-jpeg');

        return GaleriaFoto::create([
            'filial_id' => $filial->id,
            'data' => $dataYmd,
            'arquivo' => $arquivo,
            'nome_original' => 'foto.jpg',
            'legenda' => $legenda,
            'enviado_por_user_id' => $autor?->id,
        ]);
    }

    public function test_professor_envia_fotos_para_galeria_da_sua_unidade(): void
    {
        Storage::fake('public');
        $filial = $this->criarFilial('Matrix');
        $professor = $this->criarProfessor($filial);
        $hoje = $this->hojeYmd();

        $response = $this->actingAs($professor)->post(route('galeria.store'), [
            'filial_id' => $filial->id,
            'data' => $hoje,
            'legenda' => 'Treino forte de hoje',
            'fotos' => [
                UploadedFile::fake()->createWithContent('treino1.png', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAFgwJ/lK3Q6wAAAABJRU5ErkJggg==')),
                UploadedFile::fake()->createWithContent('treino2.png', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAFgwJ/lK3Q6wAAAABJRU5ErkJggg==')),
            ],
        ]);

        $response->assertRedirect(route('galeria.index', ['filial_id' => $filial->id, 'data' => $hoje]));
        $response->assertSessionHas('success');

        $this->assertSame(2, GaleriaFoto::count());
        $fotos = GaleriaFoto::orderBy('id')->get();
        foreach ($fotos as $foto) {
            $this->assertSame($filial->id, $foto->filial_id);
            $this->assertSame($professor->id, $foto->enviado_por_user_id);
            $this->assertSame('Treino forte de hoje', $foto->legenda);
            $this->assertTrue($foto->data->toDateString() === $hoje);
            Storage::disk('public')->assertExists($foto->arquivo);
        }

        $index = $this->actingAs($professor)->get(route('galeria.index'));
        $index->assertOk();
        $index->assertSee('Fotos dos treinos');
        $index->assertSee('Treino forte de hoje');
        $index->assertSee(route('galeria.foto', $fotos->first()), false);

        $fotoResponse = $this->actingAs($professor)->get(route('galeria.foto', $fotos->first()));
        $fotoResponse->assertOk();
    }

    public function test_professor_nao_envia_foto_para_unidade_sem_permissao(): void
    {
        Storage::fake('public');
        $filialA = $this->criarFilial('Unidade A');
        $filialB = $this->criarFilial('Unidade B');
        $professorA = $this->criarProfessor($filialA);

        $response = $this->actingAs($professorA)->post(route('galeria.store'), [
            'filial_id' => $filialB->id,
            'data' => $this->hojeYmd(),
            'fotos' => [UploadedFile::fake()->createWithContent('foto.png', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAFgwJ/lK3Q6wAAAABJRU5ErkJggg=='))],
        ]);

        $response->assertForbidden();
        $this->assertSame(0, GaleriaFoto::count());
    }

    public function test_validacao_de_upload_de_fotos(): void
    {
        Storage::fake('public');
        $filial = $this->criarFilial('Matrix');
        $professor = $this->criarProfessor($filial);

        $this->actingAs($professor)->post(route('galeria.store'), [
            'filial_id' => $filial->id,
            'data' => $this->hojeYmd(),
        ])->assertSessionHasErrors('fotos');

        $this->actingAs($professor)->post(route('galeria.store'), [
            'filial_id' => $filial->id,
            'data' => $this->hojeYmd(),
            'fotos' => [UploadedFile::fake()->create('documento.pdf', 100, 'application/pdf')],
        ])->assertSessionHasErrors('fotos.0');

        $this->assertSame(0, GaleriaFoto::count());
    }

    public function test_aluno_ve_carrossel_com_fotos_de_hoje_e_anteriores_da_sua_unidade(): void
    {
        Storage::fake('public');
        $unidadeA = $this->criarFilial('Unidade A');
        $unidadeB = $this->criarFilial('Unidade B');
        [$alunoA, $userAlunoA] = $this->criarAlunoComAcesso($unidadeA);
        $professorA = $this->criarProfessor($unidadeA);
        $professorB = $this->criarProfessor($unidadeB);

        $hoje = app(PresencaService::class)->hoje();
        $hojeYmd = $hoje->toDateString();
        $ontemYmd = $hoje->copy()->subDay()->toDateString();

        $fotoAntiga = $this->criarFoto($unidadeA, $ontemYmd, $professorA, 'Treino de ontem');
        $fotoHoje = $this->criarFoto($unidadeA, $hojeYmd, $professorA, 'Treino de hoje');
        $fotoOutraUnidade = $this->criarFoto($unidadeB, $hojeYmd, $professorB, 'Outra unidade');

        $page = $this->actingAs($userAlunoA)->get(route('alunos.show', $alunoA));
        $page->assertOk();
        $page->assertSee('Fotos dos treinos');
        $page->assertSee('data-galeria-carrossel', false);
        $page->assertSee('Hoje');
        $page->assertSee('Anteriores');
        $page->assertSee($hoje->format('d/m/Y'));
        $page->assertSee($hoje->copy()->subDay()->format('d/m/Y'));
        $page->assertSee('Treino de hoje');
        $page->assertSee('Treino de ontem');
        $page->assertSee(route('galeria.foto', $fotoHoje), false);
        $page->assertSee(route('galeria.foto', $fotoAntiga), false);
        $page->assertDontSee(route('galeria.foto', $fotoOutraUnidade), false);

        $html = $page->getContent();
        $this->assertLessThan(strpos($html, route('galeria.foto', $fotoAntiga)), strpos($html, route('galeria.foto', $fotoHoje)));

        // Professor da unidade também vê o carrossel no perfil do aluno
        $pageProf = $this->actingAs($professorA)->get(route('alunos.show', $alunoA));
        $pageProf->assertOk();
        $pageProf->assertSee('Fotos dos treinos');
        $pageProf->assertSee(route('galeria.foto', $fotoHoje), false);
    }

    public function test_acesso_a_foto_respeita_unidade_e_login(): void
    {
        Storage::fake('public');
        $unidadeA = $this->criarFilial('Unidade A');
        $unidadeB = $this->criarFilial('Unidade B');
        [$alunoA, $userAlunoA] = $this->criarAlunoComAcesso($unidadeA);
        [, $userAlunoB] = $this->criarAlunoComAcesso($unidadeB);
        $professorA = $this->criarProfessor($unidadeA);
        $professorB = $this->criarProfessor($unidadeB);
        $admin = $this->criarAdmin();
        $foto = $this->criarFoto($unidadeA, $this->hojeYmd(), $professorA);

        $this->get(route('galeria.foto', $foto))->assertRedirect(route('login'));

        $this->actingAs($userAlunoA)->get(route('galeria.foto', $foto))->assertOk();
        $this->actingAs($professorA)->get(route('galeria.foto', $foto))->assertOk();
        $this->actingAs($admin)->get(route('galeria.foto', $foto))->assertOk();

        $this->actingAs($userAlunoB)->get(route('galeria.foto', $foto))->assertForbidden();
        $this->actingAs($professorB)->get(route('galeria.foto', $foto))->assertForbidden();

        $this->actingAs($userAlunoA)->get(route('galeria.index'))->assertForbidden();
        $this->actingAs($professorB)->get(route('galeria.foto', $foto))->assertForbidden();
    }

    public function test_professor_remove_foto_da_sua_unidade(): void
    {
        Storage::fake('public');
        $unidadeA = $this->criarFilial('Unidade A');
        $unidadeB = $this->criarFilial('Unidade B');
        $professorA = $this->criarProfessor($unidadeA);
        $professorB = $this->criarProfessor($unidadeB);
        $foto = $this->criarFoto($unidadeA, $this->hojeYmd(), $professorA);

        $this->actingAs($professorB)->delete(route('galeria.destroy', $foto))->assertForbidden();
        Storage::disk('public')->assertExists($foto->arquivo);

        $this->actingAs($professorA)->delete(route('galeria.destroy', $foto))->assertRedirect();
        $this->assertDatabaseMissing('galeria_fotos', ['id' => $foto->id]);
        Storage::disk('public')->assertMissing($foto->arquivo);
    }

    public function test_professor_responsavel_por_unidade_secundaria_gerencia_galeria_dela(): void
    {
        Storage::fake('public');
        $principal = $this->criarFilial('Principal');
        $secundaria = $this->criarFilial('Secundária');
        $professor = $this->criarProfessor($principal);
        $professor->filiaisResponsaveis()->attach($secundaria->id);

        $response = $this->actingAs($professor)->post(route('galeria.store'), [
            'filial_id' => $secundaria->id,
            'data' => $this->hojeYmd(),
            'legenda' => 'Treino na secundária',
            'fotos' => [UploadedFile::fake()->createWithContent('secundaria.png', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAFgwJ/lK3Q6wAAAABJRU5ErkJggg=='))],
        ]);

        $response->assertRedirect();
        $foto = GaleriaFoto::firstOrFail();
        $this->assertSame($secundaria->id, $foto->filial_id);
        $this->actingAs($professor)->get(route('galeria.foto', $foto))->assertOk();

        $index = $this->actingAs($professor)->get(route('galeria.index', ['filial_id' => $secundaria->id]));
        $index->assertOk();
        $index->assertSee('Secundária');
        $index->assertSee('Treino na secundária');
    }
}
