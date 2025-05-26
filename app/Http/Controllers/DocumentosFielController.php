<?php

namespace App\Http\Controllers;

use App\Models\Documento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentosFielController extends Controller
{
        public function index()
    {
        return view('fiel.index');
    }

    public function tipo($tipo)
    {
        $usuarioId = auth()->guard()->id();

        $documentos = Documento::whereHas('sacramento', function ($q) use ($tipo) {
                $q->where('tipo_sac', $tipo);
            })
            ->where('id_usu_5', $usuarioId)
            ->get();

        if ($documentos->isEmpty()) {
            return view('fiel.ingresar_codigo', compact('tipo'));
        }

        // Agrupar por sacramento y preparar nombres
        $agrupados = $documentos->groupBy('id_sacramento');
        $sacramentosAgrupados = [];

        foreach ($agrupados as $idSacramento => $docs) {
            $sacramento = $docs->first()->sacramento;

            $nombrePersona = 'No asignado';

            if ($sacramento->tipo_sac === 'matrimonio') {
                $esposo = $sacramento->persona1;
                $esposa = $sacramento->persona2;

                if ($esposo && $esposa) {
                    $nombrePersona = $esposo->nom_per . ' ' . $esposo->ap_pat_per . ' ' . $esposo->ap_mat_per . ' y ' .
                                    $esposa->nom_per . ' ' . $esposa->ap_pat_per . ' ' . $esposa->ap_mat_per;
                }
            } elseif ($sacramento->persona1) {
                $persona = $sacramento->persona1;
                $nombrePersona = $persona->nom_per . ' ' . $persona->ap_pat_per . ' ' . $persona->ap_mat_per;
            }

            $sacramentosAgrupados[] = [
                'nombre' => $nombrePersona,
                'documentos' => $docs
            ];
        }

        return view('fiel.subir_documentos', [
            'sacramentosAgrupados' => $sacramentosAgrupados,
            'tipo' => $tipo
        ]);
    }

    public function vincular(Request $request)
    {
        $request->validate([
            'codigo' => 'required|string',
            'tipo' => 'required|string'
        ]);

        $documentos = Documento::where('codigo', $request->codigo)
            ->whereHas('sacramento', function ($q) use ($request) {
                $q->where('tipo_sac', $request->tipo);
            })
            ->get();

        if ($documentos->isEmpty()) {
            return back()->with('error', 'Código inválido o sin documentos.');
        }

        $yaVinculado = $documentos->first()->id_usu_5 !== null;

        if ($yaVinculado && $documentos->first()->id_usu_5 !== auth()->guard()->id()) {
            return back()->with('error', 'Este código ya fue registrado por otro usuario.');
        }

        foreach ($documentos as $doc) {
            if (!$doc->id_usu_5) {
                $doc->update(['id_usu_5' => auth()->guard()->id()]);
            }
        }

        // Agrupar por sacramento y preparar nombres
        $agrupados = $documentos->groupBy('id_sacramento');
        $sacramentosAgrupados = [];

        foreach ($agrupados as $idSacramento => $docs) {
            $sacramento = $docs->first()->sacramento;

            $nombrePersona = 'No asignado';

            if ($sacramento->tipo_sac === 'matrimonio') {
                $esposo = $sacramento->persona1;
                $esposa = $sacramento->persona2;

                if ($esposo && $esposa) {
                    $nombrePersona = $esposo->nom_per . ' ' . $esposo->ap_pat_per . ' ' . $esposo->ap_mat_per . ' y ' .
                                    $esposa->nom_per . ' ' . $esposa->ap_pat_per . ' ' . $esposa->ap_mat_per;
                }
            } elseif ($sacramento->persona1) {
                $persona = $sacramento->persona1;
                $nombrePersona = $persona->nom_per . ' ' . $persona->ap_pat_per . ' ' . $persona->ap_mat_per;
            }

            $sacramentosAgrupados[] = [
                'nombre' => $nombrePersona,
                'documentos' => $docs
            ];
        }

        return view('fiel.subir_documentos', [
            'sacramentosAgrupados' => $sacramentosAgrupados,
            'tipo' => $request->tipo
        ]);
    }

    public function subir(Request $request, $id)
    {
        $documento = Documento::findOrFail($id);

        $data = $request->validate([
            'url_doc' => 'required|file|mimes:pdf|max:2048',
            'descripcion' => 'nullable|string|max:255',
        ]);

        $sacramento = $documento->sacramento;
        $tipo = $sacramento->tipo_sac;

        // Ruta igual que DocumentoController
        if ($tipo === 'bautizo') {
            $carpeta = "documentos/Bautizos/bautizo{$sacramento->id}/documentos";
        } elseif ($tipo === 'matrimonio') {
            $carpeta = "documentos/Matrimonios/matrimonio{$sacramento->id}/documentos";
        } else {
            $carpeta = "documentos/Otros/sacramento{$sacramento->id}/documentos";
        }

        $path = $request->file('url_doc')->store($carpeta, 'public');

        $documento->update([
            'url_doc' => $path,
            'descripcion' => $data['descripcion'] ?? null,
            'id_usu_6' => auth()->guard()->id(),
            'estado' => 'recibido',
        ]);

        return redirect()->route('fiel.documentos.tipo', $tipo)
            ->with('success', 'Documento subido correctamente.');
    }

    public function actualizarDocumento(Request $request, $id)
    {
        $documento = Documento::findOrFail($id);

        $data = $request->validate([
            'url_doc' => 'nullable|file|mimes:pdf|max:5120'
        ]);

        if ($request->hasFile('url_doc')) {
            $sacramento = $documento->sacramento;
            $tipo = $sacramento->tipo_sac;

            if ($tipo === 'bautizo') {
                $carpeta = "documentos/Bautizos/bautizo{$sacramento->id}/documentos";
            } elseif ($tipo === 'matrimonio') {
                $carpeta = "documentos/Matrimonios/matrimonio{$sacramento->id}/documentos";
            } else {
                $carpeta = "documentos/Otros/sacramento{$sacramento->id}/documentos";
            }

            $data['url_doc'] = $request->file('url_doc')->store($carpeta, 'public');
            $data['id_usu_6'] = auth()->guard()->id();
            $data['fecha_entrega'] = now();
            $data['estado'] = 'recibido';
        }

        $documento->update($data);

        return redirect()->route('fiel.documentos.tipo', $documento->sacramento->tipo_sac)
            ->with('success', 'Documento actualizado correctamente.');
    }

    public function eliminarArchivo($id)
    {
        $documento = Documento::findOrFail($id);

        // Asegurarse de que sea el usuario dueño del documento
        if ($documento->id_usu_5 !== auth()->guard()->id()) {
            abort(403);
        }

        if ($documento->url_doc && Storage::disk('public')->exists($documento->url_doc)) {
            Storage::disk('public')->delete($documento->url_doc);
        }

        $documento->update([
            'url_doc' => null,
            'estado' => 'pendiente',
            'fecha_entrega' => null,
            'id_usu_6' => null,
        ]);

        return back()->with('success', 'El archivo fue eliminado correctamente.');
    }
}
