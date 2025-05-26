<?php
namespace App\Http\Controllers;

use App\Models\Usuario;
use App\Models\Rol;
use App\Models\Miembro;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;


class UsuarioFullController extends Controller
{
    public function index()
    {
        $rolActual = auth()->guard()->user()->id_rol_1;
        $usuarioActual = auth()->guard()->user();

        // Base query: todos los usuarios con rol menor al actual
        $query = Usuario::with(['rol', 'miembro.parroquias.capilla'])
            ->where('id_rol_1', '>', $rolActual);

        // Si es parroco (rol 5), limitar a su capilla
        if ($rolActual == 5 && $usuarioActual->miembro) {
            $capillaIds = $usuarioActual->miembro->parroquias->pluck('id_capilla')->unique();

            $query->whereHas('miembro.parroquias', function ($q) use ($capillaIds) {
                $q->whereIn('id_capilla', $capillaIds);
            });
        }

        $usuarios = $query->get();

        $roles = Rol::all();

        return view('usuarios.index', compact('usuarios', 'roles'));
    }

    public function create()
    {
        $rolActual = auth()->guard()->user()->id_rol_1;

        // Solo mostrar roles con menor jerarquía
        $roles = Rol::where('id', '>', $rolActual)->get();

        return view('usuarios.create', compact('roles'));
    }

    public function store(Request $request)
{
    $request->validate([
        'correo_usu' => 'required|email|unique:usuarios,correo_usu',
        'contra_usu' => 'required',
        'id_rol_1' => 'required|in:1,2,3,4,5,6,7,8,9',
        'nom_mie' => 'required',
        'ape_pat_mie' => 'required',
    ]);

    if ($request->id_rol_1 <= auth()->guard()->user()->id_rol_1) {
        return back()->withErrors([
            'id_rol_1' => 'No puedes asignar un rol igual o inferior al tuyo.'
        ])->withInput();
    }
    // Crear miembro primero
    $miembro = Miembro::create($request->only([
        'nom_mie', 'ape_pat_mie', 'ape_mat_mie', 'cel_mie', 'carnet_mie'
    ]));

    // Validación de párroco después de crear miembro
    if ($request->id_rol_1 == 5) {
        $parroquias = $miembro->parroquias;

        $capillaIds = $parroquias->pluck('id_capilla')->unique();

        $usuariosConRol5 = Usuario::where('id_rol_1', 5)
            ->whereHas('miembro.parroquias', function ($query) use ($capillaIds) {
                $query->whereIn('id_capilla', $capillaIds);
            })->exists();

        if ($usuariosConRol5) {
            // ⚠️ OPCIONAL: eliminar miembro creado si no se permite crear usuario
            $miembro->delete();

            return redirect()->back()
                ->withErrors(['id_rol_1' => 'Ya existe un párroco asignado a una de las capillas asociadas.'])
                ->withInput();
        }
    }

    // Crear usuario con contraseña encriptada
    Usuario::create([
        'correo_usu' => $request->correo_usu,
        'contra_usu' => Hash::make($request->contra_usu),
        'estado_usu' => $request->estado_usu ?? 'activo',
        'id_rol_1' => $request->id_rol_1,
        'id_mie_1' => $miembro->id,
    ]);

    return redirect()->route('usuarios.index')->with('success', 'Usuario registrado correctamente.');
}

    public function cambiarEstado($id)
    {
        $usuario = Usuario::findOrFail($id);
        $usuario->estado_usu = $usuario->estado_usu === 'activo' ? 'inactivo' : 'activo';
        $usuario->save();

        return response()->json(['nuevo_estado' => $usuario->estado_usu]);
    }
    public function edit($id)
{
    $usuario = Usuario::with('miembro')->findOrFail($id);
    $rolActual = auth()->guard()->user()->id_rol_1;

    // Solo permitir cambiar a roles de menor jerarquía
    $roles = Rol::where('id', '>', $rolActual)->get();

    return view('usuarios.edit', compact('usuario', 'roles'));
}

    public function update(Request $request, $id)
    {
        $request->validate([
            'correo_usu' => 'required|email',
            'nom_mie' => 'required',
            'ape_pat_mie' => 'required',
            'id_rol_1' => 'required|exists:rols,id',
        ]);
        if ($request->id_rol_1 <= auth()->guard()->user()->id_rol_1) {
            return back()->withErrors([
                'id_rol_1' => 'No puedes cambiar a un rol igual o inferior al tuyo.'
            ])->withInput();
        }
        
        $usuario = Usuario::findOrFail($id);
        if ($request->id_rol_1 == 5) {
        $miembro = Miembro::with('parroquias')->findOrFail($usuario->id_mie_1);
        $capillaIds = $miembro->parroquias->pluck('id_capilla')->unique();

        $existeOtroParroco = Usuario::where('id_rol_1', 5)
            ->where('id', '!=', $usuario->id) // excluir el actual
            ->whereHas('miembro.parroquias', function ($query) use ($capillaIds) {
                $query->whereIn('id_capilla', $capillaIds);
            })->exists();

        if ($existeOtroParroco) {
            return back()->withErrors(['id_rol_1' => 'Ya existe un párroco en una de las capillas asociadas.'])->withInput();
        }
    }

        $usuario->update([
            'correo_usu' => $request->correo_usu,
            'id_rol_1' => $request->id_rol_1,
        ]);

        $usuario->miembro->update($request->only([
            'nom_mie', 'ape_pat_mie', 'ape_mat_mie', 'cel_mie', 'carnet_mie'
        ]));

        return redirect()->route('usuarios.index')->with('success', 'Usuario actualizado correctamente.');
    }
    public function reportePDF(Request $request)
    {
        $ids = $request->input('ids', []);
        $usuarios = \App\Models\Usuario::with(['miembro', 'rol'])->whereIn('id', $ids)->get();

        return Pdf::loadView('usuarios.reporte_pdf', compact('usuarios'))
            ->setPaper('letter', 'landscape')
            ->download('reporte_usuarios.pdf');
    }

}
