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

        Auth::login($user);

        return redirect('/home');
    }

    public function fazerLogin(Request $request)
    {
        $credenciais = [
            'email' => $request->txEmail,
            'password' => $request->txSenha
        ];

        if(Auth::attempt($credenciais)){

            $request->session()->regenerate();

            return redirect('dashboard');

        }

        return redirect('/login')
            ->with('erro', 'Email ou senha inválidos');
    }

    public function fazerLogOut(Request $request)
    {
        Auth::logout();

        return redirect('/login');
    }
}