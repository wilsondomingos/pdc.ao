<?php

use Illuminate\Database\Seeder;

class seederControloAcesso extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('controlo_acessos')->insert(["Tipo"=>"Utente"]);
        DB::table('controlo_acessos')->insert(["Tipo"=>"Pessoal Clinico"]);
        DB::table('controlo_acessos')->insert(["Tipo"=>"Pessoal Administrativo"]);
    }
}
