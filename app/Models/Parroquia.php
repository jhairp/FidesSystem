<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Capilla; 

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
        'coordenadas', 'id_capilla'
    ];
    public function capilla()
    {
        return $this->belongsTo(Capilla::class, 'id_capilla');
    }
    public function miembros()
    {
        return $this->belongsToMany(\App\Models\Miembro::class, 'det_pars', 'id_par_1', 'id_mie_3');
    }
}
