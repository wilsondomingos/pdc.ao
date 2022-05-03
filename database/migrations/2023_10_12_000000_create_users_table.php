<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('numero')->unique()->nullable();
            $table->string('morada');
            $table->string('localidade');
            $table->string('telefone');
            $table->string('Entidade_Financeira');
            $table->date('dada_nascimento');
            $table->string('codigo_postal')->unique()->nullable();
            $table->unsignedBigInteger('controlo_acesso_id');
            $table->foreign('controlo_acesso_id')->references('id')->on('controlo_acessos')->onDelete('cascade')->onUpdate('cascade');
            $table->integer('especialidade_id')->references('id')->on('especialidades')->nullable();
           
            $table->rememberToken();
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
        Schema::dropIfExists('users');
    }
}
