<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\ContatoController;
use App\Http\Controllers\TarefaController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


// CONTATOS

Route::get('/contato', [ContatoController::class, 'indexApi']);

Route::post('/contato', [ContatoController::class, 'storeApi']);

Route::delete('/contato/{id}', [ContatoController::class, 'destroyApi']);

Route::put('/contato/{id}', [ContatoController::class, 'updateApi']);


// TAREFAS

Route::get('/tarefa', [TarefaController::class, 'indexApi']);


// AUTH

Route::post('/register', [UsuarioController::class, 'store']);
Route::post('/login', [UsuarioController::class, 'fazerLogin']);
Route::middleware('auth:sanctum')->get(
    '/perfil',
    [UsuarioController::class, 'perfil']
);