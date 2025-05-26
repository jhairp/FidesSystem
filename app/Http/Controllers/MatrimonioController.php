<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sacramento;
use App\Models\Persona;
use App\Models\DetMat;
use App\Models\Usuario;
use App\Models\Parroquia;
use App\Models\DetPad;
use App\Models\DetUsu;
use App\Models\Padrino;
use App\Models\Libro;
use App\Models\Documento;
use Barryvdh\DomPDF\Facade\Pdf;

class MatrimonioController extends Controller
{
    public function index()
    {
        $matrimonios = Sacramento::where('tipo_sac', 'matrimonio')
            ->with(['detMats.esposo', 'detMats.esposa', 'libro'])
            ->get();

        return view('matrimonios.index', compact('matrimonios'));
    }
    public function create()
    {
        $personas = Persona::all();
        $parroquias = Parroquia::all();
        $sacerdotes = Usuario::with('miembro')->where('id_rol_1', 1)->get();
        

        return view('matrimonios.create', compact('personas', 'parroquias', 'sacerdotes'));
    }
    
    public function store(Request $request)
    {
        try {
            $request->validate([
                'id_per_1' => 'required|exists:personas,id',
                'id_per_2' => 'required|exists:personas,id',
                'id_par_2' => 'required|exists:parroquias,id',
                'fec_mat_civ_dma' => 'required|date',
                'lug_mat_civ_dma' => 'required|string|max:255',
                'lib_mat_civ_dma' => 'required|string|max:50',
                'par_mat_civ_dma' => 'required|string|max:50',
                'reg_mat_civ_dma' => 'required|string|max:50',
                'num_lib_lib' => 'required|integer',
                'num_pag_lib' => 'required|integer',
                'num_par_lib' => 'required|integer',
                'sacerdote_celebra' => 'required|exists:usuarios,id',
                'sacerdote_certifica' => 'required|exists:usuarios,id',
            ]);

            // Crear el sacramento
            $sacramento = Sacramento::create([
                'tipo_sac' => 'matrimonio',
                'fecha_sac' => $request->fec_mat_civ_dma,
                'id_par_2' => $request->id_par_2,
            ]);

            // Crear libro
            Libro::create([
                'id_sac_4' => $sacramento->id,
                'num_lib_lib' => $request->num_lib_lib,
                'num_pag_lib' => $request->num_pag_lib,
                'num_par_lib' => $request->num_par_lib,
            ]);


            // Crear detalle del matrimonio
            DetMat::create([
                'id_sac_1' => $sacramento->id,
                'id_per_2' => $request->id_per_1,
                'id_per_3' => $request->id_per_2,
                'fec_mat_civ_dma' => $request->fec_mat_civ_dma,
                'lug_mat_civ_dma' => $request->lug_mat_civ_dma,
                'lib_mat_civ_dma' => $request->lib_mat_civ_dma,
                'par_mat_civ_dma' => $request->par_mat_civ_dma,
                'reg_mat_civ_dma' => $request->reg_mat_civ_dma,
                'nom_test_1_dma' => $request->nom_test_1_dma,
                'nom_test_2_dma' => $request->nom_test_2_dma,
            ]);

            // Sacerdotes
            DetUsu::create([
                'id_mie_2' => $request->sacerdote_celebra,
                'id_sac_2' => $sacramento->id,
            ]);

            DetUsu::create([
                'id_mie_2' => $request->sacerdote_certifica,
                'id_sac_2' => $sacramento->id,
            ]);

            // Padrino nombrado
            if (!empty($request->padrinoNombrado['nom_com_pad']) && !empty($request->padrinoNombrado['genero_pad'])) {
                $padrino1 = Padrino::create([
                    'nom_com_pad' => $request->padrinoNombrado['nom_com_pad'],
                    'genero_pad' => $request->padrinoNombrado['genero_pad'],
                    'carnet_pad' => $request->padrinoNombrado['carnet_pad'] ?? null,
                    'num_pad' => 1,
                ]);
                DetPad::create([
                    'id_pad_1' => $padrino1->id,
                    'id_sac_3' => $sacramento->id,
                ]);
            }

            // Padrino acompañante
            if (!empty($request->padrinoAcompanante['nom_com_pad']) && !empty($request->padrinoAcompanante['genero_pad'])) {
                $padrino2 = Padrino::create([
                    'nom_com_pad' => $request->padrinoAcompanante['nom_com_pad'],
                    'genero_pad' => $request->padrinoAcompanante['genero_pad'],
                    'carnet_pad' => $request->padrinoAcompanante['carnet_pad'] ?? null,
                    'num_pad' => 2,
                ]);
                DetPad::create([
                    'id_pad_1' => $padrino2->id,
                    'id_sac_3' => $sacramento->id,
                ]);
            }

            if ($sacramento->tipo_sac === 'matrimonio') {
                $documentosMatrimonio = [
                    ['nom_doc' => 'Fotocopia de Cédula de Identidad del esposo', 'tipo_documento' => 'ci_esposo'],
                    ['nom_doc' => 'Fotocopia de Cédula de Identidad de la esposa', 'tipo_documento' => 'ci_esposa'],
                    ['nom_doc' => 'Certificado de nacimiento del esposo', 'tipo_documento' => 'nacimiento_esposo'],
                    ['nom_doc' => 'Certificado de nacimiento de la esposa', 'tipo_documento' => 'nacimiento_esposa'],
                    ['nom_doc' => 'Certificado de bautizo del esposo', 'tipo_documento' => 'bautizo_esposo'],
                    ['nom_doc' => 'Certificado de bautizo de la esposa', 'tipo_documento' => 'bautizo_esposa'],
                    ['nom_doc' => 'Fotocopia de C.I. de los padrinos', 'tipo_documento' => 'ci_padrinos'],
                    ['nom_doc' => 'Formulario de solicitud de matrimonio', 'tipo_documento' => 'formulario_matrimonio'],
                ];

                foreach ($documentosMatrimonio as $doc) {
                    Documento::create([
                        'id_sacramento'   => $sacramento->id,
                        'nom_doc'         => $doc['nom_doc'],
                        'tipo_documento'  => $doc['tipo_documento'],
                        'estado'          => 'pendiente',
                    ]);
                }
            }



            return redirect()->route('matrimonios.index')->with('success', 'Matrimonio registrado correctamente.');

        } catch (\Throwable $e) {
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
    public function edit($id)
    {
        $sacramento = Sacramento::with('libro', 'detMats')->findOrFail($id);
        $detMat = $sacramento->detMats->first();

        $esposo = Persona::find($detMat?->id_per_2);
        $esposa = Persona::find($detMat?->id_per_3);

        $parroquias = Parroquia::all();
        $personas = Persona::all();
        $sacerdotes = Usuario::with('miembro')->where('id_rol_1', 1)->get();

        // Sacerdotes relacionados
        $sacerdoteCelebranteId = $sacramento->detUsus->first()?->id_mie_2;
        $sacerdoteCertificadorId = $sacramento->detUsus->last()?->id_mie_2;

        // Padrinos relacionados
        $padrinoNombrado = $sacramento->padrinos->where('padrino.num_pad', 1)->first()?->padrino;
        $padrinoAcompanante = $sacramento->padrinos->where('padrino.num_pad', 2)->first()?->padrino;

        return view('matrimonios.edit', compact(
            'sacramento',
            'detMat',
            'esposo',
            'esposa',
            'parroquias',
            'personas',
            'sacerdotes',
            'sacerdoteCelebranteId',
            'sacerdoteCertificadorId',
            'padrinoNombrado',
            'padrinoAcompanante'
        ));
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'id_per_1' => 'required|exists:personas,id',
            'id_per_2' => 'required|exists:personas,id',
            'id_par_2' => 'required|exists:parroquias,id',
            'fec_mat_civ_dma' => 'required|date',
            'lug_mat_civ_dma' => 'required|string|max:255',
            'lib_mat_civ_dma' => 'required|string|max:50',
            'par_mat_civ_dma' => 'required|string|max:50',
            'reg_mat_civ_dma' => 'required|string|max:50',
            'num_lib_lib' => 'required|integer',
            'num_pag_lib' => 'required|integer',
            'num_par_lib' => 'required|integer',
            'sacerdote_celebra' => 'required|exists:usuarios,id',
            'sacerdote_certifica' => 'required|exists:usuarios,id',
        ]);

        $sacramento = Sacramento::findOrFail($id);
        $sacramento->update([
            'fecha_sac' => $request->fec_mat_civ_dma,
            'id_par_2' => $request->id_par_2,
        ]);

        // Actualizar libro
        Libro::updateOrCreate(
            ['id_sac_4' => $sacramento->id],
            [
                'num_lib_lib' => $request->num_lib_lib,
                'num_pag_lib' => $request->num_pag_lib,
                'num_par_lib' => $request->num_par_lib,
            ]
        );

        // Actualizar detalle del matrimonio
        $detMat = $sacramento->detMats->first();
        if ($detMat) {
            $detMat->update([
                'id_per_2' => $request->id_per_1,
                'id_per_3' => $request->id_per_2,
                'fec_mat_civ_dma' => $request->fec_mat_civ_dma,
                'lug_mat_civ_dma' => $request->lug_mat_civ_dma,
                'lib_mat_civ_dma' => $request->lib_mat_civ_dma,
                'par_mat_civ_dma' => $request->par_mat_civ_dma,
                'reg_mat_civ_dma' => $request->reg_mat_civ_dma,
                'nom_test_1_dma' => $request->nom_test_1_dma,
                'nom_test_2_dma' => $request->nom_test_2_dma,
            ]);
        }

        // Actualizar sacerdotes
        DetUsu::where('id_sac_2', $sacramento->id)->delete();

        DetUsu::create([
            'id_mie_2' => $request->sacerdote_celebra,
            'id_sac_2' => $sacramento->id,
        ]);

        DetUsu::create([
            'id_mie_2' => $request->sacerdote_certifica,
            'id_sac_2' => $sacramento->id,
        ]);

        // Actualizar padrinos
        $padrinos = $sacramento->padrinos;
        foreach ($padrinos as $rel) {
            $rel->padrino->delete();
            $rel->delete();
        }

        if (!empty($request->padrinoNombrado['nom_com_pad']) && !empty($request->padrinoNombrado['genero_pad'])) {
            $padrino1 = Padrino::create([
                'nom_com_pad' => $request->padrinoNombrado['nom_com_pad'],
                'genero_pad' => $request->padrinoNombrado['genero_pad'],
                'carnet_pad' => $request->padrinoNombrado['carnet_pad'] ?? null,
                'num_pad' => 1,
            ]);
            DetPad::create([
                'id_pad_1' => $padrino1->id,
                'id_sac_3' => $sacramento->id,
            ]);
        }

        if (!empty($request->padrinoAcompanante['nom_com_pad']) && !empty($request->padrinoAcompanante['genero_pad'])) {
            $padrino2 = Padrino::create([
                'nom_com_pad' => $request->padrinoAcompanante['nom_com_pad'],
                'genero_pad' => $request->padrinoAcompanante['genero_pad'],
                'carnet_pad' => $request->padrinoAcompanante['carnet_pad'] ?? null,
                'num_pad' => 2,
            ]);
            DetPad::create([
                'id_pad_1' => $padrino2->id,
                'id_sac_3' => $sacramento->id,
            ]);
        }

        return redirect()->route('matrimonios.index')->with('success', 'Matrimonio actualizado correctamente.');
    }
    
    public function generarCertificado($id)
{
    $sacramento = Sacramento::with([
        'libro',
        'parroquia',
        'detMats',
        'padrinos.padrino',
        'sacerdoteCelebrante.miembro',
        'sacerdoteCertificador.miembro'
    ])->findOrFail($id);

    $detMat = $sacramento->detMats->first();
    $esposo = \App\Models\Persona::find($detMat->id_per_2);
    $esposa = \App\Models\Persona::find($detMat->id_per_3);

    $padrinoNombrado = $sacramento->padrinos->where('padrino.num_pad', 1)->first()?->padrino;
    $padrinoAcompanante = $sacramento->padrinos->where('padrino.num_pad', 2)->first()?->padrino;

    $sacerdoteCelebrante = $sacramento->sacerdoteCelebrante;
    $sacerdoteCertificador = $sacramento->sacerdoteCertificador;

    $pdf = Pdf::loadView('matrimonios.certificado_pdf', compact(
        'sacramento', 'detMat', 'esposo', 'esposa',
        'padrinoNombrado', 'padrinoAcompanante',
        'sacerdoteCelebrante', 'sacerdoteCertificador'
    ))->setPaper('letter', 'portrait');

    return $pdf->stream('certificado_matrimonio.pdf');
}
public function reportePDF(Request $request)
{
    $ids = $request->input('ids', []);

    $matrimonios = Sacramento::with([
        'parroquia',
        'libro',
        'detMats.esposo',
        'detMats.esposa'
    ])->whereIn('id', $ids)->get();

    return Pdf::loadView('matrimonios.reporte_pdf', compact('matrimonios'))
        ->setPaper('letter', 'landscape')
        ->download('reporte_matrimonios.pdf');
}


}
