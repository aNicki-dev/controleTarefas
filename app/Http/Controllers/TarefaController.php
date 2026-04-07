<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tarefa;

class TarefaController extends Controller
{

    public function index()
    {   
        $tarefas = Tarefa::all();
        return view('tarefa', compact('tarefas')); 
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