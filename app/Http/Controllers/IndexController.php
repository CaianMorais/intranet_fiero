<?php

namespace App\Http\Controllers;

use App\Models\Noticias;
use Illuminate\Http\Request;
use App\Models\Servico;
use App\Models\Unidades;
use App\Models\Computers;
use App\Models\Notificacoes;
use Exception;

class IndexController extends Controller
{
    private $totalPage = 10;
    public function index(){
        $servicos = Servico::all();

        $noticias = Noticias::where('publicado', '=', 'S')
            ->orderBY('dtpublicacao','desc')
            ->paginate($this->totalPage);

        $contarnoticia = $noticias->count();

        $notificacoes_ativas = verificarNotificacoes();

        setlocale(LC_TIME, 'pt_BR', 'pt_BR.utf-8', 'pt_BR.utf-8', 'portuguese');
        date_default_timezone_set('America/Sao_Paulo');

        return view('intranet')
            ->with('servicos', $servicos)
            ->with('noticias', $noticias)
            ->with('contador', $contarnoticia)
            ->with('notificacoes_ativas', $notificacoes_ativas);
    }

    public function Encontrar(Request $request){
        try {
            $unidades = Unidades::where('status', '=', 'A')
                ->orderBy('casa','asc')
                ->get();

            setlocale(LC_TIME, 'pt_BR', 'pt_BR.utf-8', 'pt_BR.utf-8', 'portuguese');
            date_default_timezone_set('America/Sao_Paulo');

            $notificacoes_ativas = verificarNotificacoes();

            return view('intranet.encontrar')
            ->with('unidade', $unidades)
            ->with('notificacoes_ativas', $notificacoes_ativas);
        }
        catch(Exception $e){
            abort(404, $e->getMessage());
        }
    }
    public function getUnidades($idUnidade) {
       
        $unidades = Unidades::where('id', '=', $idUnidade)->get();
        
        return response()->json($unidades);
    }
}
