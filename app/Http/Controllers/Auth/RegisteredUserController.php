<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Usuario;
use App\Models\Miembro;
use App\Models\Rol;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Auth\Events\Registered;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        $roles = Rol::all();
        return view('auth.register', compact('roles'));
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nom_mie' => ['required', 'string', 'max:255'],
            'ape_pat_mie' => ['required', 'string', 'max:255'],
            'ape_mat_mie' => ['nullable', 'string', 'max:255'],
            'cel_mie' => ['nullable', 'string', 'max:50'],
            'carnet_mie' => ['nullable', 'string', 'max:50'],

            'correo_usu' => ['required', 'email', 'max:255', 'unique:usuarios,correo_usu'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'id_rol_1' => ['required', 'exists:rols,id']
        ]);

        $miembro = Miembro::create([
            'nom_mie' => $request->nom_mie,
            'ape_pat_mie' => $request->ape_pat_mie,
            'ape_mat_mie' => $request->ape_mat_mie,
            'cel_mie' => $request->cel_mie,
            'carnet_mie' => $request->carnet_mie,
        ]);

        $usuario = Usuario::create([
            'correo_usu' => $request->correo_usu,
            'contra_usu' => Hash::make($request->password),
            'estado_usu' => 'activo',
            'id_rol_1' => $request->id_rol_1,
            'id_mie_1' => $miembro->id,
        ]);

        event(new Registered($usuario));

        Auth::login($usuario);

        return redirect()->route('dashboard');
    }
}
