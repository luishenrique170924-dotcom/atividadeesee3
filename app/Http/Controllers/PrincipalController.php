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

    // Método para a página "Sobre Nós"
    public function sobre()
    {
        return view('sobre');
    }

    // Método para a pagina "Contato"
    public function contato()
    {
        return view('contato');
    }

    // Método para a pagina "contato-dados"
    public function contatodados(Request $request)
{
    // Receber os dados do formulário
    $nome = $request->input('nome');
    $email = $request->input('email');
    $telefone = $request->input('telefone');

    // Passar os dados para a view
    return view('contato', compact('nome', 'email', 'telefone'));
}

    

    




}
    
    