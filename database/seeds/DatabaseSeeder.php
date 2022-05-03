<?php

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // $this->call(UsersTableSeeder::class);
        $this->call(seederControloAcesso::class);
        $this->call(seederEspecialidade::class);
      //  $this->call(seederEntidadeFinanceira::class);
    }
}
