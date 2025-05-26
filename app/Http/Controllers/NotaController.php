<?php

namespace App\Http\Controllers;

use App\Models\Nota;
use App\Models\Sacramento;
use Illuminate\Http\Request;

class NotaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($id_sacramento)
    {
        return view('notas.create', ['id_sacramento' => $id_sacramento]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $request->validate([
        'desc_not' => 'required|string',
        'tipo_not' => 'required|in:marginal,interna',
        'id_sac_5' => 'required|exists:sacramentos,id',
    ]);

    Nota::create([
        'desc_not' => $request->desc_not,
        'tipo_not' => $request->tipo_not,
        'id_sac_5' => $request->id_sac_5,
    ]);

    return response()->json(['message' => 'Nota guardada correctamente']);
}

    /**
     * Display the specified resource.
     */
    public function show(Nota $nota)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $nota = Nota::findOrFail($id);
        return view('notas.edit', compact('nota'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
{
    $nota = Nota::findOrFail($id);

    $request->validate([
        'desc_not' => 'required|string|max:1000',
        'tipo_not' => 'required|in:marginal,interna',
    ]);

    $nota->update($request->only('desc_not', 'tipo_not'));

    // ✅ Detectar si la petición es AJAX
    if ($request->ajax()) {
    return response()->json(['message' => 'Actualizado correctamente']);
}

    // 🛑 Si no es AJAX (caso normal)
    return redirect()->route('notas.porSacramento', $nota->id_sac_5)
                     ->with('success', 'Nota actualizada correctamente.');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $nota = Nota::findOrFail($id);
        $id_sacramento = $nota->id_sac_5;
        $nota->delete();

        return redirect()->route('notas.porSacramento', $id_sacramento)
                         ->with('success', 'Nota eliminada.');
    }

    public function porSacramento($id)
    {
        $sacramento = Sacramento::findOrFail($id);
        $notas = Nota::where('id_sac_5', $id)->get();

        return view('notas.index', compact('sacramento', 'notas'));
    }
    public function verModal($id)
    {
        $sacramento = Sacramento::with('persona')->findOrFail($id);
        $notas = Nota::where('id_sac_5', $id)->get();

        return view('notas.modal', compact('sacramento', 'notas'));
    }
}
