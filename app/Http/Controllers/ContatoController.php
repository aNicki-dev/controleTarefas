<?php

namespace App\Http\Controllers;

use App\Models\Contato;
use Illuminate\Http\Request;

class ContatoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $contato = Contato::all();     

        return view('contato',compact('contato'));

    }
    
    public function indexApi()
    {
        $contato = Contato::all();
        return$contato;      
    }
    

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return 
        view('Contato');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $contato = new Contato();
        $contato-> nome = $request -> txNome;
        $contato-> email = $request -> txEmail;
        $contato-> assunto = $request -> txAssunto;
        $contato-> mensagem = $request -> txMensagem;
        $contato->created_at = date('Y-m-d H:i:s');
        $contato -> updated_at = date('Y-m-d H:i:s');
        $contato->save();

        return redirect()->route('contato.index')->with('sucesso', 'Mensagem enviada com sucesso!');
        return view('contato');
        
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
