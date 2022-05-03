<?php

use Illuminate\Database\Seeder;

class seederEspecialidade extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('especialidades')->insert(["Tipo"=>"Pediatra"]);
        DB::table('especialidades')->insert(["Tipo"=>"Cirurgião"]);
        DB::table('especialidades')->insert(["Tipo"=>"Dentista"]);
        DB::table('especialidades')->insert(["Tipo"=>"Oftamologista"]);
    }
}
