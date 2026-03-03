<?php

use Illuminate\Support\Facades\Route;
use App\Models\Tarefa;
use App\Models\Usuario;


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

Route::get('/tarefa','App\Http\Controllers\TarefaController@index');


Route::get('/usuario','App\Http\Controllers\UsuarioController@index');



