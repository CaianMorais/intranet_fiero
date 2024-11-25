<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Computers extends Model
{
    protected $connection = 'glpi';
    protected $table = 'glpi_computers';

    public function glpi_agents()
    {
        return $this->hasMany(Agents::class, 'items_id', 'id');
    }
}
