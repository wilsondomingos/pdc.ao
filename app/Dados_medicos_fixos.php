<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Dados_medicos_fixos extends Model
{
    protected $fillable = [
        'Tipo','genero','G_sangueneo','alergico'
    ];
}
