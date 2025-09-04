<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PrincipalController extends Controller
{
    // Método para a página "Missão, Chef"
    public function chef()
    {
        return view('chef'); 
    }

    // Método para a página "Cartão de Visita"
    public function card()
    {
        return view('card');
    }

    // Método para a página "Perfil Online"
    public function profile()
    {
        return view('profile'); 
    }
}
    
    