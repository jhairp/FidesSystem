<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ComprobanteEvento extends Model
{
    use HasFactory;

    protected $table = 'comprobantes_evento';

    protected $fillable = [
        'id_evento',
        'codigo_comprobante',
        'fecha_generado',
        'generado_por',
        'estado_pago',
        'monto',
    ];

    public function evento()
    {
        return $this->belongsTo(Evento::class, 'id_evento');
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'generado_por');
    }
}
