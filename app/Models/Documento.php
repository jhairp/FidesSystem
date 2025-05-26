<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Documento extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_sacramento',
        'nom_doc',
        'tipo_documento',
        'url_doc',
        'descripcion',
        'estado',
        'fecha_entrega',
        'observaciones',
        'id_usu_4', // quien crea el documento
        'id_usu_5', // a quien se le asigna subirlo
        'id_usu_6', // quien realmente sube el archivo
        'codigo',
    ];

    public function sacramento()
    {
        return $this->belongsTo(Sacramento::class, 'id_sacramento');
    }

    public function creador()
    {
        return $this->belongsTo(Usuario::class, 'id_usu_4');
    }

    public function asignado()
    {
        return $this->belongsTo(Usuario::class, 'id_usu_5');
    }

    public function subidoPor()
    {
        return $this->belongsTo(Usuario::class, 'id_usu_6');
    }
}
