<?php

use App\Models\Agents;
use App\Models\Notificacoes;
use Illuminate\Support\Facades\Log;

if (!function_exists('verificarNotificacoes')){
    function verificarNotificacoes($hostname = null){
        //$clientIp = $_SERVER['REMOTE_ADDR'] ?? '';

        //PEGA O IP DA MAQUINA
        $clientIp = request()->header('X-Forwarded-For') ?? request()->ip() ?? '';

        // PROCURA A MAQUINA NO GLPI PELO IP
        $maquinaGlpi = Agents::with('glpi_computers')
            ->whereRelation('glpi_computers', 'is_deleted', 0)
            ->where('remote_addr', $clientIp)
            ->first();

        // SE ACHAR, PEGA O HOSTNAME PELO GLPI
        if($maquinaGlpi && $maquinaGlpi->glpi_computers){
            $hostname = $maquinaGlpi->glpi_computers->name ?? '';
        }
        else{
            //SENAO ARMAZENA O IP COMO HOSTNAME (PRA NAO CRASHAR A CONSULTA)
            $hostname = $clientIp;
        }

        //$hostname = gethostbyaddr($clientIp) ?? '';

        //Log::info('Hostname: ' . $hostname . ' IP: ' . $clientIp);

        return Notificacoes::where('publicado', true)
        ->whereHas('notificacoes_alvo', function ($query) use ($hostname) {
            $query->where('alvo', 'like', substr($hostname, 0, 6) . '%'); // Adiciona o caractere coringa "%"
        })
        ->orderBy('id','desc')
        ->get();
    }
}