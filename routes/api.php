<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AlunoController;
use App\Http\Controllers\AlimentoController;
use App\Http\Controllers\CardapioController;
use App\Http\Controllers\DicasController;
use App\Http\Controllers\FuncionarioController;
use App\Http\Controllers\LoteController;
use App\Http\Controllers\AlunoPresencaController;
use App\Http\Controllers\ModalidadeController;
use App\Http\Controllers\AlunoTurmaController;
use App\Http\Controllers\PresencaController;
use App\Http\Middleware\LoginApiMiddleware;
use App\Http\Middleware\FuncionarioApiMiddleware;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/aluno_cadastro', [AlunoController::class, 'salvar_usuario']);
Route::get('/ver_aluno', [AlunoController::class, 'ver_aluno'])->middleware(LoginApiMiddleware::class);
Route::get('/listar_alunos', [AlunoController::class, 'listar_alunos'])->middleware(FuncionarioApiMiddleware::class);
Route::get('/listar_alunos_simples', [AlunoController::class, 'listar_alunos_simples'])->middleware(FuncionarioApiMiddleware::class);
Route::put('/alterar_usuario', [AlunoController::class, 'alterar_usuario'])->middleware(LoginApiMiddleware::class);
Route::delete('/deletar_usuario', [AlunoController::class, 'deletar_usuario'])->middleware(LoginApiMiddleware::class);

Route::post('/salvar_alimento', [AlimentoController::class,'salvar_alimento'])->middleware(FuncionarioApiMiddleware::class);
Route::get('/ver_alimento', [AlimentoController::class, 'ver_alimento'])->middleware(FuncionarioApiMiddleware::class);
Route::get('/listar_alimentos', [AlimentoController::class, 'listar_alimentos']);
Route::put('/alterar_alimento', [AlimentoController::class, 'alterar_alimento'])->middleware(FuncionarioApiMiddleware::class);
Route::delete('/deletar_alimento', [AlimentoController::class, 'deletar_alimento'])->middleware(FuncionarioApiMiddleware::class);

Route::get('/ver_cardapio', [CardapioController::class, 'ver_cardapio']);
Route::post('/salvar_cardapio', [CardapioController::class, 'salvar_cardapio'])->middleware(FuncionarioApiMiddleware::class);
Route::delete('/deletar_cardapio', [CardapioController::class, 'deletar_cardapio'])->middleware(FuncionarioApiMiddleware::class);
Route::put('/editar_cardapio', [CardapioController::class, 'alterar_cardapio'])->middleware(FuncionarioApiMiddleware::class);

route::post('/salvar_dica', [DicasController::class, 'salvar_dica'])->middleware(FuncionarioApiMiddleware::class);
route::get('/ver_dica', [DicasController::class, 'ver_dica']);
route::get('/listar_dicas', [DicasController::class, 'listar_dicas']);
route::put('/alterar_dica', [DicasController::class, 'alterar_dica'])->middleware(FuncionarioApiMiddleware::class);
route::delete('/deletar_dica', [DicasController::class, 'deletar_dica'])->middleware(FuncionarioApiMiddleware::class);

route::post('/salvar_funcionario', [FuncionarioController::class, 'salvar_funcionario']);
route::get('/ver_funcionario', [FuncionarioController::class, 'ver_funcionario'])->middleware(FuncionarioApiMiddleware::class);
route::get('/listar_funcionarios', [FuncionarioController::class, 'listar_funcionarios'])->middleware(FuncionarioApiMiddleware::class);
route::get('/listar_funcionarios_simples', [FuncionarioController::class, 'listar_funcionarios_simples'])->middleware(FuncionarioApiMiddleware::class);
route::put('/alterar_funcionario', [FuncionarioController::class, 'alterar_funcionario'])->middleware(FuncionarioApiMiddleware::class);
route::delete('/deletar_funcionario', [FuncionarioController::class, 'deletar_funcionario'])->middleware(FuncionarioApiMiddleware::class);

route::post('/salvar_lote', [LoteController::class, 'salvar_lote'])->middleware(FuncionarioApiMiddleware::class);
route::get('/ver_lote', [LoteController::class, 'ver_lote'])->middleware(FuncionarioApiMiddleware::class);
route::get('/listar_lotes/{id}', [LoteController::class, 'listar_lotes'])->middleware(FuncionarioApiMiddleware::class);
route::get('/listar_lotes_simples', [LoteController::class, 'listar_lotes_simples'])->middleware(FuncionarioApiMiddleware::class);
route::put('/alterar_lote', [LoteController::class, 'alterar_lote'])->middleware(FuncionarioApiMiddleware::class);
route::delete('/deletar_lote', [LoteController::class, 'deletar_lote'])->middleware(FuncionarioApiMiddleware::class);

route::post('/salvar_aluno_presenca', [AlunoPresencaController::class, 'salvar_aluno_presenca'])->middleware(FuncionarioApiMiddleware::class);
route::get('/ver_aluno_presenca', [AlunoPresencaController::Class, 'ver_aluno_presenca'])->middleware(FuncionarioApiMiddleware::class);
route::get('/listar_alunos_presenca', [AlunoPresencaController::Class, 'listar_alunos_presenca'])->middleware(FuncionarioApiMiddleware::class);
route::put('/alterar_aluno', [AlunoPresencaController::Class, 'alterar_aluno'])->middleware(FuncionarioApiMiddleware::class);
Route::delete('/deletar_aluno', [AlunoPresencaController::Class, 'deletar_aluno'])->middleware(FuncionarioApiMiddleware::class);

route::post('/salvar_modalidade', [ModalidadeController::class, 'salvar_modalidade'])->middleware(FuncionarioApiMiddleware::class);
route::get('/ver_modalidade', [ModalidadeController::class, 'ver_modalidade'])->middleware(FuncionarioApiMiddleware::class);
route::get('/listar_modalidades', [ModalidadeController::class, 'listar_modalidades'])->middleware(FuncionarioApiMiddleware::class);
route::put('/alterar_modalidade', [ModalidadeController::class, 'alterar_modalidade'])->middleware(FuncionarioApiMiddleware::class);
route::delete('/deletar_modalidade', [ModalidadeController::class, 'deletar_modalidade'])->middleware(FuncionarioApiMiddleware::class);
route::post('/salvar_aluno_turma', [AlunoTurmaController::class, 'salvar_aluno_turma'])->middleware(FuncionarioApiMiddleware::class);

route::get('/ver_aluno_turma', [AlunoTurmaController::class, 'ver_aluno_turma'])->middleware(FuncionarioApiMiddleware::class);
route::put('/alterar_aluno_turma', [AlunoTurmaController::class, 'alterar_aluno_turma'])->middleware(FuncionarioApiMiddleware::class);
route::delete('/deletar_aluno_turma', [AlunoTurmaController::class, 'deletar_aluno_turma'])->middleware(FuncionarioApiMiddleware::class);

route::post('/salvar_presenca', [PresencaController::class, 'salvar_presenca'])->middleware(FuncionarioApiMiddleware::class);
route::get('/ver_presenca', [PresencaController::class, 'ver_presenca'])->middleware(FuncionarioApiMiddleware::class);
route::get('/listar_presencas', [PresencaController::class, 'listar_presencas'])->middleware(FuncionarioApiMiddleware::class);
route::put('/alterar_presenca', [PresencaController::class, 'alterar_presenca'])->middleware(FuncionarioApiMiddleware::class);
route::delete('/deletar_presenca', [PresencaController::class, 'deletar_presenca'])->middleware(FuncionarioApiMiddleware::class);

route::post('/login', [AlunoController::class, 'login']);
route::post('/login_funcionario', [FuncionarioController::class, 'login_funcionario']);
Route::delete('/logout_funcionario',[FuncionarioController::class, 'logout_funcionario'])->middleware(FuncionarioApiMiddleware::class);
Route::delete('/logout',[AlunoController::class, 'logout'])->middleware(LoginApiMiddleware::class);