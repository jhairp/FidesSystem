<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Evento extends Model
{

    use HasFactory;

    protected $table = 'eventos';

    protected $fillable = [
        'tipo_eve',
        'fecha_eve',
        'hora_eve',
        'estado',
        'detalle',
        'id_usu_3',
        'id_par_3',
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'id_usu_3');
    }

    public function parroquia()
    {
        return $this->belongsTo(Parroquia::class, 'id_par_3');
    }
    public function comprobante()
{
    return $this->hasOne(\App\Models\ComprobanteEvento::class, 'id_evento');
}
}
