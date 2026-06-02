<?php

use Illuminate\Support\Facades\Route;
use App\Models\Tarefa;
use App\Models\Usuario;

use App\Http\Controllers\ContatoController;
use App\Http\Controllers\TarefaController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\HomeController;

use App\Http\Middleware\Authenticate;


/*
|--------------------------------------------------------------------------
| Página inicial
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('login');
});


/*
|--------------------------------------------------------------------------
| Login e Cadastro
|--------------------------------------------------------------------------
*/

// Tela cadastro
Route::get('/usuario', function () {
    return view('usuario');
});

// Criar usuário
Route::post('/usuario-criar', [UsuarioController::class, 'store']);


// Tela login
Route::get('/login', function () {
    return view('login');
})->name('login');


// Fazer login
Route::post('/fazerLogin', [UsuarioController::class, 'fazerLogin']);


// Logout
Route::get('/logout', [UsuarioController::class, 'fazerLogOut']);



/*
|--------------------------------------------------------------------------
| Home
|--------------------------------------------------------------------------
*/

Route::get('/home', [HomeController::class, 'home'])
    ->middleware(Authenticate::class);



/*
|--------------------------------------------------------------------------
| Consultas
|--------------------------------------------------------------------------
*/

Route::get('/consulta', function () {
    $tarefas = Tarefa::all();
    $usuarios = Usuario::all();

    return view('consulta', compact('tarefas', 'usuarios'));
})->middleware(Authenticate::class);


Route::get('/consulta/tarefas', function () {
    $tarefas = Tarefa::all();

    return view('consulta-tarefas', compact('tarefas'));
})->middleware(Authenticate::class);


Route::get('/consulta/usuarios', function () {
    $usuarios = Usuario::all();

    return view('consulta-usuarios', compact('usuarios'));
})->middleware(Authenticate::class);


Route::get('/consulta/geral', function () {

    $tarefas = Tarefa::all();

    $usuarios = Usuario::all();

    $usuariosComMaisTarefas = Usuario::withCount('tarefas')
        ->orderBy('tarefas_count', 'desc')
        ->get();

    return view(
        'consulta-geral',
        compact('tarefas', 'usuarios', 'usuariosComMaisTarefas')
    );

})->middleware(Authenticate::class);



/*
|--------------------------------------------------------------------------
| Tarefas
|--------------------------------------------------------------------------
*/

// Página tarefas
Route::get('/tarefa', [TarefaController::class, 'index'])
    ->name('tarefa.index')
    ->middleware(Authenticate::class);


// Criar tarefa
Route::post('/criar-tarefa', [TarefaController::class, 'store'])
    ->name('tarefa.store')
    ->middleware(Authenticate::class);


// Editar tarefa
Route::get('/tarefa/{id}/editar', [TarefaController::class, 'edit'])
    ->name('tarefa.edit')
    ->middleware(Authenticate::class);


// Atualizar tarefa
Route::put('/tarefa/{id}', [TarefaController::class, 'update'])
    ->name('tarefa.update')
    ->middleware(Authenticate::class);


// Deletar tarefa
Route::delete('/tarefa/{id}', [TarefaController::class, 'destroy'])
    ->name('tarefa.destroy')
    ->middleware(Authenticate::class);


// Atualizar status
Route::patch('/tarefa/{id}/status', [TarefaController::class, 'updateStatus'])
    ->name('tarefa.status')
    ->middleware(Authenticate::class);


// Ordenação
Route::get('/tarefas/{ordem}', [TarefaController::class, 'ordenar'])
    ->middleware(Authenticate::class);


// Relatório
Route::get('/relatorio', [TarefaController::class, 'relatorio'])
    ->middleware(Authenticate::class);


// Dashboard
Route::get('/dashboard', [TarefaController::class, 'dashboard'])
    ->middleware(Authenticate::class);



/*
|--------------------------------------------------------------------------
| Contato
|--------------------------------------------------------------------------
*/

// Página contato
Route::get('/contato', [ContatoController::class, 'index'])
    ->name('contato.index')
    ->middleware(Authenticate::class);


// Criar contato
Route::post('/criar-contato', [ContatoController::class, 'storeApi'])
    ->name('contato.store')
    ->middleware(Authenticate::class);


// Tela envio contato
Route::get('/enviar-contato', [ContatoController::class, 'create'])
    ->name('contato.create')
    ->middleware(Authenticate::class);


// Listar contatos
Route::get('/contato/indexApi', [ContatoController::class, 'indexApi'])
    ->name('contato.indexApi')
    ->middleware(Authenticate::class);


// Editar contato
Route::get('/contato/{id}/editar', [ContatoController::class, 'edit'])
    ->name('contato.edit')
    ->middleware(Authenticate::class);


// Atualizar contato
Route::put('/contato/{id}', [ContatoController::class, 'updateApi'])
    ->name('contato.update')
    ->middleware(Authenticate::class);


// Deletar contato
Route::delete('/contato/{id}', [ContatoController::class, 'destroyApi'])
    ->name('contato.destroy')
    ->middleware(Authenticate::class);