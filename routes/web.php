<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FuncionarioController;
use App\Http\Controllers\AlunoController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\LoginFuncionarioController;
use App\Http\Controllers\InicioController;
use App\Http\Controllers\AlimentoController;
use App\Http\Controllers\CardapioController;
use App\Http\Controllers\DicasController;
use App\Http\Controllers\PresencaController;
use App\Http\Controllers\LoteController;
use App\Http\Controllers\ModalidadeController;
use App\Http\Controllers\HomeController;
use App\Http\Middleware\LogadoWebMiddleware;
use App\Http\Middleware\LogadoAdminMiddleware;
use App\Http\Controllers\AdminController;
Route::get('/', function () {
    return view('welcome');
});

route::get('/cadastro_aluno',[AlunoController::class, 'aluno_html']) ->name('cadastro_aluno');
route::get('/login_aluno',[LoginController::class, 'login_html']) ->name('login_aluno');
route::get('/login_funcionario',[LoginfuncionarioController::class, 'funcionario_html']) ->name('login_funcionario');
route::get('/inicio',[InicioController::class, 'inicio']) ->name('inicio')->middleware(LogadoWebMiddleware::class);
route::get('/dicas',[DicasController::class, 'dicas_html']) ->name('dicas')->middleware(LogadoWebMiddleware::class);
route::get('/presenca',[PresencaController::class, 'presenca_html']) ->name('presenca')->middleware(LogadoWebMiddleware::class);
Route::get('/cadastro_cardapio', [CardapioController::class, 'cardapio_html'])->name('cardapio')->middleware(LogadoWebMiddleware::class);
Route::post('/cadastro_cardapio', [CardapioController::class, 'cadastro_cardapio'])->name('cadastro_cardapio')->middleware(LogadoWebMiddleware::class);
Route::get('/cardapio', [CardapioController::class, 'mostrar'])->name('mostrar_cardapio')->middleware(LogadoWebMiddleware::class);
route::get('/alimento',[AlimentoController::class, 'alimento_html']) ->name('alimento')->middleware(LogadoWebMiddleware::class);
route::get('/lote',[LoteController::class, 'lote_html']) ->name('lote')->middleware(LogadoWebMiddleware::class);
route::get('/cadastro_lote',[LoteController::class, 'cadastro_lote']) ->name('cadastro_lote')->middleware(LogadoWebMiddleware::class);
route::get('/cadastro_alimento',[AlimentoController::class, 'cadastro_alimento']) ->name('cadastro_alimento')->middleware(LogadoWebMiddleware::class);
route::get('/marcar_presenca',[PresencaController::class, 'marcar_presenca']) ->name('marcar_presenca')->middleware(LogadoWebMiddleware::class);
route::get('/alunos_presentes',[PresencaController::class, 'alunos_presentes']) ->name('alunos_presentes')->middleware(LogadoWebMiddleware::class);
route::get('/modalidades',[ModalidadeController::class, 'modalidades']) ->name('modalidades')->middleware(LogadoWebMiddleware::class);
route::get('/cadastro_aluno_presenca',[ModalidadeController::class, 'cadastro_aluno_presenca']) ->name('cadastro_aluno_presenca')->middleware(LogadoWebMiddleware::class);
route::get('/cadastro_dicas',[DicasController::class, 'cadastro_dicas']) ->name('cadastro_dicas')->middleware(LogadoWebMiddleware::class);
route::get('/funcionarios',[FuncionarioController::class, 'funcionarios']) ->name('funcionarios')->middleware(LogadoWebMiddleware::class);
route::get('/cadastro_funcionario',[FuncionarioController::class, 'cadastro_funcionario']) ->name('cadastro_funcionario')->middleware(LogadoWebMiddleware::class);
route::get('/login',[LoginController::class, 'login_aula']) ->name('login');
route::get('/home',[HomeController::class, 'mostrarHome'])->name('home')->middleware(LogadoWebMiddleware::class);
route::get('/painel_funcionario',[FuncionarioController::class, 'mostrarAdmin'])->name('painel_funcionario')->middleware(LogadoAdminMiddleware::class);
route::get('/cadastro_funcionario_aula',[FuncionarioController::class, 'cadastro_funcionario_html'])->middleware(LogadoWebMiddleware::class)->name('cadastro_funcionario_aula');
route::get('/tabela',[CardapioController::class, 'tabela_html'])->name('tabela')->middleware(LogadoWebMiddleware::class);
Route::get('/editar_cardapio/{id}', [CardapioController::class, 'editar_cardapio'])->name('editar_cardapio')->middleware(LogadoWebMiddleware::class);