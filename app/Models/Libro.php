<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Libro extends Model
{
    protected $fillable = [
        'num_lib_lib',   // Número del libro
        'num_pag_lib',   // Página
        'num_par_lib',   // Número de partida
        'id_sac_4'       // FK al sacramento
    ];
}
