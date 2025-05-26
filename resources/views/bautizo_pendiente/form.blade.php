@if(session('error'))
    <div class="alert alert-danger">
        <strong>Error:</strong> {{ session('error') }}
    </div>
@endif

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<form method="POST" action="{{ $action }}">
    @csrf
    @if($method === 'PUT')
        @method('PUT')
    @endif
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
        <div class="col-md-4 select-style-1 mb-3">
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
        <div class="col-md-4 select-style-1 mb-3">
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

    <h5 class="mt-1">Datos de los Padres</h5>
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

    <h5 class="mt-1">Datos Del Bautizo</h5>

    <div class="row">
        <div class="col-md-6">
            <div class="input-style-1 mb-3">
                <label>Fecha del Sacramento</label>
                <input type="date" name="fecha_sac"
                    value="{{ old('fecha_sac', $sacramento->fecha_sac ?? '') }}"
                    min="{{ \Carbon\Carbon::tomorrow()->format('Y-m-d') }}"
                    required
                >
            </div>
        </div>
        <div class="col-md-6">
            <div class="select-style-1 mb-3">
                <label>Capilla</label>
                <div class="select-position">
                    <select name="id_par_2" id="select-parroquia" required>
                        <option value="">Seleccione</option>
                        @foreach ($parroquias as $parroquia)
                            <option value="{{ $parroquia->id }}"
                                {{ (old('id_par_2') ?? $sacramento->id_par_2) == $parroquia->id ? 'selected' : '' }}>
                                {{ $parroquia->nom_par }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>

    <h5 class="mt-1">Padrinos</h5>

    {{-- Primera fila: Padrino Nombrado --}}
    <div class="row">
        <div class="col-md-4">
            <div class="input-style-1 mb-3">
                <label>Nombrado - Nombre completo</label>
                <input type="text" name="padrinoNombrado[nom_com_pad]"
                    value="{{ old('padrinoNombrado.nom_com_pad', $padrinoNombrado->nom_com_pad ?? '') }}">
            </div>
        </div>
        <div class="col-md-4">
            <div class="select-style-1 mb-3">
                <label>Género</label>
                <div class="select-position">
                    <select name="padrinoNombrado[genero_pad]">
                        <option value="M" @selected(($padrinoNombrado->genero_pad ?? '') == 'M')>Masculino</option>
                        <option value="F" @selected(($padrinoNombrado->genero_pad ?? '') == 'F')>Femenino</option>
                    </select>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="input-style-1 mb-3">
                <label>Carnet</label>
                <input type="text" name="padrinoNombrado[carnet_pad]"
                    value="{{ old('padrinoNombrado.carnet_pad', $padrinoNombrado->carnet_pad ?? '') }}">
            </div>
        </div>
    </div>

    {{-- Segunda fila: Padrino Acompañante --}}
    <div class="row">
        <div class="col-md-4">
            <div class="input-style-1 mb-3">
                <label>Acompañante - Nombre completo</label>
                <input type="text" name="padrinoAcompanante[nom_com_pad]"
                    value="{{ old('padrinoAcompanante.nom_com_pad', $padrinoAcompanante->nom_com_pad ?? '') }}">
            </div>
        </div>
        <div class="col-md-4">
            <div class="select-style-1 mb-3">
                <label>Género</label>
                <div class="select-position">
                    <select name="padrinoAcompanante[genero_pad]">
                        <option value="F" @selected(($padrinoAcompanante->genero_pad ?? '') == 'F')>Femenino</option>
                        <option value="M" @selected(($padrinoAcompanante->genero_pad ?? '') == 'M')>Masculino</option>
                    </select>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="input-style-1 mb-3">
                <label>Carnet</label>
                <input type="text" name="padrinoAcompanante[carnet_pad]"
                    value="{{ old('padrinoAcompanante.carnet_pad', $padrinoAcompanante->carnet_pad ?? '') }}">
            </div>
        </div>
    </div>

    <h5 class="mt-1">Sacerdotes</h5>
    <div class="row">
        <div class="col-md-6">
            <div class="select-style-1 mb-3">
                <label>Presbítero que celebra</label>
                <div class="select-position">
                    <select name="sacerdote_celebra" id="select-celebra">
                        <option value="">Seleccione</option>
                        @foreach ($sacerdotes as $sacerdote)
                            <option value="{{ $sacerdote->id }}"
                                @selected($sacerdote->id == $sacerdoteCelebranteId)>
                                {{ $sacerdote->miembro->nom_mie }} {{ $sacerdote->miembro->ape_pat_mie }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="select-style-1 mb-3">
                <label>Sacerdote que certifica</label>
                <div class="select-position">
                    <select name="sacerdote_certifica" id="select-certifica">
                        <option value="">Seleccione</option>
                        @foreach ($sacerdotes as $sacerdote)
                            <option value="{{ $sacerdote->id }}"
                                @selected($sacerdote->id == $sacerdoteCertificadorId)>
                                {{ $sacerdote->miembro->nom_mie }} {{ $sacerdote->miembro->ape_pat_mie }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>

    <h5 class="mt-1">Datos del Libro</h5>
    <div class="row">
        <div class="col-md-4">
            <div class="input-style-1 mb-3">
                <label>Libro</label>
                <input type="number" name="num_lib_lib" value="{{ old('num_lib_lib', $sacramento->libro->num_lib_lib ?? '') }}">
            </div>
        </div>
        <div class="col-md-4">
            <div class="input-style-1 mb-3">
                <label>Página</label>
                <input type="number" name="num_pag_lib" value="{{ old('num_pag_lib', $sacramento->libro->num_pag_lib ?? '') }}">
            </div>
        </div>
        <div class="col-md-4">
            <div class="input-style-1 mb-3">
                <label>Partida</label>
                <input type="number" name="num_par_lib" value="{{ old('num_par_lib', $sacramento->libro->num_par_lib ?? '') }}">
            </div>
        </div>
    </div>

    <button type="submit" class="btn btn-primary mt-3">
        {{ $buttonText }}
    </button>
    <a href="{{ route('bautizos.index') }}" class="btn btn-secondary mt-3">
        Volver Atrás
    </a>
</form>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const parroquiaSelect = document.getElementById('select-parroquia');
    const celebraSelect = document.getElementById('select-celebra');
    const certificaSelect = document.getElementById('select-certifica');

    parroquiaSelect.addEventListener('change', function () {
        const parroquiaId = this.value;

        celebraSelect.innerHTML = '<option value="">Cargando...</option>';
        certificaSelect.innerHTML = '<option value="">Cargando...</option>';

        fetch(`/sacerdotes-por-parroquia/${parroquiaId}`)
    .then(response => {
        if (!response.ok) throw new Error('Error en la petición');
        return response.json();
    })
    .then(data => {
        celebraSelect.innerHTML = '<option value="">Seleccione</option>';
        certificaSelect.innerHTML = '<option value="">Seleccione</option>';

        data.forEach(user => {
            const miembro = user.miembro;
            const label = miembro ? `${miembro.nom_mie} ${miembro.ape_pat_mie}` : 'Sin nombre';
            const option = `<option value="${user.id}">${label}</option>`;
            celebraSelect.innerHTML += option;
            certificaSelect.innerHTML += option;
        });
    })
    .catch(err => {
        console.error(err);
        celebraSelect.innerHTML = '<option>Error al cargar</option>';
        certificaSelect.innerHTML = '<option>Error al cargar</option>';
    });

    });
});
</script>

    