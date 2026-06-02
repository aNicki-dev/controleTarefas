<?php

namespace App\Http\Controllers;

use App\Models\Tarefa;

class HomeController extends Controller
{
    public function home()
    {
        $tarefas = Tarefa::all();

        return view('home', compact('tarefas'));
    }
}