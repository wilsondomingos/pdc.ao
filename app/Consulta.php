<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Consulta extends Model
{
    protected $fillable = [
        'especialidade_id','Resultados','registro_clinico__utente_id','permissao_medica_id','data_marcacao','Parecer_medico'
    ];
}
