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
        if(!auth()->check()) return redirect()
            ->back()
            ->with("toast_error","Você precisa ser administrador do sistema para acessar essa funcionalidade.");
        
        $cidades = Cidades::all();
        $unidades = UnidadesIntranet::all();
        $notificacoes = Notificacoes::with('notificacoes_alvo')
            ->orderBy('publicado', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        $notificacoes_ativas = verificarNotificacoes();
            
        return view('notificacoes.criar')
            ->with('cidades', $cidades)
            ->with('unidades', $unidades)
            ->with('notificacoes', $notificacoes)
            ->with('notificacoes_ativas', $notificacoes_ativas);
    }

    public function store(Request $request)
    {
        //ISSO FOI TAO DIFICIL FAZER QUE TENHO QUE DETALHAR EM COMENTARIOS

        //PARA TESTES
        //logger('Dados recebidos:', $request->all());

        //SE AS UNIDADES FOR UM ARRAY, EXTRAI ELES DO JSON ANTES DE VALIDAR
        if (is_array($request->input('siglas_unidade'))) {
            $request->merge([
                'siglas_unidade' => $request->input('siglas_unidade')[0],
            ]);
        }
        $validatedData = $request->validate([
            'mensagem' => 'required|string',
            'assunto' => 'required|string',
            'sigla_cidade' => 'required|string',
            'siglas_unidade' => 'required|json',
        ]);

        //PARA TESTES
        //dd($validatedData);
        //logger('Siglas Unidade (validated):', $validatedData['siglas_unidade']);

        // DECODIFICA O JSON PARA FORMAR O ARRAY
        $siglasUnidade = json_decode($validatedData['siglas_unidade'], true);

        //SE FOR UM ARRAY PARA O PHP
        if (is_array($siglasUnidade)) {

            //CRIA A NOTIFICAÇÃO
            $notificacao = Notificacoes::create([
                'mensagem' => $validatedData['mensagem'],
                'publicado' => true,
                'assunto' => $validatedData['assunto'],
                'autor' => auth()->user()->name,
            ]);

            //PARA CADA UNIDADE NO ARRAY, GERA UM ALVO PARA A NOTIFICAÇÃO CRIADA ACIMA
            foreach ($siglasUnidade as $siglaUnidade) {
                NotificacoesAlvo::create([
                    'notificacao_id' => $notificacao->id,
                    'alvo' => $validatedData['sigla_cidade'] . '-' . $siglaUnidade,
                ]);
            }
        }

        return redirect()->route('notificacao.home')->with('toast_success', 'Notificação criada com sucesso');
    }
    public function atualizarPublicado($id)
    {
        if (!auth()->check()){
            return redirect()->back()
            ->with('toast_error','Você tentou burlar uma notificação, os administradores foram alertados!');
        }
        $notificacao = Notificacoes::findOrFail($id);
        
        if ($notificacao->publicado == true){
            $notificacao->publicado = false;
            $notificacao->save();
            return redirect()->back()
            ->with('toast_success',"A notificação ID: {$notificacao->id} foi DESPUBLICADA com sucesso!");
        }
        else if ($notificacao->publicado == false){
            $notificacao->publicado = true;
            $notificacao->save();
            return redirect()->back()
            ->with('toast_success',"A notificação ID: {$notificacao->id} foi PUBLICADA com sucesso!");
        }
        else{
            return redirect()->back()
            ->with("toast_error","Não foi possível identificar o status dessa notificação, tente novamente.");
        }
    }

    public function lista()
    {
        $notificacoes = verificarNotificacoes();

        return view('notificacoes.lista')
        ->with('notificacoes_ativas', $notificacoes);
    }

    public function view($id)
    {
        $notificacoes_ativas = verificarNotificacoes();
        $notificacao = Notificacoes::findOrFail($id);

        if (!auth()->check() && $notificacao->publicado == false)
        {
            return redirect()->back()
            ->with('toast_error','Impossível ler essa mensagem, ela não está publicada');
        }

        return view('notificacoes.ver')
            ->with('notificacao', $notificacao)
            ->with('notificacoes_ativas', $notificacoes_ativas);
    }
}
