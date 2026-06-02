<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UsuarioController extends Controller
{

    public function store(Request $request)
    {
        $user = new User();

        $user->name = $request->txNome;
        $user->email = $request->txEmail;
        $user->password = Hash::make($request->txSenha);

        $user->save();

        return redirect('/login')
            ->with('mensagem', 'Usuário cadastrado com sucesso!');
    }

    public function fazerLogin(Request $request)
    {
        $credenciais = [ 
            'email' => $request->email,
            'password' => $request->password
        ];

        if(Auth::attempt($credenciais)){

            $request->session()->regenerate();

            return redirect('home');

        }

        return redirect('/login')
            ->with('erro', 'Email ou senha inválidos');
    }

    public function fazerLogOut(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/login');
    }
}