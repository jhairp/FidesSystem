<?php

namespace App\Http\Controllers;

use App\Models\Capilla;
use App\Models\Parroquia;
use App\Models\DetPar;
use App\Models\Miembro;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class ParroquiaController extends Controller
{
    public function index(Request $request)
{
    $usuario = auth()->guard()->user();
    $query = Parroquia::with('capilla');

    if ($usuario->id_rol_1 == 5 && $usuario->miembro) {
        $parroquiasDelMiembro = $usuario->miembro->parroquias;
        $capillasIds = $parroquiasDelMiembro->pluck('id_capilla')->unique();
        $query->whereIn('id_capilla', $capillasIds);
    }

    // Aplicar filtros
    if ($request->filled('nom_par')) {
        $query->where('nom_par', 'ilike', "%{$request->nom_par}%");
    }

    if ($request->filled('telefono_par')) {
        $query->where('telefono_par', 'ilike', "%{$request->telefono_par}%");
    }

    if ($request->filled('ciudad_par')) {
        $query->where('ciudad_par', 'ilike', "%{$request->ciudad_par}%");
    }

    if ($request->filled('id_capilla')) {
        $query->where('id_capilla', $request->id_capilla);
    }

    if ($request->filled('usuario')) {
        $query->whereHas('miembros', function ($q) use ($request) {
            $q->where('nom_mie', 'ilike', "%{$request->usuario}%");
        });
    }

    $parroquias = $query->get();
    $capillas = Capilla::all();

    return view('parroquias.index', compact('parroquias', 'capillas'));
}

    public function create()
    {
        $capillas = Capilla::all(); // Ya está correctamente importado
        return view('parroquias.create', [
            'action' => route('parroquias.store'),
            'method' => 'POST',
            'capillas' => $capillas
        ]);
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
            'id_capilla' => 'nullable|exists:capillas,id'
        ]);

        Parroquia::create($request->all());

        return redirect()->route('parroquias.index')->with('success', 'Parroquia registrada correctamente.');
    }

    
    public function edit(Parroquia $parroquia)
    {
        $capillas = Capilla::all();
        return view('parroquias.edit', [
            'action' => route('parroquias.update', $parroquia),
            'method' => 'PUT',
            'parroquia' => $parroquia,
            'capillas' => $capillas
        ]);
    }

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
    public function cambiarEstado($id)
    {
        $parroquia = Parroquia::findOrFail($id);
        $nuevoEstado = $parroquia->estado_par === 'activo' ? 'inactivo' : 'activo';
        $parroquia->estado_par = $nuevoEstado;
        $parroquia->save();

        return response()->json(['nuevo_estado' => $nuevoEstado]);
    }
    public function reportePDF(Request $request)
{
    $ids = $request->input('ids', []);
    $parroquias = \App\Models\Parroquia::with([
    'capilla',
    'miembros.usuarios.rol' // nota: plural
])
->whereIn('id', $ids)
    ->get();
                
    return Pdf::loadView('parroquias.reporte_pdf', compact('parroquias'))
        ->setPaper('letter', 'landscape')
        ->download('reporte_capillas.pdf');
}
    public function toggleMiembro($id_par, $id_mie)
    {
        $miembro = Miembro::with(['usuarios', 'parroquias.capilla'])->findOrFail($id_mie);
        $parroquiaDestino = Parroquia::with('capilla')->findOrFail($id_par);

        // Buscar si el miembro tiene un usuario con rol 5
        $esParroco = $miembro->usuarios()->where('id_rol_1', 5)->exists();

        if ($esParroco) {
            $capillaDestinoId = $parroquiaDestino->id_capilla;

            // Verificar si ya existe un parroco en cualquier parroquia de esa capilla
            $yaHayOtroParroco = Usuario::where('id_rol_1', 5)
                ->whereHas('miembro.parroquias', function ($query) use ($capillaDestinoId) {
                    $query->where('id_capilla', $capillaDestinoId);
                })
                ->where('id_mie_1', '!=', $id_mie) // evitar auto-exclusión
                ->exists();

            if ($yaHayOtroParroco) {
                return redirect()->back()->withErrors([
                    'asignacion' => 'No se puede asignar este párroco. Ya existe uno asignado en una parroquia de esta capilla.'
                ]);
            }
        }

        // Alternar asignación
        $relacion = DetPar::where('id_par_1', $id_par)->where('id_mie_3', $id_mie)->first();

        if ($relacion) {
            $relacion->delete(); // Desasignar
        } else {
            DetPar::create([
                'id_par_1' => $id_par,
                'id_mie_3' => $id_mie,
            ]);
        }

        return redirect()->back();
    }
    public function asignarMiembros($id)
    {
        $parroquia = Parroquia::findOrFail($id);
        $usuarioActual = auth()->guard()->user();

        // Filtrar miembros según jerarquía y rol
        $miembros = Miembro::with(['usuarios.rol'])
        ->whereHas('usuarios', function ($query) use ($usuarioActual) {
            $query->where('id_rol_1', '>', $usuarioActual->id_rol_1)
                ->where('id_rol_1', '!=', 9);
        })->get();

        $miembrosAsignados = DetPar::where('id_par_1', $id)->pluck('id_mie_3')->toArray();

        return view('parroquias.asignar-miembros', compact('parroquia', 'miembros', 'miembrosAsignados'));
    }
    public function obtenerEncargado($id)
{
    $detPar = \App\Models\DetPar::where('id_par_1', $id)->get();

    foreach ($detPar as $detalle) {
        $miembro = \App\Models\Miembro::find($detalle->id_mie_3);
        if (!$miembro) continue;

        $usuario = \App\Models\Usuario::where('id_mie_1', $miembro->id)
                        ->where('id_rol_1', 8) // rol 8: encargado parroquial
                        ->first();

        if ($usuario && $miembro->cel_mie) {
            return response()->json([
                'success' => true,
                'celular' => $miembro->cel_mie,
            ]);
        }
    }

    return response()->json(['success' => false]);
}

}
