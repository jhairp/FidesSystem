<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sacramento extends Model
{
    protected $fillable = [
        'tipo_sac', 'fecha_reg_sac', 'fecha_sac', 'id_per_1', 'id_par_2'
    ];

    public function persona()
    {
        return $this->belongsTo(Persona::class, 'id_per_1');
    }

    public function parroquia()
    {
        return $this->belongsTo(Parroquia::class, 'id_par_2');
    }

    public function padrinos()
    {
        return $this->hasMany(DetPad::class, 'id_sac_3');
    }

    public function libro()
    {
        return $this->hasOne(Libro::class, 'id_sac_4');
    }

    public function detUsus()
    {
        return $this->hasMany(DetUsu::class, 'id_sac_2');
    }
}
