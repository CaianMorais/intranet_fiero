<?php

namespace App\Http\Controllers;

use App\Models\Notificacoes;
use App\Models\NotificacoesAlvo;
use App\Models\Cidades;
use App\Models\UnidadesIntranet;
use Illuminate\Http\Request;

class NotificacoesController extends Controller
{
    public function criar()
    {
        $cidades = Cidades::all();
        $unidades = UnidadesIntranet::all();
        return view('notificacoes.criar')
            ->with('cidades', $cidades)
            ->with('unidades', $unidades);
    }

    public function store(Request $request)
    {
        logger($request->all());
        $validatedData = $request->validate([
            'mensagem' => 'required|string',
            'sigla_cidade' => 'required|string',
            'siglas_unidade' => 'required|array|min:1',
        ]);

        $notificacao = Notificacoes::create([
            'mensagem' => $validatedData['mensagem'],
            'publicado' => true,
        ]);

        foreach ($validatedData['siglas_unidade'] as $siglaUnidade) {
            NotificacoesAlvo::create([
                'notificacao_id' => $notificacao->id,
                'alvo' => $validatedData['sigla_cidade'] . '-' . $siglaUnidade,
            ]);
        }

        return redirect()->route('notificacao.criar')->with('toast_success', 'Notificação criada com sucesso');
    }
}
