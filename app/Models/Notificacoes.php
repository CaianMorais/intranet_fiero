<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notificacoes extends Model
{
    protected $connection = 'mysql';
    protected $table = 'notificacoes';
    protected $fillable = ['mensagem', 'publicado', 'assunto', 'autor', 'visualizacoes'];

    public function notificacoes_alvo()
    {
        return $this->hasMany(NotificacoesAlvo::class, 'notificacao_id', 'id');
    }
}
