<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNotificacoesAlvoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('mysql')->create('notificacoes_alvo', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('notificacao_id');
            $table->string('alvo');
            $table->foreign('notificacao_id')->references('id')->on('notificacoes')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('notificacoes_alvo');
    }
}
