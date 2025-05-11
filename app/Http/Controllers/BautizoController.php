<?php

namespace App\Http\Controllers;

use App\Models\Sacramento;
use App\Models\Persona;
use App\Models\Parroquia;
use App\Models\Padrino;
use App\Models\DetPad;
use App\Models\Libro;
use Illuminate\Http\Request;

class BautizoController extends Controller
{
    public function index()
    {
        $sacramentos = Sacramento::where('tipo_sac', 'bautizo')->with('persona', 'parroquia')->get();
        return view('bautizos.index', compact('sacramentos'));
    }

    public function create()
    {
        $personas = Persona::all();
        $parroquias = Parroquia::all();
        return view('bautizos.create', compact('personas', 'parroquias'));
    }

    public function store(Request $request)
    {
        $sacramento = Sacramento::create($request->only(['tipo_sac', 'fecha_reg_sac', 'fecha_sac', 'id_per_1', 'id_par_2']));

        // Crear padrinos
        foreach ($request->padrinos as $pad) {
            $nuevoPad = Padrino::create($pad);
            DetPad::create([
                'id_pad_1' => $nuevoPad->id,
                'id_sac_3' => $sacramento->id
            ]);
        }

        // Crear libro
        Libro::create([
            'num_lib_lib' => $request->num_lib_lib,
            'num_pag_lib' => $request->num_pag_lib,
            'num_par_lib' => $request->num_par_lib,
            'id_sac_4' => $sacramento->id
        ]);

        // Opcionalmente: DetUsu

        return redirect()->route('bautizos.index')->with('success', 'Bautizo registrado correctamente');
    }
}
