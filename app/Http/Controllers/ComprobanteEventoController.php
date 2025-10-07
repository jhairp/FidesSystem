<?php

namespace App\Http\Controllers;

use App\Models\ComprobanteEvento;
use App\Models\Evento;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;

class ComprobanteEventoController extends Controller
{
    public function store(Request $request, $id_evento)
    {
        $evento = Evento::findOrFail($id_evento);

        $comprobante = ComprobanteEvento::create([
            'id_evento' => $evento->id,
            'codigo_comprobante' => 'CMP-' . strtoupper(Str::random(6)),
            'generado_por' => auth()->guard()->id(),
            'monto' => $request->input('monto', 100), // Puedes calcularlo dinámicamente
        ]);

        return redirect()->back()->with('success', 'Comprobante generado');
    }

    public function descargarPDF($id)
    {
        $comprobante = \App\Models\ComprobanteEvento::with('evento')->findOrFail($id);
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('comprobante_evento.pdf', compact('comprobante'));
        return $pdf->download('comprobante_' . $comprobante->codigo_comprobante . '.pdf');
    }

}

