<?php

namespace App\Http\Controllers;

use App\Models\Noticias;
use Illuminate\Http\Request;
use App\Models\Servico;
use App\Models\Unidades;
use App\Models\Computers;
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

        // $ip = file_get_contents('https://api.ipify.org');
        $ip = request()->ip();
        $hostname = gethostname();

        setlocale(LC_TIME, 'pt_BR', 'pt_BR.utf-8', 'pt_BR.utf-8', 'portuguese');
        date_default_timezone_set('America/Sao_Paulo');

        return view('intranet')
            ->with('servicos', $servicos)
            ->with('noticias', $noticias)
            ->with('contador', $contarnoticia);
    }

    public function Encontrar(Request $request){
        try {
            $unidades = Unidades::where('status', '=', 'A')
                ->orderBy('casa','asc')
                ->get();

            setlocale(LC_TIME, 'pt_BR', 'pt_BR.utf-8', 'pt_BR.utf-8', 'portuguese');
            date_default_timezone_set('America/Sao_Paulo');

            return view('intranet.encontrar')->with('unidade', $unidades);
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
