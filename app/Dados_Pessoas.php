<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Dados_Pessoas extends Model
{
    protected $fillable = [
        'Historico_saude_familiar_URL','Boletim_vacina_URL','Historico_Consulta_Exame_URL'
    ];

}
