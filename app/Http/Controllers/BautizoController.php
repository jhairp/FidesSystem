<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;

use App\Models\Sacramento;
use App\Models\Persona;
use App\Models\Parroquia;
use App\Models\Padrino;
use App\Models\DetPad;
use App\Models\Usuario;
use App\Models\Libro;
use App\Models\DetUsu;
use App\Models\Miembro;
use Illuminate\Http\Request;

class BautizoController extends Controller
{
    
    public function index()
    {
        $sacramentos = Sacramento::where('tipo_sac', 'bautizo')
        ->with(['persona', 'parroquia', 'libro']) // ← asegúrate de incluir 'libro'
        ->get();
        return view('bautizos.index', compact('sacramentos'));
    }

    public function create()
    {
        $personas = Persona::all();
        $parroquias = Parroquia::all();
        // Buscar solo usuarios con rol ID = 1
        $sacerdotes = Usuario::with('miembro')->where('id_rol_1', 1)->get();

        return view('bautizos.create', compact('personas', 'parroquias', 'sacerdotes'));
    }

    public function store(Request $request)
    {
        // Validar campos requeridos
        $request->validate([
            'id_per_1' => 'required|exists:personas,id',
            'id_par_2' => 'required|exists:parroquias,id',
            'fecha_sac' => 'required|date',
            'padrinoNombrado.nom_com_pad' => 'nullable|string',
            'padrinoNombrado.genero_pad' => 'nullable|string',
            'padrinoAcompanante.nom_com_pad' => 'nullable|string',
            'padrinoAcompanante.genero_pad' => 'nullable|string',
            'sacerdote_celebra' => 'required|exists:usuarios,id',
            'sacerdote_certifica' => 'required|exists:usuarios,id',
            'num_lib_lib' => 'required|integer',
            'num_pag_lib' => 'required|integer',
            'num_par_lib' => 'required|integer',
        ]);

        // Crear sacramento
        $sacramento = Sacramento::create([
            'tipo_sac' => 'bautizo',
            'fecha_sac' => $request->fecha_sac,
            //'fecha_reg_sac' => now(),
            'id_per_1' => $request->id_per_1,
            'id_par_2' => $request->id_par_2,
        ]);

        // Registrar padrino nombrado si se ingresó
        if (!empty($request->padrinoNombrado['nom_com_pad']) && !empty($request->padrinoNombrado['genero_pad'])) {
            $padrinoNombrado = Padrino::create([
                'nom_com_pad' => $request->padrinoNombrado['nom_com_pad'],
                'genero_pad' => $request->padrinoNombrado['genero_pad'],
                'carnet_pad' => $request->padrinoNombrado['carnet_pad'] ?? null,
                'num_pad' => 1,
            ]);

            DetPad::create([
                'id_pad_1' => $padrinoNombrado->id,
                'id_sac_3' => $sacramento->id,
            ]);
        }

        // Registrar padrino acompañante si se ingresó
        if (!empty($request->padrinoAcompanante['nom_com_pad']) && !empty($request->padrinoAcompanante['genero_pad'])) {
            $padrinoAcompanante = Padrino::create([
                'nom_com_pad' => $request->padrinoAcompanante['nom_com_pad'],
                'genero_pad' => $request->padrinoAcompanante['genero_pad'],
                'carnet_pad' => $request->padrinoAcompanante['carnet_pad'] ?? null,
                'num_pad' => 2,
            ]);

            DetPad::create([
                'id_pad_1' => $padrinoAcompanante->id,
                'id_sac_3' => $sacramento->id,
            ]);
        }

        // Libro
        Libro::create([
            'num_lib_lib' => $request->num_lib_lib,
            'num_pag_lib' => $request->num_pag_lib,
            'num_par_lib' => $request->num_par_lib,
            'id_sac_4' => $sacramento->id,
        ]);

        // Registrar sacerdote celebrante (presbítero)
        DetUsu::create([
            'id_mie_2' => $request->sacerdote_celebra,
            'id_sac_2' => $sacramento->id,
        ]);

        DetUsu::create([
            'id_mie_2' => $request->sacerdote_certifica,
            'id_sac_2' => $sacramento->id,
        ]);
        return redirect()->route('bautizos.index')->with('success', 'Bautizo registrado correctamente.');
    }
    public function edit($id)
    {
        $sacramento = Sacramento::with(['persona', 'parroquia', 'libro'])->findOrFail($id);
        $personas = Persona::all();
        $parroquias = Parroquia::all();
        $sacerdotes = Usuario::with('miembro')->where('id_rol_1', 1)->get();

        // Padrinos
        $padrinos = $sacramento->padrinos()->with('padrino')->get();
        $padrinoNombrado = $padrinos->where('padrino.num_pad', 1)->first()?->padrino;
        $padrinoAcompanante = $padrinos->where('padrino.num_pad', 2)->first()?->padrino;

        // Sacerdotes vinculados al sacramento
        $detUsus = DetUsu::where('id_sac_2', $sacramento->id)->pluck('id_mie_2');
        $sacerdoteCelebranteId = $detUsus[0] ?? null;
        $sacerdoteCertificadorId = $detUsus[1] ?? null;

        return view('bautizos.edit', compact(
            'sacramento', 'personas', 'parroquias', 'sacerdotes',
            'padrinoNombrado', 'padrinoAcompanante',
            'sacerdoteCelebranteId', 'sacerdoteCertificadorId'
        ));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'id_per_1' => 'required|exists:personas,id',
            'id_par_2' => 'required|exists:parroquias,id',
            'fecha_sac' => 'required|date',
            'num_lib_lib' => 'required|integer',
            'num_pag_lib' => 'required|integer',
            'num_par_lib' => 'required|integer',
        ]);

        $sacramento = Sacramento::findOrFail($id);
        $sacramento->update([
            'id_per_1' => $request->id_per_1,
            'id_par_2' => $request->id_par_2,
            'fecha_sac' => $request->fecha_sac,
        ]);

        // Actualizar o crear libro
        if ($sacramento->libro) {
            $sacramento->libro->update([
                'num_lib_lib' => $request->num_lib_lib,
                'num_pag_lib' => $request->num_pag_lib,
                'num_par_lib' => $request->num_par_lib,
            ]);
        } else {
            Libro::create([
                'id_sac_4' => $sacramento->id,
                'num_lib_lib' => $request->num_lib_lib,
                'num_pag_lib' => $request->num_pag_lib,
                'num_par_lib' => $request->num_par_lib,
            ]);
        }
        // Buscar registros existentes
$detUsus = DetUsu::where('id_sac_2', $sacramento->id)->get();

// Si hay uno o más, actualiza; si no, crea
if ($detUsus->count() >= 1) {
    $detUsus[0]->update(['id_mie_2' => $request->sacerdote_celebra]);
} else {
    DetUsu::create([
        'id_mie_2' => $request->sacerdote_celebra,
        'id_sac_2' => $sacramento->id,
    ]);
}

if ($detUsus->count() >= 2) {
    $detUsus[1]->update(['id_mie_2' => $request->sacerdote_certifica]);
} else {
    DetUsu::create([
        'id_mie_2' => $request->sacerdote_certifica,
        'id_sac_2' => $sacramento->id,
    ]);
}


        // Actualizar o crear padrinos
        foreach ([1 => 'padrinoNombrado', 2 => 'padrinoAcompanante'] as $num => $campo) {
            if (!empty($request->$campo['nom_com_pad']) && !empty($request->$campo['genero_pad'])) {
                $detPad = $sacramento->padrinos()->whereHas('padrino', function ($q) use ($num) {
                    $q->where('num_pad', $num);
                })->first();

                if ($detPad) {
                    // Actualiza padrino existente
                    $detPad->padrino->update([
                        'nom_com_pad' => $request->$campo['nom_com_pad'],
                        'genero_pad' => $request->$campo['genero_pad'],
                        'carnet_pad' => $request->$campo['carnet_pad'] ?? null,
                    ]);
                } else {
                    // Crea nuevo padrino
                    $nuevoPadrino = Padrino::create([
                        'nom_com_pad' => $request->$campo['nom_com_pad'],
                        'genero_pad' => $request->$campo['genero_pad'],
                        'carnet_pad' => $request->$campo['carnet_pad'] ?? null,
                        'num_pad' => $num,
                    ]);

                    DetPad::create([
                        'id_pad_1' => $nuevoPadrino->id,
                        'id_sac_3' => $sacramento->id,
                    ]);
                }
            }
        }

        return redirect()->route('bautizos.index')->with('success', 'Bautizo actualizado correctamente.');
    }

    public function generarCertificado($id)
    {
        $sacramento = Sacramento::with([
            'persona',
            'parroquia',
            'libro',
            'padrinos.padrino',
            'sacerdoteCelebrante.miembro',
            'sacerdoteCertificador.miembro'
        ])->findOrFail($id);

        $pdf = Pdf::loadView('bautizos.certificado_pdf', compact('sacramento'))
                ->setPaper('letter', 'portrait'); // <-- tamaño carta, orientación vertical

        return $pdf->stream('certificado_bautizo.pdf');
    }

}
