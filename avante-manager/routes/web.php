<?php

use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

use App\Http\Controllers\FilialController;
use App\Http\Controllers\ProfessorController;
use App\Http\Controllers\AlunoController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ParametroAcademiaController;
use App\Http\Controllers\ConviteAlunoController;
use App\Http\Controllers\GraduacaoEspecialController;
use App\Http\Controllers\RelatorioAlunosController;
use App\Http\Controllers\PresencaController;
use App\Http\Controllers\PresencaCheckinController;
use App\Http\Controllers\GaleriaController;
use App\Http\Controllers\ReconhecimentoFacialController;

// Auth routes with rate limiting (prevent brute force attacks)
Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [LoginController::class, 'login'])->name('login.perform')->middleware('throttle:10,1'); // 10 attempts per minute
Route::post('logout', [LoginController::class, 'logout'])->name('logout');

Route::resource('filials', FilialController::class);
Route::resource('professors', ProfessorController::class);
Route::resource('alunos', AlunoController::class)->middleware('auth');
Route::patch('/alunos/{aluno}/status', [AlunoController::class, 'toggleStatus'])->name('alunos.status.toggle')->middleware('auth');
Route::patch('/alunos/{aluno}/senha', [AlunoController::class, 'updatePassword'])->name('alunos.password.update')->middleware('auth');
Route::post('/alunos/{aluno}/graus-especiais', [GraduacaoEspecialController::class, 'store'])->name('alunos.graus-especiais.store')->middleware('auth');
Route::delete('/alunos/{aluno}/graus-especiais/{registro}', [GraduacaoEspecialController::class, 'destroy'])->name('alunos.graus-especiais.destroy')->middleware('auth');
Route::post('/alunos/{aluno}/graduacao', [AlunoController::class, 'storeGraduacao'])->name('alunos.graduacao.store')->middleware('auth');
Route::post('/alunos/{aluno}/mensalidade', [AlunoController::class, 'storeMensalidade'])->name('alunos.mensalidade.store')->middleware('auth');
Route::get('/convites', [ConviteAlunoController::class, 'index'])->name('convites.index')->middleware('auth');
Route::post('/convites', [ConviteAlunoController::class, 'store'])->name('convites.store')->middleware('auth');
Route::patch('/convites/{convite}/toggle', [ConviteAlunoController::class, 'toggle'])->name('convites.toggle')->middleware('auth');
Route::delete('/convites/{convite}', [ConviteAlunoController::class, 'destroy'])->name('convites.destroy')->middleware('auth');
// Public invite routes (with rate limiting to prevent brute force)
Route::get('/convite/{token}', [ConviteAlunoController::class, 'showPublic'])->name('convites.public.show')->middleware('throttle:60,1'); // 60 requests per minute
Route::post('/convite/{token}', [ConviteAlunoController::class, 'registerPublic'])->name('convites.public.store')->middleware('throttle:30,1'); // 30 registrations per minute
Route::get('/parametros-academia', [ParametroAcademiaController::class, 'index'])->name('parametros.index')->middleware('auth');
Route::post('/parametros-academia/modalidades', [ParametroAcademiaController::class, 'storeModalidade'])->name('parametros.modalidades.store')->middleware('auth');
Route::delete('/parametros-academia/modalidades/{modalidade}', [ParametroAcademiaController::class, 'destroyModalidade'])->name('parametros.modalidades.destroy')->middleware('auth');
Route::post('/parametros-academia/horarios', [ParametroAcademiaController::class, 'storeHorario'])->name('parametros.horarios.store')->middleware('auth');
Route::delete('/parametros-academia/horarios/{horario}', [ParametroAcademiaController::class, 'destroyHorario'])->name('parametros.horarios.destroy')->middleware('auth');
Route::post('/parametros-academia/graduacao', [ParametroAcademiaController::class, 'storeGraduacaoParametro'])->name('parametros.graduacao.store')->middleware('auth');
Route::delete('/parametros-academia/graduacao/{parametro}', [ParametroAcademiaController::class, 'destroyGraduacaoParametro'])->name('parametros.graduacao.destroy')->middleware('auth');
Route::post('/parametros-academia/graus-especiais', [ParametroAcademiaController::class, 'storeGrauEspecial'])->name('parametros.graus-especiais.store')->middleware('auth');
Route::put('/parametros-academia/graus-especiais/{criterio}', [ParametroAcademiaController::class, 'updateGrauEspecial'])->name('parametros.graus-especiais.update')->middleware('auth');
Route::delete('/parametros-academia/graus-especiais/{criterio}', [ParametroAcademiaController::class, 'destroyGrauEspecial'])->name('parametros.graus-especiais.destroy')->middleware('auth');
Route::post('/parametros-academia/generico', [ParametroAcademiaController::class, 'storeAcademiaParametro'])->name('parametros.generico.store')->middleware('auth');
Route::delete('/parametros-academia/generico/{parametro}', [ParametroAcademiaController::class, 'destroyAcademiaParametro'])->name('parametros.generico.destroy')->middleware('auth');

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard')->middleware('auth');

// Relatórios
Route::get('/relatorio-alunos/atrasados', [RelatorioAlunosController::class, 'atrasados'])->name('relatorio.alunos.atrasados')->middleware('auth');

// Presenças (listas, QR Code fixo da unidade e marcação manual pelo professor)
Route::middleware('auth')->group(function () {
    Route::get('/presencas', [PresencaController::class, 'index'])->name('presencas.index');
    Route::post('/presencas', [PresencaController::class, 'store'])->name('presencas.store');
    Route::get('/presencas/unidade/{filial}/qr', [PresencaController::class, 'qrUnidade'])->name('presencas.unidade.qr');
    Route::post('/presencas/unidade/{filial}/regenerar-qr', [PresencaController::class, 'regenerarQrUnidade'])->name('presencas.unidade.regenerar-qr');
    Route::get('/presencas/{lista}', [PresencaController::class, 'show'])->name('presencas.show');
    Route::post('/presencas/{lista}/fechar', [PresencaController::class, 'fechar'])->name('presencas.fechar');
    Route::post('/presencas/{lista}/reabrir', [PresencaController::class, 'reabrir'])->name('presencas.reabrir');
    Route::post('/presencas/{lista}/alunos/{alunoId}/toggle', [PresencaController::class, 'toggleManual'])->name('presencas.toggle');
    Route::get('/minha-presenca', [PresencaController::class, 'minhaPresenca'])->name('presencas.minha');
});

// Check-in via QR Code (aberto pela câmera do celular do aluno; exige login de aluno)
Route::middleware(['auth', 'throttle:60,1'])->group(function () {
    Route::get('/presenca/{token}', [PresencaCheckinController::class, 'show'])->name('presencas.qr');
    Route::post('/presenca/{token}', [PresencaCheckinController::class, 'confirmar'])->name('presencas.qr.confirmar');
});

// Galeria de fotos dos treinos
Route::middleware('auth')->group(function () {
    Route::get('/galeria', [GaleriaController::class, 'index'])->name('galeria.index');
    Route::post('/galeria', [GaleriaController::class, 'store'])->name('galeria.store');
    Route::get('/galeria/foto/{foto}', [GaleriaController::class, 'foto'])->name('galeria.foto');
    Route::delete('/galeria/{foto}', [GaleriaController::class, 'destroy'])->name('galeria.destroy');
});

// Reconhecimento facial (assinaturas faciais e marcação automática por foto)
Route::middleware('auth')->group(function () {
    Route::post('/alunos/{aluno}/face', [ReconhecimentoFacialController::class, 'store'])->name('alunos.face.store');
    Route::delete('/alunos/{aluno}/face', [ReconhecimentoFacialController::class, 'destroy'])->name('alunos.face.destroy');
    Route::get('/alunos/{aluno}/face-foto', [ReconhecimentoFacialController::class, 'foto'])->name('alunos.face.foto');
    Route::get('/reconhecimento-facial/descritores', [ReconhecimentoFacialController::class, 'descritores'])->name('reconhecimento.faces');
});
