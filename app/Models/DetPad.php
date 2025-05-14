<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetPad extends Model
{
    protected $fillable = [
        'id_pad_1',    // ID del padrino o madrina
        'id_sac_3',    // ID del sacramento
        'num_pad'      // 1 = nombrado, 2 = acompañante
    ];
    public function padrino()
    {
        return $this->belongsTo(Padrino::class, 'id_pad_1');
    }
}
