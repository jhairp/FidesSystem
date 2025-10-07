<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\Authenticatable as AuthenticatableContract;
use Illuminate\Auth\Authenticatable;

class Usuario extends Model implements AuthenticatableContract
{
    use Notifiable;

    protected $fillable = [
        'correo_usu', 'contra_usu', 'estado_usu', 'id_rol_1', 'id_mie_1'
    ];

    public function getAuthIdentifierName()
    {
        return 'id'; // no 'correo_usu'
    }

    public function getAuthPassword() {
        return $this->contra_usu;
    }

    public function rol() {
        return $this->belongsTo(Rol::class, 'id_rol_1');
    }

    public function miembro()
    {
        return $this->belongsTo(Miembro::class, 'id_mie_1');
    }
    use Authenticatable;
    public function getEmailForPasswordReset()
    {
        return $this->correo_usu;
    }
    public function capilla()
    {
        return $this->belongsTo(Capilla::class, 'id_capilla');
    }
    public function usuario()
{
    return $this->belongsTo(\App\Models\Usuario::class, 'generado_por');
}

}
