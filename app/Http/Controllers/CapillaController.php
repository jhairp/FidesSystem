<?php

namespace App\Http\Controllers;

use App\Models\Capilla;
use Illuminate\Http\Request;

class CapillaController extends Controller
{
    public function index()
    {
        $capillas = Capilla::all();
        return view('capillas.index', compact('capillas'));
    }

    public function create()
    {
        return view('capillas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
        ]);

        Capilla::create([
            'nombre' => $request->nombre,
            'estado' => 'activo',
        ]);

        return redirect()->route('capillas.index')->with('success', 'Capilla creada con éxito.');
    }

    public function edit(Capilla $capilla)
    {
        return view('capillas.edit', compact('capilla'));
    }

    public function update(Request $request, Capilla $capilla)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'estado' => 'nullable|string',
        ]);

        $capilla->update($request->all());

        return redirect()->route('capillas.index')->with('success', 'Capilla actualizada con éxito.');
    }

    public function cambiarEstado(Capilla $capilla)
    {
        $capilla->estado = $capilla->estado === 'activo' ? 'inactivo' : 'activo';
        $capilla->save();

        return response()->json(['nuevo_estado' => $capilla->estado]);
    }
}
