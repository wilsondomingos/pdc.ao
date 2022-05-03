<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Dados_temporas extends Model
{
    protected $fillable = [
        'Historico_clinico_URL','Resultado_exame_URL','Diagnosteco','terapeuta'
    ];
}
