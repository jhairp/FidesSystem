<?php

namespace App\Http\Controllers;

use App\Models\Persona;
use Illuminate\Http\Request;

class PersonaController extends Controller
{
    public function index()
    {
        $personas = Persona::all();
        return view('personas.index', compact('personas'));
    }
    public function create()
    {
        return view('personas.create');
    }
    public function store(Request $request)
    {
        Persona::create($request->all());
        return redirect()->route('personas.index')->with('success', 'Persona registrada correctamente');
    }
    public function edit(Persona $persona)
    {
        return view('personas.edit', compact('persona'));
    }
    public function update(Request $request, Persona $persona)
    {
        $persona->update($request->all());
        return redirect()->route('personas.index')->with('success', 'Persona actualizada correctamente');
    }
    public function destroy(Persona $persona)
    {
        $persona->delete();
        return redirect()->route('personas.index')->with('success', 'Persona eliminada correctamente');
    }
    
    public function cambiarEstado($id)
    {
        $persona = Persona::findOrFail($id);
        $persona->estado_per = $persona->estado_per === 'activo' ? 'inactivo' : 'activo';
        $persona->save();

        return response()->json(['nuevo_estado' => $persona->estado_per]);
    }
    public function reportePDF(Request $request)
    {
        $ids = $request->input('ids', []);
        $personas = \App\Models\Persona::whereIn('id', $ids)->get();

        return \Barryvdh\DomPDF\Facade\Pdf::loadView('personas.reporte_pdf', compact('personas'))
            ->setPaper('letter', 'landscape')
            ->download('reporte_personas.pdf');
    }
}
