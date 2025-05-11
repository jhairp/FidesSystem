<x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        {{-- Datos de Miembro --}}
        <h2 class="text-lg font-semibold mt-4 mb-2">Datos del Miembro</h2>

        <div>
            <x-input-label for="nom_mie" value="Nombre" />
            <x-text-input id="nom_mie" name="nom_mie" type="text" class="mt-1 block w-full" required autofocus />
            <x-input-error :messages="$errors->get('nom_mie')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="ape_pat_mie" value="Apellido Paterno" />
            <x-text-input id="ape_pat_mie" name="ape_pat_mie" type="text" class="mt-1 block w-full" required />
            <x-input-error :messages="$errors->get('ape_pat_mie')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="ape_mat_mie" value="Apellido Materno" />
            <x-text-input id="ape_mat_mie" name="ape_mat_mie" type="text" class="mt-1 block w-full" />
            <x-input-error :messages="$errors->get('ape_mat_mie')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="cel_mie" value="Celular" />
            <x-text-input id="cel_mie" name="cel_mie" type="text" class="mt-1 block w-full" />
            <x-input-error :messages="$errors->get('cel_mie')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="carnet_mie" value="Carnet de Identidad" />
            <x-text-input id="carnet_mie" name="carnet_mie" type="text" class="mt-1 block w-full" />
            <x-input-error :messages="$errors->get('carnet_mie')" class="mt-2" />
        </div>

        {{-- Datos de Usuario --}}
        <h2 class="text-lg font-semibold mt-6 mb-2">Datos de Usuario</h2>

        <div>
            <x-input-label for="correo_usu" value="Correo Electrónico" />
            <x-text-input id="correo_usu" name="correo_usu" type="email" class="mt-1 block w-full" required />
            <x-input-error :messages="$errors->get('correo_usu')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" value="Contraseña" />
            <x-text-input id="password" name="password" type="password" class="mt-1 block w-full" required />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password_confirmation" value="Confirmar Contraseña" />
            <x-text-input id="password_confirmation" name="password_confirmation" type="password" class="mt-1 block w-full" required />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="id_rol_1" value="Rol" />
            <select name="id_rol_1" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-indigo-200">
                <option value="">Seleccione un rol</option>
                @foreach($roles as $rol)
                    <option value="{{ $rol->id }}">{{ $rol->nom_rol }}</option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('id_rol_1')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-6">
            <a class="underline text-sm text-gray-600 hover:text-gray-900" href="{{ route('login') }}">
                ¿Ya estás registrado?
            </a>

            <x-primary-button class="ml-4">
                Registrar
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
