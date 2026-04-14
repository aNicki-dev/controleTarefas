<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\UsuarioController;


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('/contato','App\Http\Controllers\ContatoController@indexApi');
Route::post('/contato','App\Http\Controllers\ContatoController@storeApi');
Route::delete('/contato/{id}','App\Http\Controllers\ContatoController@destroyApi');
Route::put('/contato/{id}','App\Http\Controllers\ContatoController@updateApi');


Route::get('/tarefa','App\Http\Controllers\TarefaController@indexApi');


Route::post('/login', [UsuarioController::class, 'login']);
Route::middleware('auth:sanctum')->get('/perfil', [UsuarioController::class, 'perfil']);