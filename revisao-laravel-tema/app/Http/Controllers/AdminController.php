<?php

namespace App\Http\Controllers;

class AdminController extends Controller
{
    public function painel()
    {
        $arquivo = storage_path('app/ordens.json');
        $conteudo = file_exists($arquivo) ? file_get_contents($arquivo) : '[]';
        $ordens = json_decode($conteudo ?: '[]', true);
        $ordens = is_array($ordens) ? $ordens : [];

        $tipos = [];
        foreach ($ordens as $ordem) {
            foreach ($ordem['servicos'] ?? [] as $servico) {
                $tipo = $servico['tipo'] ?? 'outros';
                $tipos[$tipo] = ($tipos[$tipo] ?? 0) + 1;
            }
        }

        return view('admin.painel', [
            'cadastrados' => $ordens,
            'porTipo' => $tipos,
        ]);
    }

    public function limpar()
    {
        $arquivo = storage_path('app/ordens.json');
        file_put_contents($arquivo, '[]');

        session()->forget(['ordens', 'servicos']);

        return redirect()
            ->route('admin.painel')
            ->with('sucesso', 'Cadastros apagados.');
    }
}