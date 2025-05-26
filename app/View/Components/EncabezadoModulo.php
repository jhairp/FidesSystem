<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class EncabezadoModulo extends Component
{
    public $titulo;
    public $breadcrumb;

    public function __construct($titulo, $breadcrumb = [])
    {
        $this->titulo = $titulo;
        $this->breadcrumb = $breadcrumb;
    }
    

    public function render()
    {
        return view('components.encabezado-modulo');
    }
}
