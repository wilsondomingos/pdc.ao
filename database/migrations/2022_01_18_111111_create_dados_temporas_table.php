<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDadosTemporasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('dados_temporas', function (Blueprint $table) {
            $table->id();
            $table->string('Historico_clinico_URL')->nullable();
            $table->string('Resultado_exame_URL')->nullable();
            $table->string('Diagnosteco')->nullable();
            $table->string('terapeuta')->nullable();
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
        Schema::dropIfExists('dados_temporas');
    }
}
