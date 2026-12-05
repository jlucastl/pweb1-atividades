<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PaginaController extends Controller
{
    public function inicio()
    {
        return view('inicio', [
            'sistema' => 'Oficina Mecânica',
            'tema' => 'Tema 12: gestão de serviços e ordens de oficina mecânica',
        ]);
    }

    public function contato(Request $request)
    {
        if ($request->isMethod('post')) {
            $request->validate([
                'mensagem' => 'required|min:10',
            ]);

            return back()->with('sucesso', 'Mensagem recebida com sucesso pela oficina!');
        }

        return view('contato');
    }
}