<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Registro_clinico_Utente extends Model
{
    protected $fillable = [
        'genero','G_sangueneo','alergico','user_id','boletin_vacina','Permissao_medica'
    ];
}
