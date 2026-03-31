<?php

namespace App\Http\Controllers;

use App\Models\Contato;
use Illuminate\Http\Request;

class ContatoController extends Controller
{
    public function index()
    {
        $contato = Contato::all();     
        return view('contato', compact('contato'));
    }
    
    public function indexApi()
    {
        $contato = Contato::all();
        return $contato;
    }

    public function create()
    {
        return view('contato'); // padronizado (minúsculo)
    }

    public function storeApi(Request $request)
    {
        $request->validate([
            'txNome' => 'required|max:255',
            'txEmail' => 'required|email',
            'txAssunto' => 'required|max:255',
            'txMensagem' => 'required'
        ]);

        $contato = new Contato();
        $contato->nome = $request->txNome;
        $contato->email = $request->txEmail;
        $contato->assunto = $request->txAssunto;
        $contato->mensagem = $request->txMensagem;
        $contato->save();

        return redirect()
            ->route('contato.index')
            ->with('sucesso', 'Mensagem enviada com sucesso!');
    }

    public function edit(string $id)
    {
        $contato = Contato::findOrFail($id);
        return view('editar-contato', compact('contato'));
    }

    public function updateApi(Request $request, string $id)
    {
        $request->validate([
            'txNome' => 'required|max:255',
            'txEmail' => 'required|email',
            'txAssunto' => 'required|max:255',
            'txMensagem' => 'required'
        ]);

        $contato = Contato::findOrFail($id);

        $contato->nome = $request->txNome;
        $contato->email = $request->txEmail;
        $contato->assunto = $request->txAssunto;
        $contato->mensagem = $request->txMensagem;

        $contato->save();

        return redirect()
            ->route('contato.index')
            ->with('sucesso', 'Contato atualizado com sucesso!');
    }

    public function destroyApi(string $id)
    {
        $contato = Contato::findOrFail($id);
        $contato->delete();

        return redirect()
            ->route('contato.index')
            ->with('sucesso', 'Contato excluído com sucesso!');
    }
}