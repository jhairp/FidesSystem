<?php

namespace App\View\Components;

use Closure;
use Illuminate\View\Component;

class CardHeader extends Component
{
    public $titulo;
    public $ruta;
    public $textoBoton;

    public function __construct($titulo, $ruta = null, $textoBoton = null)
    {
        $this->titulo = $titulo;
        $this->ruta = $ruta;
        $this->textoBoton = $textoBoton;
    }

    public function render()
    {
        return view('components.card-header');
    }
}
