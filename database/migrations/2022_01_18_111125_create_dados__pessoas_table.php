<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDadosPessoasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('dados__pessoas', function (Blueprint $table) {
            $table->id();
            $table->string('Historico_saude_familiar_URL')->nullable();
            $table->string('Boletim_vacina_URL')->nullable();
            $table->string('Historico_Consulta_Exame_URL')->nullable();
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
        Schema::dropIfExists('dados__pessoas');
    }
}
