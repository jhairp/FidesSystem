<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Nota extends Model
{
    use HasFactory;

    protected $table = 'notas';

    protected $fillable = [
        'desc_not',
        'tipo_not',
        'id_sac_5',
    ];

    /**
     * Relación con el sacramento.
     */
    public function sacramento()
    {
        return $this->belongsTo(Sacramento::class, 'id_sac_5');
    }
}
