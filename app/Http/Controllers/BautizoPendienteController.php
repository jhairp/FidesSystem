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
use App\Models\Documento;
use App\Models\Nota;
use Illuminate\Http\Request;


class BautizoPendienteController extends Controller
{
    
    public function index()
    {
        $usuario = auth()->guard()->user();

        $query = Sacramento::where('tipo_sac', 'bautizo')
            ->whereDate('fecha_sac', '>', now())
            ->with(['persona', 'parroquia', 'libro']);

        // Si es párroco
        if ($usuario->id_rol_1 == 5 && $usuario->miembro) {
            // Obtener IDs de capillas asociadas a las parroquias del miembro
            $capillaIds = $usuario->miembro->parroquias->pluck('id_capilla')->unique();

            // Obtener parroquias que pertenezcan a esas capillas
            $parroquiaIds = \App\Models\Parroquia::whereIn('id_capilla', $capillaIds)->pluck('id');

            // Filtrar sacramentos por esas parroquias
            $query->whereIn('id_par_2', $parroquiaIds);
        }

        $sacramentos = $query->get();

        $bautizosVencidos = Sacramento::where('tipo_sac', 'bautizo')
        ->whereDate('fecha_sac', '<', now())
        ->whereHas('documentos')
        ->with(['persona', 'parroquia', 'documentos'])
        ->get();

        return view('bautizo_pendiente.index', compact('sacramentos', 'bautizosVencidos'));
    }

    public function show($id)
    {
        // Puedes redirigir o lanzar un 404
        abort(404);
    }

    public function create()
    {
        $usuario = auth()->guard()->user();
        $sacerdotes = Usuario::with('miembro')->where('id_rol_1', 1)->get(); // Sacerdotes
        $persona = new \App\Models\Persona(); // vacía para evitar errores
        $sacramento = new \App\Models\Sacramento();

        // Parroquias disponibles
        $parroquias = Parroquia::all();

        // Si es parroco, restringir a sus capillas
        if ($usuario->id_rol_1 == 5 && $usuario->miembro) {
            $capillaIds = $usuario->miembro->parroquias->pluck('id_capilla')->unique();
            $parroquias = Parroquia::whereIn('id_capilla', $capillaIds)->get();
        }
        $sacerdoteCelebranteId = null;
        $sacerdoteCertificadorId = null;

        return view('bautizo_pendiente.create', compact('persona', 'parroquias', 'sacerdotes', 'sacerdoteCelebranteId', 'sacerdoteCertificadorId', 'sacramento' ));

    }

    public function store(Request $request)
    {
        try {
            // Validar campos requeridos
            $request->validate([
                // PERSONA
                'nom_per' => 'required|string|max:100',
                'ap_pat_per' => 'required|string|max:100',
                'ap_mat_per' => 'nullable|string|max:100',
                'fecha_nac_per' => 'required|date|before:today',
                'lugar_nac_per' => 'nullable|string|max:150',
                'genero_per' => 'required|in:Masculino,Femenino',
                'carnet_per' => 'nullable|string|max:20',
                'estado_civ_per' => 'nullable|string|max:50',
                'domicilio_per' => 'nullable|string|max:255',
                'regis_civ_per' => 'nullable|string|max:100',
                'part_civ_per' => 'nullable|string|max:100',
                'lib_civ_per' => 'nullable|string|max:100',
                'nom_pa_per' => 'nullable|string|max:100',
                'ap_pat_pad_per' => 'nullable|string|max:100',
                'ap_mat_pad_per' => 'nullable|string|max:100',
                'nom_mad_per' => 'nullable|string|max:100',
                'ap_pat_mad_per' => 'nullable|string|max:100',
                'ap_mat_mad_per' => 'nullable|string|max:100',
                'estado_per' => 'nullable|string|max:10',

                // SACRAMENTO
                'id_par_2' => 'nullable|exists:parroquias,id',
                'fecha_sac' => 'required|date|after:today',
                'sacerdote_celebra' => 'nullable|exists:usuarios,id',
                'sacerdote_certifica' => 'nullable|exists:usuarios,id',
                'num_lib_lib' => 'nullable|integer',
                'num_pag_lib' => 'nullable|integer',
                'num_par_lib' => 'nullable|integer',

                // PADRINOS
                'padrinoNombrado.nom_com_pad' => 'nullable|string',
                'padrinoNombrado.genero_pad' => 'nullable|string',
                'padrinoAcompanante.nom_com_pad' => 'nullable|string',
                'padrinoAcompanante.genero_pad' => 'nullable|string',
            ]);

            // Crear la persona primero
            $persona = Persona::create($request->only([
                'nom_per', 'ap_pat_per', 'ap_mat_per',
                'fecha_nac_per', 'lugar_nac_per', 'genero_per',
                'carnet_per', 'estado_civ_per', 'domicilio_per',
                'regis_civ_per', 'part_civ_per', 'lib_civ_per',
                'nom_pa_per', 'ap_pat_pad_per', 'ap_mat_pad_per',
                'nom_mad_per', 'ap_pat_mad_per', 'ap_mat_mad_per',
                'estado_per'
            ]));

            // Crear sacramento
            $sacramento = Sacramento::create([
                'tipo_sac' => 'bautizo',
                'fecha_sac' => $request->fecha_sac,
                'id_per_1' => $persona->id, // ← aquí corregido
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

            // Crear documentos automáticamente si es tipo bautizo
            $documentos = [
                ['nom_doc' => 'Carnet', 'tipo_documento' => 'carnet'],
                ['nom_doc' => 'Carnet del padrino', 'tipo_documento' => 'carnet_padrino'],
                ['nom_doc' => 'Carnet de la madrina', 'tipo_documento' => 'carnet_madrina'],
                ['nom_doc' => 'Certificado de matrimonio o confirmación de los padrinos', 'tipo_documento' => 'certificado_padrinos'],
                ['nom_doc' => 'Certificado de nacimiento', 'tipo_documento' => 'certificado_nacimiento'],
            ];
            $codigo = 'DOC-' . strtoupper(uniqid());
            foreach ($documentos as $doc) {
                Documento::create([
                    'id_sacramento'   => $sacramento->id,
                    'nom_doc'         => $doc['nom_doc'],
                    'tipo_documento'  => $doc['tipo_documento'],
                    'estado'          => 'pendiente',
                    'codigo'          => $codigo,
                    'id_usu_4'        => auth()->guard()->id(), // ID del usuario que registra
                ]);
            }
            return redirect()->route('bautizo_pendiente.index')->with('success', 'Bautizo registrado correctamente.');
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', 'Error al guardar: ' . $e->getMessage());
        }
    }
    public function edit($id)
    {
        $sacramento = Sacramento::with(['persona', 'parroquia', 'libro'])->findOrFail($id);
        $personas = Persona::all();
        $parroquias = Parroquia::all();

        // Padrinos
        $padrinos = $sacramento->padrinos()->with('padrino')->get();
        $padrinoNombrado = $padrinos->where('padrino.num_pad', 1)->first()?->padrino;
        $padrinoAcompanante = $padrinos->where('padrino.num_pad', 2)->first()?->padrino;

        // IDs de los sacerdotes asignados previamente
        $detUsus = DetUsu::where('id_sac_2', $sacramento->id)->pluck('id_mie_2');
        $sacerdoteCelebranteId = $detUsus[0] ?? null;
        $sacerdoteCertificadorId = $detUsus[1] ?? null;
        $sacerdotesIds = $detUsus->toArray();

        // Obtener usuarios rol 6 o 7 asignados a la parroquia actual
        $sacerdotesParroquia = Usuario::with('miembro')
            ->whereIn('id_rol_1', [6, 7])
            ->whereHas('miembro.parroquias', function ($q) use ($sacramento) {
                $q->where('parroquias.id', $sacramento->id_par_2);
            });

        // Incluir los previamente seleccionados aunque ya no estén asignados
        if (!empty($sacerdotesIds)) {
            $sacerdotesParroquia->orWhereIn('id', $sacerdotesIds);
        }

        $sacerdotes = $sacerdotesParroquia->get();
        $persona = $sacramento->persona; // Obtener la persona relacionada

        return view('bautizo_pendiente.edit', compact(
            'sacramento',
            'persona',
            'parroquias',
            'sacerdotes',
            'padrinoNombrado',
            'padrinoAcompanante',
            'sacerdoteCelebranteId',
            'sacerdoteCertificadorId'
        ));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            // PERSONA
            'nom_per' => 'required|string|max:100',
            'ap_pat_per' => 'required|string|max:100',
            'ap_mat_per' => 'nullable|string|max:100',
            'fecha_nac_per' => 'required|date|before:today',
            'lugar_nac_per' => 'nullable|string|max:150',
            'genero_per' => 'required|in:Masculino,Femenino',
            'carnet_per' => 'nullable|string|max:20',
            'estado_civ_per' => 'nullable|string|max:50',
            'domicilio_per' => 'nullable|string|max:255',
            'regis_civ_per' => 'nullable|string|max:100',
            'part_civ_per' => 'nullable|string|max:100',
            'lib_civ_per' => 'nullable|string|max:100',
            'nom_pa_per' => 'nullable|string|max:100',
            'ap_pat_pad_per' => 'nullable|string|max:100',
            'ap_mat_pad_per' => 'nullable|string|max:100',
            'nom_mad_per' => 'nullable|string|max:100',
            'ap_pat_mad_per' => 'nullable|string|max:100',
            'ap_mat_mad_per' => 'nullable|string|max:100',
            'estado_per' => 'nullable|string|max:10',

            // SACRAMENTO
            'id_par_2' => 'nullable|exists:parroquias,id',
            'fecha_sac' => 'required|date|after:today',
            'sacerdote_celebra' => 'nullable|exists:usuarios,id',
            'sacerdote_certifica' => 'nullable|exists:usuarios,id',
            'num_lib_lib' => 'nullable|integer',
            'num_pag_lib' => 'nullable|integer',
            'num_par_lib' => 'nullable|integer',
        ]);

        $sacramento = Sacramento::findOrFail($id);

        // ✅ ACTUALIZAR PERSONA
        if ($sacramento->persona) {
            $sacramento->persona->update($request->only([
                'nom_per', 'ap_pat_per', 'ap_mat_per',
                'fecha_nac_per', 'lugar_nac_per', 'genero_per',
                'carnet_per', 'estado_civ_per', 'domicilio_per',
                'regis_civ_per', 'part_civ_per', 'lib_civ_per',
                'nom_pa_per', 'ap_pat_pad_per', 'ap_mat_pad_per',
                'nom_mad_per', 'ap_pat_mad_per', 'ap_mat_mad_per',
                'estado_per'
            ]));
        }

        // ✅ ACTUALIZAR SACRAMENTO
        $sacramento->update([
            'id_par_2' => $request->id_par_2 ?? $sacramento->id_par_2,
            'fecha_sac' => $request->fecha_sac,
        ]);

        // ✅ ACTUALIZAR LIBRO (ya lo tienes correcto)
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

        // ✅ ACTUALIZAR SACERDOTES (ya lo tienes bien)
        $detUsus = DetUsu::where('id_sac_2', $sacramento->id)->get();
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

        // ✅ ACTUALIZAR PADRINOS (ya lo tienes bien)
        foreach ([1 => 'padrinoNombrado', 2 => 'padrinoAcompanante'] as $num => $campo) {
            if (!empty($request->$campo['nom_com_pad']) && !empty($request->$campo['genero_pad'])) {
                $detPad = $sacramento->padrinos()->whereHas('padrino', function ($q) use ($num) {
                    $q->where('num_pad', $num);
                })->first();

                if ($detPad) {
                    $detPad->padrino->update([
                        'nom_com_pad' => $request->$campo['nom_com_pad'],
                        'genero_pad' => $request->$campo['genero_pad'],
                        'carnet_pad' => $request->$campo['carnet_pad'] ?? null,
                    ]);
                } else {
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

        return redirect()->route('bautizo_pendiente.index')->with('success', 'Bautizo actualizado correctamente.');
    }
    public function sacerdotesPorParroquia($idParroquia)
    {
        // Obtener usuarios con rol 6 o 7 que estén asignados a la parroquia seleccionada
        $usuarios = \App\Models\Usuario::with(['miembro', 'rol'])
            ->whereIn('id_rol_1', [6, 7])
            ->whereHas('miembro.parroquias', function ($query) use ($idParroquia) {
                $query->where('parroquias.id', $idParroquia);
            })
            ->get();

        return response()->json($usuarios);
    }

    public function reportePDF(Request $request)
    {
        $ids = $request->input('ids', []);

        $sacramentos = Sacramento::with([
            'persona', 'parroquia', 'libro',
            'padrinos.padrino',
            'sacerdoteCelebrante.miembro',
            'sacerdoteCertificador.miembro'
        ])
        ->whereIn('id', $ids)
        ->get();

        return \Barryvdh\DomPDF\Facade\Pdf::loadView('bautizos.reporte_pdf', compact('sacramentos'))
            ->setPaper('letter', 'landscape')
            ->download('reporte_bautizos.pdf');
    }
}
