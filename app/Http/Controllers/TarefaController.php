<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tarefa;
use Illuminate\Support\Facades\DB;

class TarefaController extends Controller
{
    public function index()
    {   
        $tarefas = Tarefa::all();
        return view('tarefa', compact('tarefas')); 
    }

    public function ordenar($ordem = 'asc')
    {
        if($ordem != 'asc' && $ordem != 'desc'){
            $ordem = 'asc';
        }

        $sql = "select * from tarefa order by id $ordem";

        $tarefas = DB::select($sql);

        return view('tarefa', compact('tarefas'));
    }

    public function relatorio(){
    $concluidas = DB::table('tarefa')
        ->where('status', 'concluída')
        ->count();

    $andamento = DB::table('tarefa')
        ->where('status', 'em andamento')
        ->count();

    $pendentes = DB::table('tarefa')
        ->where('status', 'pendente')
        ->count();

    $total = DB::table('tarefa')->count();

    return view('relatorio', compact(
        'total',
        'concluidas',
        'andamento',
        'pendentes'
    ));
}
    public function dashboard(){
    $concluidas = DB::table('tarefa')
        ->where('status', 'concluída')
        ->count();

    $andamento = DB::table('tarefa')
        ->where('status', 'em andamento')
        ->count();

    $pendentes = DB::table('tarefa')
        ->where('status', 'pendente')
        ->count();

    $total = DB::table('tarefa')->count();
    $naoConcluidas = $pendentes + $andamento;

    return view('dashboard', compact(
        'total',
        'concluidas',
        'andamento',
        'pendentes',
        'naoConcluidas'
    ));
}
    
    public function indexApi()
    {
        $tarefa = Tarefa::all();
        return$tarefa;      
    }
    

    public function create()
    {
        return 
        view('Tarefa');
    }



    public function store(Request $request)
    {
        $tarefa = new Tarefa();
        $tarefa->nomeTarefa = $request->txNomeTarefa;
        $tarefa->descTarefa = $request->txDescTarefa;
        $tarefa->created_at = date('Y-m-d H:i:s');
        $tarefa->updated_at = date('Y-m-d H:i:s');
        $tarefa->save();

        return redirect()->route('tarefa.index')->with('sucesso', 'Tarefa cadastrada com sucesso!');
    }

 
    public function show(string $id)
    {
        
    }

 
    public function edit(string $id)
    {
        $tarefa = Tarefa::findOrFail($id);
        return view('tarefa-editar', compact('tarefa'));
    }

    public function update(Request $request, string $id)
    {
        $tarefa = Tarefa::findOrFail($id);
        $tarefa->nomeTarefa = $request->txNomeTarefa;
        $tarefa->descTarefa = $request->txDescTarefa;
        $tarefa->status = $request->txStatus;
        $tarefa->prioridade = $request->txPrioridade;
        $tarefa->dataVencimento = $request->txData;
        $tarefa->updated_at = date('Y-m-d H:i:s');
        $tarefa->save();

        return redirect()->route('tarefa.index')->with('sucesso', 'Tarefa atualizada com sucesso!');
    }

    public function updateStatus(Request $request, string $id)
    {
        $tarefa = Tarefa::findOrFail($id);
        $tarefa->status = $request->status;
        $tarefa->updated_at = date('Y-m-d H:i:s');
        $tarefa->save();

        return redirect()->back()->with('sucesso', 'Status atualizado!');
    }

    public function destroy(string $id)
    {
        $tarefa = Tarefa::findOrFail($id);
        $tarefa->delete();

        return redirect()->route('tarefa.index')->with('sucesso', 'Tarefa excluída com sucesso!');
    }
}