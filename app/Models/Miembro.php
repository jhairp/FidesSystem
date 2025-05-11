<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Miembro extends Model
{
    protected $fillable = ['nom_mie', 'ape_pat_mie', 'ape_mat_mie', 'cel_mie', 'carnet_mie', 'foto_mie'];
}
