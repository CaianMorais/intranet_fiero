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
        $totalPage = 10;
        $notificacoes = Notificacoes::with('notificacoes_alvo')
            ->orderBy('publicado', 'desc')
            ->orderBy('id', 'desc')
            ->paginate($totalPage);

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

        //RECEBE OS DADOS DO REQUEST
        $siglasJson = $request->input('siglas_unidade');
        $cidadesJson = $request->input('sigla_cidade');

        //VERIFICA SE SÃO ARRAYS
        if (is_array($siglasJson)) {
            $siglasJson = $siglasJson[0];
        }

        if (is_array($cidadesJson)) {
            $cidadesJson = $cidadesJson[0];
        }

        // Decodifica os JSONs
        $siglasUnidade = json_decode($siglasJson, true);
        $siglasCidade = json_decode($cidadesJson, true);

        //VALIDA O ASSUNTO E A MSG
        $validatedData = $request->validate([
            'mensagem' => 'required|string',
            'assunto' => 'required|string',
        ]);

        //PARA TESTES
        //dd($validatedData);
        //logger('Siglas Unidade (validated):', $validatedData['siglas_unidade']);
        //logger('Siglas Cidade (validated):', $validatedData['siglas_cidade']);

        //CRIA A NOTIFICAÇÃO
        $notificacao = Notificacoes::create([
            'mensagem' => $validatedData['mensagem'],
            'publicado' => true,
            'assunto' => $validatedData['assunto'],
            'autor' => auth()->user()->name,
            'visualizacoes' => 0,
        ]);

        //PARA CADA UNIDADE NO ARRAY, GERA UM ALVO PARA A NOTIFICAÇÃO CRIADA ACIMA
        foreach ($siglasCidade as $cidade) {
            foreach ($siglasUnidade as $unidade) {
                NotificacoesAlvo::create([
                    'notificacao_id' => $notificacao->id,
                    'alvo' => "{$cidade}-{$unidade}",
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
            ->with('toast_success',"A notificação ID: {$notificacao->id} foi DESPUBLICADA com sucesso!")
            ->withFragment('tabelaNotificacoes');
        }
        else if ($notificacao->publicado == false){
            $notificacao->publicado = true;
            $notificacao->save();
            return redirect()->back()
            ->with('toast_success',"A notificação ID: {$notificacao->id} foi PUBLICADA com sucesso!")
            ->withFragment('tabelaNotificacoes');
        }
        else{
            return redirect()->back()
            ->with("toast_error","Não foi possível identificar o status dessa notificação, tente novamente.");
        }
    }

    public function lista()
    {
        $notificacoes = verificarNotificacoes();

        if($notificacoes->isNotEmpty()){
            return view('notificacoes.lista')
            ->with('notificacoes_ativas', $notificacoes);
        }
        else if ($notificacoes->isEmpty() && auth()->check()){
            return redirect()->action(
                [NotificacoesController::class, 'criar']
            )->with('toast_error', 'Não existem notificações publicadas, você foi redirecionado para o gerenciador de notificações.');
        }
        else{
            return redirect()->back()
            ->with('toast_error','Não existe mensagens para visualizar, esse ícone mudará ao receber mensagens novas.');
        }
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
        $notificacao->visualizacoes++;
        $notificacao->save();

        return view('notificacoes.ver')
            ->with('notificacao', $notificacao)
            ->with('notificacoes_ativas', $notificacoes_ativas);
    }
}
