<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Capilla extends Model
{
    use HasFactory;

    protected $fillable = ['nombre', 'estado'];

    public function parroquias()
    {
        return $this->hasMany(Parroquia::class, 'id_capilla');
    }
}
