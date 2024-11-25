<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Agents extends Model
{
    protected $connection = 'glpi';
    protected $table = 'glpi_agents';

    public function glpi_computers()
    {
        return $this->belongsTo(Computers::class, 'items_id', 'id');
    }
}
