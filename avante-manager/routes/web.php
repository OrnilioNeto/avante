<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\FilialController;
use App\Http\Controllers\ProfessorController;
use App\Http\Controllers\AlunoController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ParametroAcademiaController;
use App\Http\Controllers\ConviteAlunoController;

// Auth routes (simple)
Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [LoginController::class, 'login'])->name('login.perform');
Route::post('logout', [LoginController::class, 'logout'])->name('logout');

Route::resource('filials', FilialController::class);
Route::resource('professors', ProfessorController::class);
Route::resource('alunos', AlunoController::class);
Route::post('/alunos/{aluno}/graduacao', [AlunoController::class, 'storeGraduacao'])->name('alunos.graduacao.store')->middleware('auth');
Route::post('/alunos/{aluno}/mensalidade', [AlunoController::class, 'storeMensalidade'])->name('alunos.mensalidade.store')->middleware('auth');
Route::get('/convites', [ConviteAlunoController::class, 'index'])->name('convites.index')->middleware('auth');
Route::post('/convites', [ConviteAlunoController::class, 'store'])->name('convites.store')->middleware('auth');
Route::patch('/convites/{convite}/toggle', [ConviteAlunoController::class, 'toggle'])->name('convites.toggle')->middleware('auth');
Route::delete('/convites/{convite}', [ConviteAlunoController::class, 'destroy'])->name('convites.destroy')->middleware('auth');
Route::get('/convite/{token}', [ConviteAlunoController::class, 'showPublic'])->name('convites.public.show');
Route::post('/convite/{token}', [ConviteAlunoController::class, 'registerPublic'])->name('convites.public.store');
Route::get('/parametros-academia', [ParametroAcademiaController::class, 'index'])->name('parametros.index')->middleware('auth');
Route::post('/parametros-academia/modalidades', [ParametroAcademiaController::class, 'storeModalidade'])->name('parametros.modalidades.store')->middleware('auth');
Route::post('/parametros-academia/horarios', [ParametroAcademiaController::class, 'storeHorario'])->name('parametros.horarios.store')->middleware('auth');
Route::post('/parametros-academia/graduacao', [ParametroAcademiaController::class, 'storeGraduacaoParametro'])->name('parametros.graduacao.store')->middleware('auth');
Route::post('/parametros-academia/generico', [ParametroAcademiaController::class, 'storeAcademiaParametro'])->name('parametros.generico.store')->middleware('auth');
Route::delete('/parametros-academia/generico/{parametro}', [ParametroAcademiaController::class, 'destroyAcademiaParametro'])->name('parametros.generico.destroy')->middleware('auth');

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard')->middleware('auth');
