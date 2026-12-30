<?php

namespace Tests\Feature;

use App\Models\Aluno;
use App\Models\Filial;
use App\Models\HorarioTreino;
use App\Models\ListaPresenca;
use App\Models\Presenca;
use App\Models\User;
use App\Support\PresencaService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PresencaTest extends TestCase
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

    private function criarHorario(string $descricao): HorarioTreino
    {
        return HorarioTreino::create([
            'descricao' => $descricao,
            'ativo' => true,
        ]);
    }

    private function criarProfessor(Filial $filial, array $extras = []): User
    {
        return User::create(array_merge([
            'name' => 'Professor ' . $filial->nome,
            'email' => 'prof-' . uniqid() . '@avante.test',
            'password' => Hash::make('password123'),
            'role' => 'professor',
            'filial_id' => $filial->id,
        ], $extras));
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

    private function criarAluno(Filial $filial, ?HorarioTreino $horario = null, array $extras = []): Aluno
    {
        $cpf = $extras['cpf'] ?? (string) random_int(10000000000, 99999999999);

        return Aluno::create(array_merge([
            'nome' => 'Aluno ' . uniqid(),
            'data_inicio' => '2026-01-01',
            'status' => 'ativo',
            'filial_id' => $filial->id,
            'horario_treino_id' => $horario?->id,
            'cpf' => $cpf,
        ], $extras));
    }

    private function criarAlunoComAcesso(Filial $filial, ?HorarioTreino $horario = null, array $extras = []): array
    {
        $cpf = $extras['cpf'] ?? (string) random_int(10000000000, 99999999999);
        $email = $extras['email'] ?? ('aluno-' . uniqid() . '@avante.test');

        $aluno = Aluno::create(array_merge([
            'nome' => 'Aluno ' . uniqid(),
            'data_inicio' => '2026-01-01',
            'status' => 'ativo',
            'filial_id' => $filial->id,
            'horario_treino_id' => $horario?->id,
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

    private function tokenUnidade(Filial $filial): string
    {
        return app(PresencaService::class)->tokenQrFilial($filial->fresh());
    }

    public function test_qr_fixo_da_unidade_e_mesmo_entre_listas_dias_e_recarregamentos(): void
    {
        $filial = $this->criarFilial('Matrix');
        $horarioA = $this->criarHorario('Noite 19h');
        $horarioB = $this->criarHorario('Manhã 08h');
        $professor = $this->criarProfessor($filial);
        $aluno = $this->criarAluno($filial, $horarioA);

        $index1 = $this->actingAs($professor)->get(route('presencas.index'));
        $index1->assertOk();
        $index1->assertSee('QR Code fixo das unidades');
        $index1->assertSee('Gerar novo QR');
        $index1->assertSee('data:image/svg+xml;base64,', false);

        $tokenInicial = $filial->fresh()->qr_token;
        $this->assertNotEmpty($tokenInicial);

        $index2 = $this->actingAs($professor)->get(route('presencas.index'));
        $index2->assertOk();
        $this->assertSame($tokenInicial, $filial->fresh()->qr_token);

        $this->actingAs($professor)->post(route('presencas.store'), [
            'filial_id' => $filial->id,
            'data' => $this->hojeYmd(),
            'horario_treino_id' => $horarioA->id,
        ])->assertRedirect();
        $listaA = ListaPresenca::where('horario_treino_id', $horarioA->id)->firstOrFail();

        $amanha = app(PresencaService::class)->hoje()->copy()->addDay()->toDateString();
        $this->actingAs($professor)->post(route('presencas.store'), [
            'filial_id' => $filial->id,
            'data' => $amanha,
            'horario_treino_id' => $horarioB->id,
        ])->assertRedirect();
        $listaB = ListaPresenca::where('horario_treino_id', $horarioB->id)->firstOrFail();

        // O QR Code da unidade não muda ao criar novas listas/dias
        $this->assertSame($tokenInicial, $filial->fresh()->qr_token);

        $show = $this->actingAs($professor)->get(route('presencas.show', $listaA));
        $show->assertOk();
        $show->assertSee('QR Code fixo da unidade');
        $show->assertSee('data:image/svg+xml;base64,', false);
        $show->assertSee($aluno->nome);
        $show->assertSee(route('presencas.qr', ['token' => $tokenInicial]));

        $poster = $this->actingAs($professor)->get(route('presencas.unidade.qr', $filial));
        $poster->assertOk();
        $poster->assertSee('QR Code fixo da unidade');
        $poster->assertSee($filial->nome);
        $poster->assertSee(route('presencas.qr', ['token' => $tokenInicial]));
        $poster->assertSee('Imprimir pôster');
        $poster->assertSee('Gerar novo QR');

        // Mostrar o QR de outra lista da mesma unidade usa exatamente o mesmo token
        $showB = $this->actingAs($professor)->get(route('presencas.show', $listaB));
        $showB->assertOk();
        $showB->assertSee(route('presencas.qr', ['token' => $tokenInicial]));
    }

    public function test_gerar_novo_qr_e_opcional_e_invalida_qr_anterior_da_unidade(): void
    {
        $filial = $this->criarFilial('Matrix');
        $professor = $this->criarProfessor($filial);
        [$aluno, $userAluno] = $this->criarAlunoComAcesso($filial);

        $tokenAntigo = $this->tokenUnidade($filial);

        // Enquanto não pedir novo QR, o token permanece o mesmo
        $this->actingAs($professor)->get(route('presencas.unidade.qr', $filial))->assertOk();
        $this->assertSame($tokenAntigo, $filial->fresh()->qr_token);

        $this->actingAs($professor)
            ->post(route('presencas.unidade.regenerar-qr', $filial))
            ->assertRedirect();

        $tokenNovo = $filial->fresh()->qr_token;
        $this->assertNotSame($tokenAntigo, $tokenNovo);

        // QR antigo (impresso) deixa de funcionar
        $this->actingAs($userAluno)
            ->get(route('presencas.qr', ['token' => $tokenAntigo]))
            ->assertNotFound();

        // QR novo funciona
        $this->actingAs($userAluno)
            ->get(route('presencas.qr', ['token' => $tokenNovo]))
            ->assertOk()
            ->assertSee('Confirmar presença');
    }

    public function test_aluno_escaneia_qr_fixo_e_confirma_presenca_na_lista_de_hoje(): void
    {
        $filial = $this->criarFilial('Matrix');
        $horario = $this->criarHorario('Noite 19h');
        $professor = $this->criarProfessor($filial);
        [$aluno, $userAluno] = $this->criarAlunoComAcesso($filial, $horario);
        $token = $this->tokenUnidade($filial);

        $checkinPage = $this->actingAs($userAluno)->get(route('presencas.qr', ['token' => $token]));
        $checkinPage->assertOk();
        $checkinPage->assertSee('Confirmar presença');
        $checkinPage->assertSee($aluno->nome);
        $checkinPage->assertSee('Matrix');

        $confirm = $this->actingAs($userAluno)->post(route('presencas.qr.confirmar', ['token' => $token]));
        $confirm->assertRedirect(route('alunos.show', $aluno) . '#presencas');
        $confirm->assertSessionHas('presenca_sucesso');

        $lista = ListaPresenca::where('filial_id', $filial->id)
            ->whereDate('data', $this->hojeYmd())
            ->firstOrFail();
        $this->assertSame($horario->id, $lista->horario_treino_id);
        $this->assertTrue($lista->automatica);

        $this->assertDatabaseHas('presencas', [
            'lista_presenca_id' => $lista->id,
            'aluno_id' => $aluno->id,
            'filial_aluno_id' => $filial->id,
            'unidade_treino_id' => $filial->id,
            'origem' => 'qr',
        ]);

        $studentPage = $this->actingAs($userAluno)->get(route('alunos.show', $aluno));
        $studentPage->assertOk();
        $studentPage->assertSee('Presença confirmada hoje');
        $studentPage->assertSee('Presença confirmada na unidade Matrix');

        // Confirmar duas vezes não duplica
        $this->actingAs($userAluno)->post(route('presencas.qr.confirmar', ['token' => $token]))->assertRedirect();
        $this->assertSame(1, Presenca::where('lista_presenca_id', $lista->id)->where('aluno_id', $aluno->id)->count());

        $json = $this->actingAs($userAluno)->getJson(route('presencas.minha'));
        $json->assertOk();
        $json->assertJsonPath('tem_presenca_hoje', true);

        // Professor vê o aluno na lista criada automaticamente
        $show = $this->actingAs($professor)->get(route('presencas.show', $lista));
        $show->assertOk();
        $show->assertSee($aluno->nome);
        $show->assertSee('QR Code');
    }

    public function test_qr_fixo_continua_funcionando_em_outro_dia_sem_mudar_o_codigo(): void
    {
        $filial = $this->criarFilial('Matrix');
        $professor = $this->criarProfessor($filial);
        [$aluno, $userAluno] = $this->criarAlunoComAcesso($filial);
        $token = $this->tokenUnidade($filial);

        $dia1 = Carbon::parse('2026-12-29 15:00:00', 'America/Sao_Paulo');
        Carbon::setTestNow($dia1);
        $this->actingAs($userAluno)->get(route('presencas.qr', ['token' => $token]))->assertOk();
        $this->actingAs($userAluno)->post(route('presencas.qr.confirmar', ['token' => $token]))->assertRedirect();

        $dia2 = Carbon::parse('2026-12-30 15:00:00', 'America/Sao_Paulo');
        Carbon::setTestNow($dia2);
        $pageDia2 = $this->actingAs($userAluno)->get(route('presencas.qr', ['token' => $token]));
        $pageDia2->assertOk();
        $pageDia2->assertSee('Confirmar presença');
        $this->actingAs($userAluno)->post(route('presencas.qr.confirmar', ['token' => $token]))->assertRedirect();

        Carbon::setTestNow();

        $this->assertSame($token, $filial->fresh()->qr_token);
        $this->assertTrue(ListaPresenca::where('filial_id', $filial->id)->whereDate('data', '2026-12-29')->exists());
        $this->assertTrue(ListaPresenca::where('filial_id', $filial->id)->whereDate('data', '2026-12-30')->exists());
        $this->assertSame(2, Presenca::where('aluno_id', $aluno->id)->count());
    }

    public function test_checkin_em_outra_unidade_pelo_qr_fixo_lanca_na_lista_da_unidade_do_aluno_com_observacao(): void
    {
        $unidade3 = $this->criarFilial('Unidade 3');
        $matrix = $this->criarFilial('Matrix');
        $horarioAluno = $this->criarHorario('Noite 19h');

        $professorMatrix = $this->criarProfessor($matrix);
        $professorUnidade3 = $this->criarProfessor($unidade3);
        [$aluno, $userAluno] = $this->criarAlunoComAcesso($unidade3, $horarioAluno, ['nome' => 'João Visitante']);

        $tokenMatrix = $this->tokenUnidade($matrix);

        $checkinPage = $this->actingAs($userAluno)->get(route('presencas.qr', ['token' => $tokenMatrix]));
        $checkinPage->assertOk();
        $checkinPage->assertSee('Você está treinando em outra unidade');
        $checkinPage->assertSee('Unidade 3');
        $checkinPage->assertSee('Matrix');

        $confirm = $this->actingAs($userAluno)->post(route('presencas.qr.confirmar', ['token' => $tokenMatrix]));
        $confirm->assertRedirect(route('alunos.show', $aluno) . '#presencas');
        $confirm->assertSessionHas('presenca_sucesso');

        $listaMatrix = ListaPresenca::where('filial_id', $matrix->id)->whereDate('data', $this->hojeYmd())->firstOrFail();
        $presencaMatrix = Presenca::where('lista_presenca_id', $listaMatrix->id)->where('aluno_id', $aluno->id)->firstOrFail();
        $this->assertSame($unidade3->id, $presencaMatrix->filial_aluno_id);
        $this->assertSame($matrix->id, $presencaMatrix->unidade_treino_id);
        $this->assertSame('qr', $presencaMatrix->origem);
        $this->assertStringContainsString('Visitante da unidade Unidade 3', $presencaMatrix->observacao);

        $listaUnidade3 = ListaPresenca::where('filial_id', $unidade3->id)->whereDate('data', $this->hojeYmd())->firstOrFail();
        $this->assertTrue($listaUnidade3->automatica);
        $this->assertSame($horarioAluno->id, $listaUnidade3->horario_treino_id);

        $presencaUnidade3 = Presenca::where('lista_presenca_id', $listaUnidade3->id)->where('aluno_id', $aluno->id)->firstOrFail();
        $this->assertSame($unidade3->id, $presencaUnidade3->filial_aluno_id);
        $this->assertSame($matrix->id, $presencaUnidade3->unidade_treino_id);
        $this->assertStringContainsString('Treinou na unidade Matrix', $presencaUnidade3->observacao);

        $showUnidade3 = $this->actingAs($professorUnidade3)->get(route('presencas.show', $listaUnidade3));
        $showUnidade3->assertOk();
        $showUnidade3->assertSee('João Visitante');
        $showUnidade3->assertSee('Treinou na unidade Matrix');
        $showUnidade3->assertSee('Treinou em Matrix');
        $showUnidade3->assertSee('OK');

        $perfilAluno = $this->actingAs($professorUnidade3)->get(route('alunos.show', $aluno));
        $perfilAluno->assertOk();
        $perfilAluno->assertSee('Presenças');
        $perfilAluno->assertSee('Matrix');
        $perfilAluno->assertSee('Fora da unidade');

        $studentPage = $this->actingAs($userAluno)->get(route('alunos.show', $aluno));
        $studentPage->assertOk();
        $studentPage->assertSee('Presença confirmada hoje');
        $studentPage->assertSee('Fora da unidade');

        $this->assertSame(2, Presenca::where('aluno_id', $aluno->id)->count());
        $this->actingAs($professorUnidade3)->get(route('presencas.show', $listaMatrix))->assertForbidden();
        $this->actingAs($professorUnidade3)->get(route('presencas.unidade.qr', $matrix))->assertForbidden();
    }

    public function test_checkin_pelo_qr_fixo_usa_lista_manual_aberta_para_hoje(): void
    {
        $filial = $this->criarFilial('Matrix');
        $horarioAluno = $this->criarHorario('Noite 19h');
        $horarioLista = $this->criarHorario('Manhã 08h');
        $professor = $this->criarProfessor($filial);
        [$aluno, $userAluno] = $this->criarAlunoComAcesso($filial, $horarioAluno);
        $token = $this->tokenUnidade($filial);

        // Professor abre manualmente uma lista para hoje (única lista manual aberta do dia)
        $this->actingAs($professor)->post(route('presencas.store'), [
            'filial_id' => $filial->id,
            'data' => $this->hojeYmd(),
            'horario_treino_id' => $horarioLista->id,
        ]);
        $listaManual = ListaPresenca::firstOrFail();

        $this->actingAs($userAluno)->post(route('presencas.qr.confirmar', ['token' => $token]))->assertRedirect();

        $this->assertSame(1, ListaPresenca::count());
        $this->assertDatabaseHas('presencas', [
            'lista_presenca_id' => $listaManual->id,
            'aluno_id' => $aluno->id,
            'origem' => 'qr',
        ]);
    }

    public function test_professor_marca_e_desmarca_ok_manual(): void
    {
        $filial = $this->criarFilial('Matrix');
        $horario = $this->criarHorario('Noite 19h');
        $professor = $this->criarProfessor($filial);
        $aluno = $this->criarAluno($filial, $horario, ['nome' => 'Aluno Manual']);

        $this->actingAs($professor)->post(route('presencas.store'), [
            'filial_id' => $filial->id,
            'data' => $this->hojeYmd(),
            'horario_treino_id' => $horario->id,
        ]);
        $lista = ListaPresenca::firstOrFail();

        $this->actingAs($professor)
            ->post(route('presencas.toggle', [$lista, $aluno->id]))
            ->assertRedirect();

        $this->assertDatabaseHas('presencas', [
            'lista_presenca_id' => $lista->id,
            'aluno_id' => $aluno->id,
            'origem' => 'manual',
            'unidade_treino_id' => $filial->id,
            'registrado_por_user_id' => $professor->id,
        ]);

        $show = $this->actingAs($professor)->get(route('presencas.show', $lista));
        $show->assertSee('Manual');
        $show->assertSee('Desmarcar');

        $this->actingAs($professor)
            ->post(route('presencas.toggle', [$lista, $aluno->id]))
            ->assertRedirect();

        $this->assertDatabaseMissing('presencas', [
            'lista_presenca_id' => $lista->id,
            'aluno_id' => $aluno->id,
        ]);
    }

    public function test_lista_fechada_bloqueia_checkin_do_qr_fixo_e_marcacao_manual_ate_reabrir(): void
    {
        $filial = $this->criarFilial('Matrix');
        $professor = $this->criarProfessor($filial);
        [$aluno, $userAluno] = $this->criarAlunoComAcesso($filial, null, ['nome' => 'Aluno Fechado']);
        $token = $this->tokenUnidade($filial);

        // Lista geral de hoje
        $this->actingAs($professor)->post(route('presencas.store'), [
            'filial_id' => $filial->id,
            'data' => $this->hojeYmd(),
            'horario_treino_id' => '',
        ]);
        $lista = ListaPresenca::firstOrFail();

        $this->actingAs($professor)->post(route('presencas.fechar', $lista))->assertRedirect();
        $this->assertNotNull($lista->fresh()->fechada_em);

        $checkin = $this->actingAs($userAluno)->get(route('presencas.qr', ['token' => $token]));
        $checkin->assertOk();
        $checkin->assertSee('A lista de presença de hoje desta unidade está fechada.');

        $this->actingAs($userAluno)->post(route('presencas.qr.confirmar', ['token' => $token]))->assertRedirect();
        $this->assertSame(0, Presenca::count());

        $toggle = $this->actingAs($professor)->post(route('presencas.toggle', [$lista, $aluno->id]));
        $toggle->assertSessionHasErrors('presenca');
        $this->assertSame(0, Presenca::count());

        $this->actingAs($professor)->post(route('presencas.reabrir', $lista))->assertRedirect();
        $this->assertNull($lista->fresh()->fechada_em);

        $this->actingAs($userAluno)->post(route('presencas.qr.confirmar', ['token' => $token]))->assertRedirect();
        $this->assertSame(1, Presenca::count());
    }

    public function test_qr_fixo_bloqueia_aluno_inativo(): void
    {
        $filial = $this->criarFilial('Matrix');
        $professor = $this->criarProfessor($filial);
        $token = $this->tokenUnidade($filial);
        [$inativo, $userInativo] = $this->criarAlunoComAcesso($filial, null, ['nome' => 'Aluno Inativo', 'status' => 'inativo']);

        $inativoPage = $this->actingAs($userInativo)->get(route('presencas.qr', ['token' => $token]));
        $inativoPage->assertOk();
        $inativoPage->assertSee('Sua matrícula está inativo');

        $this->actingAs($userInativo)->post(route('presencas.qr.confirmar', ['token' => $token]))->assertRedirect();
        $this->assertSame(0, Presenca::count());
    }

    public function test_visitante_nao_pode_ser_marcado_manualmente_em_outra_unidade(): void
    {
        $unidadeA = $this->criarFilial('Unidade A');
        $unidadeB = $this->criarFilial('Unidade B');
        $professorA = $this->criarProfessor($unidadeA);
        $alunoB = $this->criarAluno($unidadeB, null, ['nome' => 'Aluno B']);

        $this->actingAs($professorA)->post(route('presencas.store'), [
            'filial_id' => $unidadeA->id,
            'data' => $this->hojeYmd(),
            'horario_treino_id' => '',
        ]);
        $listaA = ListaPresenca::firstOrFail();

        $response = $this->actingAs($professorA)->post(route('presencas.toggle', [$listaA, $alunoB->id]));
        $response->assertSessionHasErrors('presenca');
        $this->assertSame(0, Presenca::count());
    }

    public function test_professor_responsavel_por_unidade_secundaria_gerencia_lista_e_qr_dela(): void
    {
        $unidadePrincipal = $this->criarFilial('Principal');
        $unidadeSecundaria = $this->criarFilial('Secundária');
        $professor = $this->criarProfessor($unidadePrincipal);
        $professor->filiaisResponsaveis()->attach($unidadeSecundaria->id);

        $alunoSecundaria = $this->criarAluno($unidadeSecundaria, null, ['nome' => 'Aluno Secundária']);
        $alunoPrincipal = $this->criarAluno($unidadePrincipal, null, ['nome' => 'Aluno Principal']);

        $index = $this->actingAs($professor)->get(route('presencas.index'));
        $index->assertOk();
        $index->assertSee('Principal');
        $index->assertSee('Secundária');

        $poster = $this->actingAs($professor)->get(route('presencas.unidade.qr', $unidadeSecundaria));
        $poster->assertOk();
        $poster->assertSee('Secundária');

        $response = $this->actingAs($professor)->post(route('presencas.store'), [
            'filial_id' => $unidadeSecundaria->id,
            'data' => $this->hojeYmd(),
            'horario_treino_id' => '',
        ]);
        $lista = ListaPresenca::firstOrFail();
        $response->assertRedirect(route('presencas.show', $lista));

        $show = $this->actingAs($professor)->get(route('presencas.show', $lista));
        $show->assertOk();
        $show->assertSee('Aluno Secundária');
        $show->assertDontSee('Aluno Principal');

        $this->actingAs($professor)->post(route('presencas.toggle', [$lista, $alunoSecundaria->id]))->assertSessionHasNoErrors();
        $this->assertDatabaseHas('presencas', ['lista_presenca_id' => $lista->id, 'aluno_id' => $alunoSecundaria->id]);
    }

    public function test_aluno_nao_acessa_gestao_de_presencas(): void
    {
        $filial = $this->criarFilial('Matrix');
        [, $userAluno] = $this->criarAlunoComAcesso($filial);

        $this->actingAs($userAluno)->get(route('presencas.index'))->assertForbidden();
        $this->actingAs($userAluno)->post(route('presencas.store'), [
            'filial_id' => $filial->id,
            'data' => $this->hojeYmd(),
        ])->assertForbidden();
        $this->actingAs($userAluno)->get(route('presencas.unidade.qr', $filial))->assertForbidden();
        $this->actingAs($userAluno)->getJson(route('presencas.minha'))->assertOk();
    }

    public function test_staff_ao_escanear_qr_fixo_ve_aviso_em_vez_de_confirmar(): void
    {
        $filial = $this->criarFilial('Matrix');
        $professor = $this->criarProfessor($filial);
        $token = $this->tokenUnidade($filial);

        $page = $this->actingAs($professor)->get(route('presencas.qr', ['token' => $token]));
        $page->assertOk();
        $page->assertSee('Este QR Code é para os alunos confirmarem presença.');
        $page->assertSee('Este é o QR Code fixo da unidade.');
        $page->assertSee('Abrir pôster / Imprimir QR');
        $page->assertDontSee('Confirmar presença</button>', false);

        $this->actingAs($professor)->post(route('presencas.qr.confirmar', ['token' => $token]))
            ->assertRedirect(route('presencas.qr', ['token' => $token]));
        $this->assertSame(0, Presenca::count());
    }

    public function test_visitante_anonimo_e_redirecionado_para_login_e_volta_ao_qr(): void
    {
        $filial = $this->criarFilial('Matrix');
        $professor = $this->criarProfessor($filial);
        [$aluno, $userAluno] = $this->criarAlunoComAcesso($filial, null, ['cpf' => '12345678901']);
        $token = $this->tokenUnidade($filial);

        auth()->logout();
        $urlQr = route('presencas.qr', ['token' => $token]);
        $this->get($urlQr)->assertRedirect(route('login'));

        $login = $this->post(route('login.perform'), [
            'login' => '12345678901',
            'password' => 'password123',
        ]);
        $login->assertRedirect($urlQr);
        $this->assertAuthenticatedAs($userAluno);
    }

    public function test_admin_gerencia_qr_e_listas_de_qualquer_unidade(): void
    {
        $admin = $this->criarAdmin();
        $filial = $this->criarFilial('Matrix');
        $professor = $this->criarProfessor($filial);
        $aluno = $this->criarAluno($filial, null, ['nome' => 'Aluno Admin']);

        $this->actingAs($professor)->post(route('presencas.store'), [
            'filial_id' => $filial->id,
            'data' => $this->hojeYmd(),
            'horario_treino_id' => '',
        ]);
        $lista = ListaPresenca::firstOrFail();
        $this->actingAs($professor)->post(route('presencas.toggle', [$lista, $aluno->id]));

        $show = $this->actingAs($admin)->get(route('presencas.show', $lista));
        $show->assertOk();
        $show->assertSee('QR Code fixo da unidade');

        $poster = $this->actingAs($admin)->get(route('presencas.unidade.qr', $filial));
        $poster->assertOk();
        $poster->assertSee($filial->nome);

        $tokenAntigo = $filial->fresh()->qr_token;
        $this->actingAs($admin)->post(route('presencas.unidade.regenerar-qr', $filial))->assertRedirect();
        $this->assertNotSame($tokenAntigo, $filial->fresh()->qr_token);
    }

    public function test_qr_svg_service_gera_data_uri(): void
    {
        $uri = \App\Support\QrCodeSvg::dataUri('http://localhost/presenca/exemplo');
        $this->assertStringStartsWith('data:image/svg+xml;base64,', $uri);

        $svg = \App\Support\QrCodeSvg::svg('http://localhost/presenca/exemplo');
        $this->assertStringContainsString('<svg', $svg);
    }
}
