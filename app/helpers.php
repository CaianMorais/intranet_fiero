<?php

use App\Models\Notificacoes;
use Illuminate\Support\Facades\Log;

if (!function_exists('verificarNotificacoes')){
    function verificarNotificacoes($hostname = null){
        //$clientIp = $_SERVER['REMOTE_ADDR'] ?? '';
        $clientIp = request()->header('X-Forwarded-For') ?? request()->ip() ?? '';

        $hostname = gethostbyaddr($clientIp) ?? '';

        //Log::info('Hostname: ' . $hostname . ' IP: ' . $clientIp);

        return Notificacoes::where('publicado', true)
        ->whereHas('notificacoes_alvo', function ($query) use ($hostname) {
            $query->where('alvo', 'like', substr($hostname, 0, 6) . '%'); // Adiciona o caractere coringa "%"
        })
        ->orderBy('id','desc')
        ->get();
    }
}