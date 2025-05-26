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
    public function sacerdoteCelebrante()
    {
        return $this->hasOneThrough(
            \App\Models\Usuario::class,     // Usuario (el sacerdote)
            \App\Models\DetUsu::class,      // Tabla intermedia
            'id_sac_2',                     // FK en DetUsu que apunta a Sacramento
            'id',                           // PK en Usuario
            'id',                           // PK en Sacramento
            'id_mie_2'                      // FK en DetUsu que apunta a Usuario
        )->oldest(); // toma el primero como "celebrante"
    }

    public function sacerdoteCertificador()
    {
        return $this->hasOneThrough(
            \App\Models\Usuario::class,
            \App\Models\DetUsu::class,
            'id_sac_2',
            'id',
            'id',
            'id_mie_2'
        )->latest(); // toma el segundo como "certificador"
    }
    public function detMats()
    {
        return $this->hasMany(\App\Models\DetMat::class, 'id_sac_1');
    }
    public function documentos()
    {
        return $this->hasMany(\App\Models\Documento::class, 'id_sacramento');
    }
    public function persona1()
    {
        return $this->belongsTo(Persona::class, 'id_per_1');
    }

    public function persona2()
    {
        return $this->belongsTo(Persona::class, 'id_per_2');
    }

}
