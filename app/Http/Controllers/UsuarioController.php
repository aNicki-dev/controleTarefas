<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;
use Illuminate\Support\Facades\Auth; 
use Illuminate\Auth\AuthenticationException; 
use Illuminate\Support\Facades\Hash;

class UsuarioController extends Controller
{

    public function index()
    {   
        $usuario = Usuario::all();
        return view('usuario')->with('usuario',$usuario);        
    }
    

    public function create()
    {
        
    }


    public function store(Request $request)
    {

        $user = new Usuario();
        $user->name = $request->txNome;
        $user->email = $request->txEmail;
        $user -> password = Hash::make($request->txSenha);
        $user->created_at = date('Y-m-d');
        $user->updated_at = date('Y-m-d');
        $user ->save();

        //Auth::login($user);

        return redirect('dashboard')->with('mensagem', 'Usuário criado com sucesso!');
    }


    public function fazerLogin(Request $request)
    {

        if(!Auth::attempt($request->only(['email','password']))){
        return redirect('/login');
        }

        else{
        return redirect('dashboard');
        }

    }

    public function fazerLogOut(Request $request)
    {

        Auth::logout();
        return redirect('/login');

    }

 
    public function show(string $id)
    {
        
    }

 
    public function edit(string $id)
    {
        
    }


    public function update(Request $request, string $id)
    {
        
    }


    public function destroy(string $id)
    {
        
    }
}