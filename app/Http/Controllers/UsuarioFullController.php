<?php
namespace App\Http\Controllers;

use App\Models\Usuario;
use App\Models\Rol;
use App\Models\Miembro;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;


class UsuarioFullController extends Controller
{
    public function index()
    {
        $usuarios = Usuario::with(['rol', 'miembro'])->get();
        return view('usuarios.index', compact('usuarios'));
    }

    public function create()
    {
        $roles = Rol::all();
        return view('usuarios.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'correo_usu' => 'required|email',
            'contra_usu' => 'required',
            'nom_mie' => 'required',
            'ape_pat_mie' => 'required',
            'id_rol_1' => 'required|exists:rols,id',
        ]);

        // Crear miembro
        $miembro = Miembro::create($request->only([
            'nom_mie', 'ape_pat_mie', 'ape_mat_mie', 'cel_mie', 'carnet_mie'
        ]));

        // Crear usuario con contraseña encriptada
        Usuario::create([
            'correo_usu' => $request->correo_usu,
            'contra_usu' => Hash::make($request->contra_usu), //Encriptación aquí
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
        $roles = Rol::all();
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

    $usuario = Usuario::findOrFail($id);
    $usuario->update([
        'correo_usu' => $request->correo_usu,
        'id_rol_1' => $request->id_rol_1,
    ]);

    $usuario->miembro->update($request->only([
        'nom_mie', 'ape_pat_mie', 'ape_mat_mie', 'cel_mie', 'carnet_mie'
    ]));

    return redirect()->route('usuarios.index')->with('success', 'Usuario actualizado correctamente.');
}

}
