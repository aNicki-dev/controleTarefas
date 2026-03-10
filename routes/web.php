<?php

use Illuminate\Support\Facades\Route;
use App\Models\Tarefa;
use App\Models\Usuario;
use App\Http\Controllers\ContatoController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('home');
});

Route::get('/consulta', function () {

    $tarefas = Tarefa::all();
    $usuarios = Usuario::all();

    return view('consulta', compact('tarefas', 'usuarios'));
});

Route::get('/consulta/tarefas', function () {
    $tarefas = Tarefa::all();
    return view('consulta-tarefas', compact('tarefas'));
});

Route::get('/consulta/usuarios', function () {
    $usuarios = Usuario::all();
    return view('consulta-usuarios', compact('usuarios'));
});

Route::get('/consulta/geral', function () {
    $tarefas = Tarefa::all();
    $usuarios = Usuario::all();
    $usuariosComMaisTarefas = Usuario::withCount('tarefas')
                            ->orderBy('tarefas_count', 'desc')
                            ->get();
    return view('consulta-geral', compact('tarefas', 'usuarios', 'usuariosComMaisTarefas'));
});

Route::get('/tarefa','App\Http\Controllers\TarefaController@index');


Route::get('/usuario','App\Http\Controllers\UsuarioController@index');

Route::get('/contato', [ContatoController::class, 'index'])->name('contato.index');
Route::post('/criar-contato', [ContatoController::class, 'store'])->name('contato.store');
Route::get('/enviar-contato', [ContatoController::class, 'create'])->name('contato.create');




