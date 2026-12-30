<?php

namespace Tests\Feature;

use App\Models\Aluno;
use App\Models\Filial;
use App\Models\HorarioTreino;
use App\Models\ListaPresenca;
use App\Models\Presenca;
use App\Models\Scopes\FilterByFilialScope;
use App\Models\User;
use App\Support\PresencaService;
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

    public function test_professor_cria_lista_e_ve_qr_code(): void
    {
        $filial = $this->criarFilial('Matrix');
        $horario = $this->criarHorario('Noite 19h');
        $professor = $this->criarProfessor($filial);
        $aluno = $this->criarAluno($filial, $horario);

        $response = $this->actingAs($professor)->post(route('presencas.store'), [
            'filial_id' => $filial->id,
            'data' => $this->hojeYmd(),
            'horario_treino_id' => $horario->id,
        ]);

        $lista = ListaPresenca::firstOrFail();
        $response->assertRedirect(route('presencas.show', $lista));

        $this->assertSame($filial->id, $lista->filial_id);
        $this->assertSame($horario->id, $lista->horario_treino_id);
        $this->assertNotEmpty($lista->token);

        $show = $this->actingAs($professor)->get(route('presencas.show', $lista));
        $show->assertOk();
        $show->assertSee('data:image/svg+xml;base64,', false);
        $show->assertSee($aluno->nome);
        $show->assertSee('QR ativo');

        $qrPage = $this->actingAs($professor)->get(route('presencas.qr.exibir', $lista));
        $qrPage->assertOk();
        $qrPage->assertSee('Presença via QR Code');
        $qrPage->assertSee(route('presencas.qr', ['token' => $lista->token]));
    }

    public function test_abrir_lista_existente_nao_duplica(): void
    {
        $filial = $this->criarFilial('Matrix');
        $professor = $this->criarProfessor($filial);

        $payload = [
            'filial_id' => $filial->id,
            'data' => $this->hojeYmd(),
            'horario_treino_id' => '',
        ];

        $this->actingAs($professor)->post(route('presencas.store'), $payload)->assertRedirect();
        $this->actingAs($professor)->post(route('presencas.store'), $payload)->assertRedirect();

        $this->assertSame(1, ListaPresenca::count());
    }

    public function test_aluno_escaneia_qr_e_confirma_presenca_na_propria_unidade(): void
    {
        $filial = $this->criarFilial('Matrix');
        $horario = $this->criarHorario('Noite 19h');
        $professor = $this->criarProfessor($filial);
        [$aluno, $userAluno] = $this->criarAlunoComAcesso($filial, $horario);
        $this->criarAluno($filial, $horario, ['nome' => 'Outro Aluno']);

        $this->actingAs($professor)->post(route('presencas.store'), [
            'filial_id' => $filial->id,
            'data' => $this->hojeYmd(),
            'horario_treino_id' => $horario->id,
        ]);
        $lista = ListaPresenca::firstOrFail();

        $checkinPage = $this->actingAs($userAluno)->get(route('presencas.qr', ['token' => $lista->token]));
        $checkinPage->assertOk();
        $checkinPage->assertSee('Confirmar presença');
        $checkinPage->assertSee($aluno->nome);
        $checkinPage->assertSee('Matrix');

        $confirm = $this->actingAs($userAluno)->post(route('presencas.qr.confirmar', ['token' => $lista->token]));
        $confirm->assertRedirect(route('alunos.show', $aluno) . '#presencas');
        $confirm->assertSessionHas('presenca_sucesso');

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

        // Confirmar duas vezes não duplica a presença.
        $this->actingAs($userAluno)->post(route('presencas.qr.confirmar', ['token' => $lista->token]))->assertRedirect();
        $this->assertSame(1, Presenca::where('lista_presenca_id', $lista->id)->where('aluno_id', $aluno->id)->count());

        $json = $this->actingAs($userAluno)->getJson(route('presencas.minha'));
        $json->assertOk();
        $json->assertJsonPath('tem_presenca_hoje', true);
        $this->assertStringContainsString('Presença confirmada hoje', $json->json('html'));
    }

    public function test_checkin_em_outra_unidade_lanca_na_lista_da_unidade_do_aluno_com_observacao(): void
    {
        $unidade3 = $this->criarFilial('Unidade 3');
        $matrix = $this->criarFilial('Matrix');
        $horarioAluno = $this->criarHorario('Noite 19h');
        $horarioMatrix = $this->criarHorario('Manhã 8h');

        $professorMatrix = $this->criarProfessor($matrix);
        $professorUnidade3 = $this->criarProfessor($unidade3);
        [$aluno, $userAluno] = $this->criarAlunoComAcesso($unidade3, $horarioAluno, ['nome' => 'João Visitante']);

        $this->actingAs($professorMatrix)->post(route('presencas.store'), [
            'filial_id' => $matrix->id,
            'data' => $this->hojeYmd(),
            'horario_treino_id' => $horarioMatrix->id,
        ]);
        $listaMatrix = ListaPresenca::where('filial_id', $matrix->id)->firstOrFail();

        $checkinPage = $this->actingAs($userAluno)->get(route('presencas.qr', ['token' => $listaMatrix->token]));
        $checkinPage->assertOk();
        $checkinPage->assertSee('Você está treinando em outra unidade');
        $checkinPage->assertSee('Unidade 3');
        $checkinPage->assertSee('Matrix');

        $confirm = $this->actingAs($userAluno)->post(route('presencas.qr.confirmar', ['token' => $listaMatrix->token]));
        $confirm->assertRedirect(route('alunos.show', $aluno) . '#presencas');
        $confirm->assertSessionHas('presenca_sucesso');

        // Presença na lista da Matrix (unidade onde treinou)
        $presencaMatrix = Presenca::where('lista_presenca_id', $listaMatrix->id)
            ->where('aluno_id', $aluno->id)
            ->firstOrFail();
        $this->assertSame($unidade3->id, $presencaMatrix->filial_aluno_id);
        $this->assertSame($matrix->id, $presencaMatrix->unidade_treino_id);
        $this->assertSame('qr', $presencaMatrix->origem);
        $this->assertStringContainsString('Visitante da unidade Unidade 3', $presencaMatrix->observacao);

        // Lista automática criada na Unidade 3, no horário do aluno
        $listaUnidade3 = ListaPresenca::where('filial_id', $unidade3->id)->firstOrFail();
        $this->assertSame($this->hojeYmd(), $listaUnidade3->data->toDateString());
        $this->assertSame($horarioAluno->id, $listaUnidade3->horario_treino_id);
        $this->assertTrue($listaUnidade3->automatica);

        $presencaUnidade3 = Presenca::where('lista_presenca_id', $listaUnidade3->id)
            ->where('aluno_id', $aluno->id)
            ->firstOrFail();
        $this->assertSame($unidade3->id, $presencaUnidade3->filial_aluno_id);
        $this->assertSame($matrix->id, $presencaUnidade3->unidade_treino_id);
        $this->assertSame('qr', $presencaUnidade3->origem);
        $this->assertStringContainsString('Treinou na unidade Matrix', $presencaUnidade3->observacao);

        // Professor da Unidade 3 vê o aluno com OK e a observação na lista da própria unidade
        $showUnidade3 = $this->actingAs($professorUnidade3)->get(route('presencas.show', $listaUnidade3));
        $showUnidade3->assertOk();
        $showUnidade3->assertSee('João Visitante');
        $showUnidade3->assertSee('Treinou na unidade Matrix');
        $showUnidade3->assertSee('Treinou em Matrix');
        $showUnidade3->assertSee('OK');

        // Perfil do aluno (visão do professor) também mostra o histórico de presença
        $perfilAluno = $this->actingAs($professorUnidade3)->get(route('alunos.show', $aluno));
        $perfilAluno->assertOk();
        $perfilAluno->assertSee('Presenças');
        $perfilAluno->assertSee('Matrix');
        $perfilAluno->assertSee('Fora da unidade');

        // Index da Unidade 3 lista a lista automática
        $indexUnidade3 = $this->actingAs($professorUnidade3)->get(route('presencas.index'));
        $indexUnidade3->assertOk();
        $indexUnidade3->assertSee('Automática');

        // Página do aluno mostra a presença na unidade onde treinou, sem duplicar
        $studentPage = $this->actingAs($userAluno)->get(route('alunos.show', $aluno));
        $studentPage->assertOk();
        $studentPage->assertSee('Presença confirmada hoje');
        $studentPage->assertSee('Matrix');
        $studentPage->assertSee('Fora da unidade');
        $this->assertSame(2, Presenca::where('aluno_id', $aluno->id)->count());

        // Professor da Outra unidade não acessa a lista da Matrix
        $this->actingAs($professorUnidade3)->get(route('presencas.show', $listaMatrix))->assertForbidden();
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

    public function test_lista_fechada_bloqueia_checkin_e_marcacao_manual_ate_reabrir(): void
    {
        $filial = $this->criarFilial('Matrix');
        $professor = $this->criarProfessor($filial);
        [$aluno, $userAluno] = $this->criarAlunoComAcesso($filial, null, ['nome' => 'Aluno Fechado']);

        $this->actingAs($professor)->post(route('presencas.store'), [
            'filial_id' => $filial->id,
            'data' => $this->hojeYmd(),
            'horario_treino_id' => '',
        ]);
        $lista = ListaPresenca::firstOrFail();

        $this->actingAs($professor)->post(route('presencas.fechar', $lista))->assertRedirect();
        $this->assertNotNull($lista->fresh()->fechada_em);

        $checkin = $this->actingAs($userAluno)->get(route('presencas.qr', ['token' => $lista->token]));
        $checkin->assertOk();
        $checkin->assertSee('Esta lista de presença foi fechada pelo professor.');

        $this->actingAs($userAluno)->post(route('presencas.qr.confirmar', ['token' => $lista->token]))->assertRedirect();
        $this->assertSame(0, Presenca::count());

        $toggle = $this->actingAs($professor)->post(route('presencas.toggle', [$lista, $aluno->id]));
        $toggle->assertSessionHasErrors('presenca');
        $this->assertSame(0, Presenca::count());

        $this->actingAs($professor)->post(route('presencas.reabrir', $lista))->assertRedirect();
        $this->assertNull($lista->fresh()->fechada_em);

        $this->actingAs($professor)->post(route('presencas.toggle', [$lista, $aluno->id]))->assertSessionHasNoErrors();
        $this->assertSame(1, Presenca::count());
    }

    public function test_qr_so_funciona_na_data_da_lista_e_para_aluno_ativo(): void
    {
        $filial = $this->criarFilial('Matrix');
        $professor = $this->criarProfessor($filial);
        [$aluno, $userAluno] = $this->criarAlunoComAcesso($filial, null, ['nome' => 'Aluno Ativo']);
        [$inativo, $userInativo] = $this->criarAlunoComAcesso($filial, null, ['nome' => 'Aluno Inativo', 'status' => 'inativo']);

        $ontem = app(PresencaService::class)->hoje()->copy()->subDay()->toDateString();
        $this->actingAs($professor)->post(route('presencas.store'), [
            'filial_id' => $filial->id,
            'data' => $ontem,
            'horario_treino_id' => '',
        ]);
        $listaOntem = ListaPresenca::firstOrFail();

        $page = $this->actingAs($userAluno)->get(route('presencas.qr', ['token' => $listaOntem->token]));
        $page->assertOk();
        $page->assertSee('válido somente em');
        $page->assertDontSee('Confirmar presença');

        $this->actingAs($userAluno)->post(route('presencas.qr.confirmar', ['token' => $listaOntem->token]))->assertRedirect();
        $this->assertSame(0, Presenca::count());

        // Lista de hoje com aluno inativo
        $this->actingAs($professor)->post(route('presencas.store'), [
            'filial_id' => $filial->id,
            'data' => $this->hojeYmd(),
            'horario_treino_id' => '',
        ]);
        $listaHoje = ListaPresenca::whereDate('data', $this->hojeYmd())->firstOrFail();

        $inativoPage = $this->actingAs($userInativo)->get(route('presencas.qr', ['token' => $listaHoje->token]));
        $inativoPage->assertOk();
        $inativoPage->assertSee('Sua matrícula está inativo');

        $this->actingAs($userInativo)->post(route('presencas.qr.confirmar', ['token' => $listaHoje->token]))->assertRedirect();
        $this->assertSame(0, Presenca::count());
    }

    public function test_regenerar_qr_invalida_token_anterior(): void
    {
        $filial = $this->criarFilial('Matrix');
        $professor = $this->criarProfessor($filial);

        $this->actingAs($professor)->post(route('presencas.store'), [
            'filial_id' => $filial->id,
            'data' => $this->hojeYmd(),
            'horario_treino_id' => '',
        ]);
        $lista = ListaPresenca::firstOrFail();
        $tokenAntigo = $lista->token;

        $this->actingAs($professor)->post(route('presencas.regenerar-qr', $lista))->assertRedirect();
        $this->assertNotSame($tokenAntigo, $lista->fresh()->token);

        $this->actingAs($professor)->get(route('presencas.qr', ['token' => $tokenAntigo]))->assertNotFound();
        $this->actingAs($professor)->get(route('presencas.qr', ['token' => $lista->fresh()->token]))->assertOk();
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

    public function test_professor_responsavel_por_unidade_secundaria_gerencia_lista_dela(): void
    {
        $unidadePrincipal = $this->criarFilial('Principal');
        $unidadeSecundaria = $this->criarFilial('Secundária');
        $professor = $this->criarProfessor($unidadePrincipal);
        $professor->filiaisResponsaveis()->attach($unidadeSecundaria->id);

        $alunoSecundaria = $this->criarAluno($unidadeSecundaria, null, ['nome' => 'Aluno Secundária']);
        $alunoPrincipal = $this->criarAluno($unidadePrincipal, null, ['nome' => 'Aluno Principal']);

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
        $this->actingAs($userAluno)->getJson(route('presencas.minha'))->assertOk();
    }

    public function test_staff_ao_escanear_qr_ve_aviso_em_vez_de_confirmar(): void
    {
        $filial = $this->criarFilial('Matrix');
        $professor = $this->criarProfessor($filial);

        $this->actingAs($professor)->post(route('presencas.store'), [
            'filial_id' => $filial->id,
            'data' => $this->hojeYmd(),
            'horario_treino_id' => '',
        ]);
        $lista = ListaPresenca::firstOrFail();

        $page = $this->actingAs($professor)->get(route('presencas.qr', ['token' => $lista->token]));
        $page->assertOk();
        $page->assertSee('Este QR Code é para os alunos confirmarem presença.');
        $page->assertDontSee('Confirmar presença</button>', false);
        $page->assertSee('Abrir lista de presença');

        $this->actingAs($professor)->post(route('presencas.qr.confirmar', ['token' => $lista->token]))
            ->assertRedirect(route('presencas.qr', ['token' => $lista->token]));
        $this->assertSame(0, Presenca::count());
    }

    public function test_visitante_anonimo_e_redirecionado_para_login_e_volta_ao_qr(): void
    {
        $filial = $this->criarFilial('Matrix');
        $professor = $this->criarProfessor($filial);
        [$aluno, $userAluno] = $this->criarAlunoComAcesso($filial, null, ['cpf' => '12345678901']);

        $this->actingAs($professor)->post(route('presencas.store'), [
            'filial_id' => $filial->id,
            'data' => $this->hojeYmd(),
            'horario_treino_id' => '',
        ]);
        $lista = ListaPresenca::firstOrFail();
        auth()->logout();

        $urlQr = route('presencas.qr', ['token' => $lista->token]);
        $redirect = $this->get($urlQr);
        $redirect->assertRedirect(route('login'));

        $login = $this->post(route('login.perform'), [
            'login' => '12345678901',
            'password' => 'password123',
        ]);
        $login->assertRedirect($urlQr);
        $this->assertAuthenticatedAs($userAluno);
    }

    public function test_admin_gerencia_listas_de_qualquer_unidade_e_ve_resumo_json(): void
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

        $json = $this->actingAs($admin)->getJson(route('presencas.resumo', $lista));
        $json->assertOk();
        $json->assertJsonPath('esperados', 1);
        $json->assertJsonPath('presentes', 1);
        $json->assertJsonPath('confirmados_esperados', 1);
        $json->assertJsonPath('faltantes', 0);
        $this->assertStringContainsString('Aluno Admin', $json->json('html'));

        // Aluno não pode consultar resumo da lista
        [$outroAluno, $userAluno] = $this->criarAlunoComAcesso($filial);
        $this->actingAs($userAluno)->getJson(route('presencas.resumo', $lista))->assertForbidden();
    }

    public function test_qr_svg_service_gera_data_uri(): void
    {
        $uri = \App\Support\QrCodeSvg::dataUri('http://localhost/presenca/exemplo');
        $this->assertStringStartsWith('data:image/svg+xml;base64,', $uri);

        $svg = \App\Support\QrCodeSvg::svg('http://localhost/presenca/exemplo');
        $this->assertStringContainsString('<svg', $svg);
    }
}
