<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Usuario;

class Miembro extends Model
{
    protected $fillable = ['nom_mie', 'ape_pat_mie', 'ape_mat_mie', 'cel_mie', 'carnet_mie', 'foto_mie'];

    public function getNombreCompletoAttribute()
    {
        return "{$this->nom_mie} {$this->ape_pat_mie} {$this->ape_mat_mie}";
    }
    public function parroquias()
    {
        return $this->belongsToMany(Parroquia::class, 'det_pars', 'id_mie_3', 'id_par_1');
    }
    public function usuarios()
    {
        return $this->hasMany(Usuario::class, 'id_mie_1');
    }
}

