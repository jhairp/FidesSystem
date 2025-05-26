<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Persona extends Model
{
    protected $fillable = [
        'nom_per',
        'ap_pat_per',
        'ap_mat_per',
        'fecha_nac_per',
        'lugar_nac_per',
        'genero_per',
        'carnet_per',
        'estado_civ_per',
        'domicilio_per',
        'regis_civ_per',
        'part_civ_per',
        'lib_civ_per',
        'nom_pa_per',
        'ap_pat_pad_per',
        'ap_mat_pad_per',
        'nom_mad_per',
        'ap_pat_mad_per',
        'ap_mat_mad_per',
        'estado_per',
    ];
    public function getNombreCompletoAttribute()
    {
        return "{$this->nom_per} {$this->ap_pat_per} {$this->ap_mat_per}";
    }
}
