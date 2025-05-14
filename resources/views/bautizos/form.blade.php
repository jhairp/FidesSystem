<form method="POST" action="{{ $action }}">
    @csrf
    @if($method === 'PUT')
        @method('PUT')
    @endif

    <div class="row">
        <div class="col-md-6">
            <div class="select-style-2">
                <label>Persona</label>
                <div class="select-position">
                    <select name="id_per_1" required>
                        @foreach ($personas as $persona)
                            <option value="{{ $persona->id }}" @selected(isset($sacramento) && $sacramento->id_per_1 == $persona->id)>
                                {{ $persona->nom_per }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="select-style-2">
                <label>Parroquia</label>
                <div class="select-position">
                    <select name="id_par_2" required>
                        @foreach ($parroquias as $parroquia)
                            <option value="{{ $parroquia->id }}" @selected(isset($sacramento) && $sacramento->id_par_2 == $parroquia->id)>
                                {{ $parroquia->nom_par }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>

    <div class="input-style-2 ">
        <label>Fecha del Sacramento</label>
        <input type="date" name="fecha_sac" value="{{ old('fecha_sac', $sacramento->fecha_sac ?? '') }}" required>
    </div>

    <h5 class="mt-4 mb-3">Padrinos</h5>

    {{-- Primera fila: Padrino Nombrado --}}
    <div class="row">
        <div class="col-md-4">
            <div class="input-style-1">
                <label>Nombrado - Nombre completo</label>
                <input type="text" name="padrinoNombrado[nom_com_pad]"
                    value="{{ old('padrinoNombrado.nom_com_pad', $padrinoNombrado->nom_com_pad ?? '') }}">
            </div>
        </div>
        <div class="col-md-4">
            <div class="select-style-2">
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
            <div class="input-style-1">
                <label>Carnet</label>
                <input type="text" name="padrinoNombrado[carnet_pad]"
                    value="{{ old('padrinoNombrado.carnet_pad', $padrinoNombrado->carnet_pad ?? '') }}">
            </div>
        </div>
    </div>

    {{-- Segunda fila: Padrino Acompañante --}}
    <div class="row mt-3">
        <div class="col-md-4">
            <div class="input-style-1">
                <label>Acompañante - Nombre completo</label>
                <input type="text" name="padrinoAcompanante[nom_com_pad]"
                    value="{{ old('padrinoAcompanante.nom_com_pad', $padrinoAcompanante->nom_com_pad ?? '') }}">
            </div>
        </div>
        <div class="col-md-4">
            <div class="select-style-2">
                <label>Género</label>
                <div class="select-position">
                    <select name="padrinoAcompanante[genero_pad]">
                        <option value="M" @selected(($padrinoAcompanante->genero_pad ?? '') == 'M')>Masculino</option>
                        <option value="F" @selected(($padrinoAcompanante->genero_pad ?? '') == 'F')>Femenino</option>
                    </select>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="input-style-1">
                <label>Carnet</label>
                <input type="text" name="padrinoAcompanante[carnet_pad]"
                    value="{{ old('padrinoAcompanante.carnet_pad', $padrinoAcompanante->carnet_pad ?? '') }}">
            </div>
        </div>
    </div>

    <h5 class="mt-4 mb-2">Sacerdotes</h5>
    <div class="row">
        <div class="col-md-6">
            <div class="select-style-2">
                <label>Presbítero que celebra</label>
                <div class="select-position">
                    <select name="sacerdote_celebra" required> <!-- name debe coincidir -->
                        @foreach($sacerdotes as $sacerdote)
                            <option value="{{ $sacerdote->id }}" {{ isset($sacerdoteCertificadorId) && $sacerdote->id == $sacerdoteCertificadorId ? 'selected' : '' }}>
                                {{ $sacerdote->miembro->nom_mie }} {{ $sacerdote->miembro->ape_pat_mie }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="select-style-2">
                <label>Sacerdote que certifica</label>
                <div class="select-position">
                    <select name="sacerdote_certifica" required>
                        @foreach($sacerdotes as $sacerdote)
                            <option value="{{ $sacerdote->id }}" {{ isset($sacerdoteCertificadorId) && $sacerdote->id == $sacerdoteCertificadorId ? 'selected' : '' }}>
                                {{ $sacerdote->miembro->nom_mie }} {{ $sacerdote->miembro->ape_pat_mie }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>

    <h5 class="mt-4 mb-2">Datos del Libro</h5>
    <div class="row">
        <div class="col-md-4">
            <div class="input-style-1">
                <label>Número de Libro</label>
                <input type="number" name="num_lib_lib" value="{{ old('num_lib_lib', $sacramento->libro->num_lib_lib ?? '') }}" required>
            </div>
        </div>
        <div class="col-md-4">
            <div class="input-style-1">
                <label>Página</label>
                <input type="number" name="num_pag_lib" value="{{ old('num_pag_lib', $sacramento->libro->num_pag_lib ?? '') }}" required>
            </div>
        </div>
        <div class="col-md-4">
            <div class="input-style-1">
                <label>Número de Partida</label>
                <input type="number" name="num_par_lib" value="{{ old('num_par_lib', $sacramento->libro->num_par_lib ?? '') }}" required>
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
    