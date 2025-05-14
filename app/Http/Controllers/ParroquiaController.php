<?php

namespace App\Http\Controllers;

use App\Models\Parroquia;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ParroquiaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $parroquias = Parroquia::all();
        return view('parroquias.index', compact('parroquias'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('parroquias.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nom_par' => 'required',
            'telefono_par' => 'required',
            'pais_par' => 'required',
            'municipio_par' => 'required',
            'ciudad_par' => 'required',
            'provincia_par' => 'required',
            'calle_par' => 'required',
            'estado_par' => 'required',
            'coordenadas' => 'nullable|string',
        ]);

        Parroquia::create($request->all());

        return redirect()->route('parroquias.index')->with('success', 'Parroquia registrada correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Parroquia $parroquia)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Parroquia $parroquia)
    {
        return view('parroquias.edit', compact('parroquia'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Parroquia $parroquia)
    {
        $request->validate([
            'nom_par' => 'required',
            'telefono_par' => 'required',
            'pais_par' => 'required',
            'municipio_par' => 'required',
            'ciudad_par' => 'required',
            'provincia_par' => 'required',
            'calle_par' => 'required',
            'estado_par' => 'required',
        ]);

        $parroquia->update($request->all());

        return redirect()->route('parroquias.index')->with('success', 'Parroquia actualizada correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Parroquia $parroquia)
    {
        //
    }
    public function cambiarEstado($id)
    {
        $parroquia = Parroquia::findOrFail($id);
        $nuevoEstado = $parroquia->estado_par === 'activo' ? 'inactivo' : 'activo';
        $parroquia->estado_par = $nuevoEstado;
        $parroquia->save();

        return response()->json(['nuevo_estado' => $nuevoEstado]);
    }
    public function reportePDF()
    {
        $parroquias = Parroquia::all();

        $pdf = Pdf::loadView('parroquias.reporte_pdf', compact('parroquias'));
        return $pdf->download('reporte_parroquias.pdf');
    }
}
