<?php

use Illuminate\Support\Facades\Route;
use App\Models\Tarefa;
use App\Models\Usuario;
use App\Http\Controllers\ContatoController;
use App\Http\Controllers\TarefaController;
use App\Http\Middleware\Authenticate;
use App\Http\Controllers\UsuarioController;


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

Route::get('/', function () {
    $tarefas = Tarefa::all();
    return view('home', compact('tarefas'));
});

Route::get('/usuario', 'App\Http\Controllers\UsuarioController@index');

// Tarefa - agora usando TarefaController
Route::get('/tarefa', [TarefaController::class, 'index'])->name('tarefa.index');
Route::post('/criar-tarefa', [TarefaController::class, 'store'])->name('tarefa.store');

// Contato
Route::get('/contato', [ContatoController::class, 'index'])->name('contato.index');
Route::post('/criar-contato', [ContatoController::class, 'storeApi'])->name('contato.store');
Route::get('/enviar-contato', [ContatoController::class, 'create'])->name('contato.create');
Route::get('/contato/indexApi', [ContatoController::class, 'indexApi'])->name('contato.indexApi');

// Mostrar formulário de edição
Route::get('/contato/{id}/editar', [ContatoController::class, 'edit'])->name('contato.edit');

// Atualizar contato
Route::put('/contato/{id}', [ContatoController::class, 'updateApi'])->name('contato.update');

// Deletar contato
Route::delete('/contato/{id}', [ContatoController::class, 'destroyApi'])->name('contato.destroy');

Route::get('/tarefa/{id}/editar', [TarefaController::class, 'edit'])->name('tarefa.edit');
Route::put('/tarefa/{id}', [TarefaController::class, 'update'])->name('tarefa.update');
Route::delete('/tarefa/{id}', [TarefaController::class, 'destroy'])->name('tarefa.destroy');

Route::patch('/tarefa/{id}/status', [TarefaController::class, 'updateStatus'])->name('tarefa.status');

//Aula 12/05 A-Z/Z-A e filtros
Route::get('/tarefas/{ordem}', [TarefaController::class, 'ordenar']);

Route::get('/relatorio', [TarefaController::class, 'relatorio']);
Route::get('/dashboard', [TarefaController::class, 'dashboard']);

// //Acessar a View para a criação do usuário
// Route::get('/usuario', function () {
//     return view('usuario');
// });

// //Chamar o store para criar o usuário
// Route::post('/usuario-criar','App\Http\Controllers\UsuarioController@store');

// Route::get('/login', function () {
// return view('login');

// })->name('login');

// Route::get('/dashboard', function () {

// return view('paineladministrativo/dashboard');

// })->middleware(Authenticate::class);

// Route::post('/fazerLogin','App\Http\Controllers\UsuarioController@fazerLogin');
// Route::get('/logout','App\Http\Controllers\UsuarioController@fazerLogOut');