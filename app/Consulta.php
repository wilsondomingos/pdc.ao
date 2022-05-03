<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Consulta extends Model
{
    protected $fillable = [
        'consulta','Resultados','registro_clinico__utente_id','permissao_medica_id'
    ];
}
