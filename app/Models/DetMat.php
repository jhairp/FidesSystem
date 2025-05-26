<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetMat extends Model
{
    public function esposo()
    {
        return $this->belongsTo(Persona::class, 'id_per_2');
    }

    public function esposa()
    {
        return $this->belongsTo(Persona::class, 'id_per_3');
    }
    public function sacramento()
    {
        return $this->belongsTo(Sacramento::class, 'id_sac_1');
    }

    protected $fillable = [
        'id_sac_1',
        'id_per_2',
        'id_per_3',
        'fec_mat_civ_dma',
        'lug_mat_civ_dma',
        'lib_mat_civ_dma',
        'par_mat_civ_dma',
        'reg_mat_civ_dma',
        'nom_test_1_dma',
        'nom_test_2_dma',
    ];
}
