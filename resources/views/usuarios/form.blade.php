<form method="POST" action="{{ $action }}">
    @csrf
    @if($method === 'PUT')
        @method('PUT')
    @endif
    @if ($errors->has('id_rol_1'))
        <div class="alert alert-danger">
            <strong>Advertencia:</strong> {{ $errors->first('id_rol_1') }}
        </div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>¡Error!</strong> Hay problemas con los datos ingresados.<br><br>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row">
        <div class="col-md-4">
            <div class="input-style-1">
                <label>Correo electrónico</label>
                <input type="email" name="correo_usu" placeholder="Correo" value="{{ old('correo_usu', $usuario->correo_usu ?? '') }}" required>
            </div>
        </div>

        <div class="col-md-4">
            <div class="input-style-1">
                <label>Contraseña</label>
                @if($method === 'POST')
                    <input type="password" name="contra_usu" placeholder="Contraseña" required>
                @else
                    <input type="password" value="********" disabled>
                @endif
            </div>
        </div>

        <div class="col-md-4">
            <div class="select-style-1 mb-3">
                <label>Cargo</label>
                <div class="select-position">
                    <select name="id_rol_1" required>
                        @foreach($roles as $rol)
                            <option value="{{ $rol->id }}" {{ (old('id_rol_1', $usuario->id_rol_1 ?? '') == $rol->id) ? 'selected' : '' }}>
                                {{ $rol->nom_rol }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>

    <h5 class="mt-4 mb-3">Datos de Miembro</h5>

    <div class="row">
        <div class="col-md-4">
            <div class="input-style-1">
                <label>Nombre</label>
                <input type="text" name="nom_mie" placeholder="Nombre" value="{{ old('nom_mie', $usuario->miembro->nom_mie ?? '') }}" required>
            </div>
        </div>

        <div class="col-md-4">
            <div class="input-style-1">
                <label>Apellido Paterno</label>
                <input type="text" name="ape_pat_mie" placeholder="Apellido Paterno" value="{{ old('ape_pat_mie', $usuario->miembro->ape_pat_mie ?? '') }}" required>
            </div>
        </div>

        <div class="col-md-4">
            <div class="input-style-1">
                <label>Apellido Materno</label>
                <input type="text" name="ape_mat_mie" placeholder="Apellido Materno" value="{{ old('ape_mat_mie', $usuario->miembro->ape_mat_mie ?? '') }}">
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="input-style-1">
                <label>Celular</label>
                <input type="text" name="cel_mie" placeholder="Celular" value="{{ old('cel_mie', $usuario->miembro->cel_mie ?? '') }}">
            </div>
        </div>

        <div class="col-md-6">
            <div class="input-style-1">
                <label>Carnet</label>
                <input type="text" name="carnet_mie" placeholder="Carnet" value="{{ old('carnet_mie', $usuario->miembro->carnet_mie ?? '') }}">
            </div>
        </div>
    </div>
    <button type="submit" class="btn btn-primary mt-3">
        {{ $method === 'POST' ? 'Registrar' : 'Actualizar' }}
    </button>
    <a href="{{ route('usuarios.index') }}" class="btn btn-secondary mt-3">
        Volver Atrás
    </a>
</form>
