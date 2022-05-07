<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateConsultasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('consultas', function (Blueprint $table) {
            $table->id();
            $table->string('Resultados')->nullable();
            $table->string('Parecer_medico')->nullable();
            $table->date('data_marcacao')->nullable();
            $table->unsignedBigInteger('registro_clinico__utente_id');
            $table->foreign('registro_clinico__utente_id')->references('id')->on('registro_clinico__utentes')->onDelete('cascade')->onUpdate('cascade');

            $table->unsignedBigInteger('especialidade_id');
            $table->foreign('especialidade_id')->references('id')->on('especialidades')->onDelete('cascade')->onUpdate('cascade');

            $table->integer('permissao_medica_id')->references('id')->on('permissao_medicas')->nullable();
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
        Schema::dropIfExists('consultas');
    }
}
