<form method="POST" action="{{ $action }}">
    @csrf
    @if($method === 'PUT') @method('PUT') @endif

    @php $p = $persona ?? null; @endphp

    <div class="row">
        <div class="col-md-4 input-style-1 mb-3">
            <label>Nombre</label>
            <input type="text" name="nom_per" value="{{ old('nom_per', $p->nom_per ?? '') }}" required>
        </div>
        <div class="col-md-4 input-style-1 mb-3">
            <label>Apellido Paterno</label>
            <input type="text" name="ap_pat_per" value="{{ old('ap_pat_per', $p->ap_pat_per ?? '') }}" required>
        </div>
        <div class="col-md-4 input-style-1 mb-3">
            <label>Apellido Materno</label>
            <input type="text" name="ap_mat_per" value="{{ old('ap_mat_per', $p->ap_mat_per ?? '') }}">
        </div>
    </div>

    <div class="row">
        <div class="col-md-4 input-style-1 mb-3">
            <label>Fecha Nacimiento</label>
            <input type="date" name="fecha_nac_per"
                value="{{ old('fecha_nac_per', $p->fecha_nac_per ?? '') }}"
                max="{{ date('Y-m-d') }}" required>
        </div>
        <div class="col-md-4 input-style-1 mb-3">
            <label>Lugar de Nacimiento</label>
            <input type="text" name="lugar_nac_per" value="{{ old('lugar_nac_per', $p->lugar_nac_per ?? '') }}">
        </div>
        <div class="col-md-4 select-style-2 mb-3">
            <label>Género</label>
            <div class="select-position">
                <select name="genero_per">
                    <option value="Masculino" {{ old('genero_per', $p->genero_per ?? '') == 'Masculino' ? 'selected' : '' }}>Masculino</option>
                    <option value="Femenino" {{ old('genero_per', $p->genero_per ?? '') == 'Femenino' ? 'selected' : '' }}>Femenino</option>
                </select>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4 input-style-1 mb-3">
            <label>CI</label>
            <input type="text" name="carnet_per" value="{{ old('carnet_per', $p->carnet_per ?? '') }}">
        </div>
        <div class="col-md-4 select-style-2 mb-3">
            <label>Estado Civil</label>
            <div class="select-position">
                <select name="estado_civ_per">
                    <option value="Soltero(a)" {{ old('estado_civ_per', $p->estado_civ_per ?? '') == 'Soltero(a)' ? 'selected' : '' }}>Soltero(a)</option>
                    <option value="Casado(a)" {{ old('estado_civ_per', $p->estado_civ_per ?? '') == 'Casado(a)' ? 'selected' : '' }}>Casado(a)</option>
                    <option value="Viudo(a)" {{ old('estado_civ_per', $p->estado_civ_per ?? '') == 'Viudo(a)' ? 'selected' : '' }}>Viudo(a)</option>
                    <option value="Divorciado(a)" {{ old('estado_civ_per', $p->estado_civ_per ?? '') == 'Divorciado(a)' ? 'selected' : '' }}>Divorciado(a)</option>
                </select>
            </div>
        </div>
        <div class="col-md-4 input-style-1 mb-3">
            <label>Domicilio</label>
            <input type="text" name="domicilio_per" value="{{ old('domicilio_per', $p->domicilio_per ?? '') }}">
        </div>
    </div>

    <div class="row">
        <div class="col-md-4 input-style-1 mb-3">
            <label>Registro Civil</label>
            <input type="text" name="regis_civ_per" value="{{ old('regis_civ_per', $p->regis_civ_per ?? '') }}">
        </div>
        <div class="col-md-4 input-style-1 mb-3">
            <label>Partida Civil</label>
            <input type="text" name="part_civ_per" value="{{ old('part_civ_per', $p->part_civ_per ?? '') }}">
        </div>
        <div class="col-md-4 input-style-1 mb-3">
            <label>Libro Civil</label>
            <input type="text" name="lib_civ_per" value="{{ old('lib_civ_per', $p->lib_civ_per ?? '') }}">
        </div>
    </div>

    <h5 class="mt-4">Datos de los Padres</h5>
    <div class="row">
        <div class="col-md-4 input-style-1 mb-3">
            <label>Nombre del Padre</label>
            <input type="text" name="nom_pa_per" value="{{ old('nom_pa_per', $p->nom_pa_per ?? '') }}">
        </div>
        <div class="col-md-4 input-style-1 mb-3">
            <label>Apellido Paterno del Padre</label>
            <input type="text" name="ap_pat_pad_per" value="{{ old('ap_pat_pad_per', $p->ap_pat_pad_per ?? '') }}">
        </div>
        <div class="col-md-4 input-style-1 mb-3">
            <label>Apellido Materno del Padre</label>
            <input type="text" name="ap_mat_pad_per" value="{{ old('ap_mat_pad_per', $p->ap_mat_pad_per ?? '') }}">
        </div>
    </div>
    <div class="row">
        <div class="col-md-4 input-style-1 mb-3">
            <label>Nombre de la Madre</label>
            <input type="text" name="nom_mad_per" value="{{ old('nom_mad_per', $p->nom_mad_per ?? '') }}">
        </div>
        <div class="col-md-4 input-style-1 mb-3">
            <label>Apellido Paterno de la Madre</label>
            <input type="text" name="ap_pat_mad_per" value="{{ old('ap_pat_mad_per', $p->ap_pat_mad_per ?? '') }}">
        </div>
        <div class="col-md-4 input-style-1 mb-3">
            <label>Apellido Materno de la Madre</label>
            <input type="text" name="ap_mat_mad_per" value="{{ old('ap_mat_mad_per', $p->ap_mat_mad_per ?? '') }}">
        </div>
    </div>

    <input type="hidden" name="estado_per" value="{{ old('estado_per', $p->estado_per ?? 'activo') }}">

    <button type="submit" class="btn btn-primary mt-3">
        {{ $method === 'POST' ? 'Registrar' : 'Actualizar' }}
    </button>
    <a href="{{ route('personas.index') }}" class="btn btn-secondary mt-3">
        Volver Atrás
    </a>
</form>
