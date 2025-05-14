<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetUsu extends Model
{
    protected $fillable = [
        'id_mie_2',   // ID del sacerdote (usuario/miembro)
        'id_sac_2'    // ID del sacramento
        // Si agregas un campo tipo, aquí también va: 'tipo'
    ];
}
