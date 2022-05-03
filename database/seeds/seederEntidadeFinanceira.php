<?php

use Illuminate\Database\Seeder;

class seederEntidadeFinanceira extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('entidade__financeiras')->insert(["designacao"=>"BFA"]);
        DB::table('entidade__financeiras')->insert(["designacao"=>"BPC"]);
        DB::table('entidade__financeiras')->insert(["designacao"=>"BIC"]);
        DB::table('entidade__financeiras')->insert(["designacao"=>"BAI"]);
    }
}
