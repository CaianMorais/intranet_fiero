<?php

namespace App\Http\Controllers;

use App\Models\Computers;
use App\Models\Agents;
use Illuminate\Http\Request;

class GlpiController extends Controller
{
    public function Localizador()
    {
        $computadores = Agents::join('glpi_computers', 'glpi_agents.items_id', '=', 'glpi_computers.id')
        ->where('glpi_agents.remote_addr', 'not like', '10.67%')
        ->select(
            'glpi_agents.items_id',
            'glpi_agents.remote_addr',
            'glpi_computers.name as computer_name')
            ->get();

        $notificacoes_ativas = verificarNotificacoes();

        return view("intranet.computadores")
            ->with('computadores', $computadores)
            ->with('notificacoes_ativas', $notificacoes_ativas);
    }

    public function getComputer($idComputer)
    {
        $computador = Agents::join('glpi_computers', 'glpi_agents.items_id', '=', 'glpi_computers.id')
            ->where('glpi_agents.items_id', '=', $idComputer)
            ->select(
                'glpi_agents.remote_addr',
                'glpi_agents.last_contact',
                'glpi_computers.name as computer_name',
                'glpi_computers.contact as computer_contact')
            ->get();

            return response()->json($computador);
    }
}
