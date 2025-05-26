<?php

namespace App\Http\Controllers;

use App\Models\Documento;
use Illuminate\Support\Facades\Storage;
use App\Models\Sacramento;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DocumentoController extends Controller
{
    public function index()
    {
        $documentos = Documento::with('sacramento')->get();
        return view('documentos.index', compact('documentos'));
    }

    public function edit($id)
    {
        $documento = Documento::with('sacramento')->findOrFail($id);
        $tipo = $documento->sacramento->tipo_sac;

        $mapaRutas = [
            'bautizo' => 'bautizo_pendiente',
            'primera_comunion' => 'comunion_pendiente',
            'confirmacion' => 'confirmacion_pendiente',
            'matrimonio' => 'matrimonio_pendiente',
        ];

        $tipoRuta = $mapaRutas[$tipo] ?? 'documentos';

        return view('documentos.edit', compact('documento', 'tipo', 'tipoRuta'));
    }

    public function update(Request $request, $id)
{
    $request->validate([
        'url_doc' => 'nullable|mimes:pdf|max:10240', // max 10MB
        'observaciones' => 'nullable|string',
    ]);

    $documento = Documento::findOrFail($id);

    if ($request->hasFile('url_doc')) {
        $archivo = $request->file('url_doc');

        $sacramento = \App\Models\Sacramento::findOrFail($documento->id_sacramento);
        $tipo = $sacramento->tipo_sac;

        if ($tipo === 'bautizo') {
            $carpeta = "documentos/Bautizos/bautizo{$sacramento->id}/documentos";
        } elseif ($tipo === 'matrimonio') {
            $carpeta = "documentos/Matrimonios/matrimonio{$sacramento->id}/documentos";
        } else {
            $carpeta = "documentos/Otros/sacramento{$sacramento->id}/documentos";
        }

        $ruta = $archivo->store($carpeta, 'public');

        $documento->url_doc = $ruta;
        $documento->estado = 'recibido';
        $documento->id_usu_6 = auth()->guard()->id(); // 👈 quien lo sube
        $documento->fecha_entrega = now();            // 👈 fecha de subida
    }

    // ✅ Actualizar observaciones aunque no se suba archivo
    $documento->observaciones = $request->observaciones;

    $documento->save();

    return redirect()
        ->route('documentos.porSacramento', $documento->id_sacramento)
        ->with('success', 'Documento actualizado correctamente.');
}

    public function porSacramento($id)
    {
        $documentos = Documento::where('id_sacramento', $id)->get();
        $sacramento = \App\Models\Sacramento::findOrFail($id);
        $tipo = 'Bautizo Pendiente'; // o cualquier otro tipo dinámico

        $mapaRutas = [
            'Bautizo Pendiente' => 'bautizo_pendiente',
            'Primera Comunión Pendiente' => 'comunion_pendiente',
            'Confirmación Pendiente' => 'confirmacion_pendiente',
            'Matrimonio Pendiente' => 'matrimonio_pendiente',
        ];

        $tipoRuta = $mapaRutas[$tipo] ?? Str::slug($tipo, '_'); // fallback por si no está mapeado

        return view('documentos.index', compact('documentos', 'tipo', 'tipoRuta'));

    }


    public function cambiarEstado($id)
    {
        $documento = Documento::findOrFail($id);

        // Nuevo orden de estados
        $estados = ['pendiente', 'recibido', 'aprobado', 'rechazado'];

        $estadoActual = $documento->estado;
        $posicion = array_search($estadoActual, $estados);

        $nuevoEstado = $estados[($posicion + 1) % count($estados)];

        $documento->estado = $nuevoEstado;
        $documento->save();

        return response()->json(['nuevo_estado' => $nuevoEstado]);
    }
    public function eliminarArchivo($id)
    {
        $documento = Documento::findOrFail($id);

        if ($documento->url_doc && Storage::disk('public')->exists($documento->url_doc)) {
            // Elimina físicamente el archivo
            Storage::disk('public')->delete($documento->url_doc);

            // Limpia campos
            $documento->url_doc = null;
            $documento->estado = 'pendiente';
            $documento->id_usu_6 = null;
            $documento->fecha_entrega = null;
            $documento->save();
        }
        return back()->with('success', 'Archivo eliminado correctamente.');
    }

}
