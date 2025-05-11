<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Parroquia extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom_par',
        'telefono_par',
        'pais_par',
        'municipio_par',
        'ciudad_par',
        'provincia_par',
        'calle_par',
        'estado_par',
        'coordenadas',
    ];
}
