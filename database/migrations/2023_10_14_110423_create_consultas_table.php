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
            $table->string('consulta');
            $table->string('Resultados')->nullable();
            $table->unsignedBigInteger('registro_clinico__utente_id');
            $table->foreign('registro_clinico__utente_id')->references('id')->on('registro_clinico__utentes')->onDelete('cascade')->onUpdate('cascade');

            $table->unsignedBigInteger('permissao_medica_id');
            $table->foreign('permissao_medica_id')->references('id')->on('permissao_medicas')->onDelete('cascade')->onUpdate('cascade');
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
