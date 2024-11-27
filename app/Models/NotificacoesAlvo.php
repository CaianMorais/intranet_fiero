<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NotificacoesAlvo extends Model
{
    protected $connection = 'mysql';
    protected $table = 'notificacoes_alvo';
    protected $fillable = ['notificacao_id', 'alvo'];

    public function notificacoes()
    {
        return $this->belongsTo(Notificacoes::class, 'id_notificacao', 'id');
    }
}
