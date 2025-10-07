<form method="POST" action="{{ $action }}">
    @csrf
    @if($method === 'PUT')
        @method('PUT')
    @endif

    {{-- Personas involucradas --}}
    <h5 class="mt-2 mb-3">Personas</h5>
    <div class="row">
        <div class="col-md-6">
            <div class="select-style-1 mb-3">
                <label>Esposo</label>
                <div class="select-position">
                    <select name="id_per_1" required>
                        @foreach ($personas as $persona)
                            <option value="{{ $persona->id }}" @selected(isset($esposo) && $esposo->id == $persona->id)>
                                {{ $persona->nom_per }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="select-style-1 mb-3">
                <label>Esposa</label>
                <div class="select-position">
                    <select name="id_per_2" required>
                        @foreach ($personas as $persona)
                            <option value="{{ $persona->id }}" @selected(isset($esposa) && $esposa->id == $persona->id)>
                                {{ $persona->nom_per }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        {{-- Parroquia --}}
        <div class="col-md-4 select-style-1">
            <label>Capilla</label>
            <div class="select-position">
                <select name="id_par_2" required>
                    <option value="">Seleccione</option>
                    @foreach ($parroquias as $parroquia)
                        <option value="{{ $parroquia->id }}"
                            @selected(isset($sacramento) && $sacramento->id_par_2 == $parroquia->id)>
                            {{ $parroquia->nom_par }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        {{-- Fecha del matrimonio --}}
        <div class="col-md-4 input-style-1">
    <label>Fecha del Matrimonio</label>
    <input type="date" name="fec_mat_civ_dma"
        value="{{ old('fec_mat_civ_dma', $detMat->fec_mat_civ_dma ?? '') }}"
        max="{{ date('Y-m-d') }}" required>
</div>


        {{-- Lugar --}}
        <div class="col-md-4 input-style-1">
            <label>Lugar del Matrimonio</label>
            <input type="text" name="lug_mat_civ_dma" value="{{ old('lug_mat_civ_dma', $detMat->lug_mat_civ_dma ?? '') }}" required>
        </div>
    </div>
    {{-- Datos del Acta --}}
    <h5 class="mb-2">Datos del Acta</h5>
    <div class="row">
        <div class="col-md-4">
            <div class="input-style-1">
                <label>Número de Libro</label>
                <input type="text" name="lib_mat_civ_dma"
                    value="{{ old('lib_mat_civ_dma', $detMat->lib_mat_civ_dma ?? '') }}" required>
            </div>
        </div>
        <div class="col-md-4">
            <div class="input-style-1">
                <label>Número de Partida</label>
                <input type="text" name="par_mat_civ_dma"
                    value="{{ old('par_mat_civ_dma', $detMat->par_mat_civ_dma ?? '') }}" required>
            </div>
        </div>
        <div class="col-md-4">
            <div class="input-style-1">
                <label>Registro</label>
                <input type="text" name="reg_mat_civ_dma"
                    value="{{ old('reg_mat_civ_dma', $detMat->reg_mat_civ_dma ?? '') }}" required>
            </div>
        </div>
    </div>

    {{-- Testigos --}}
    <h5 class="mb-2">Testigos</h5>
    <div class="row">
        <div class="col-md-6">
            <div class="input-style-1">
                <label>Nombre del Testigo 1</label>
                <input type="text" name="nom_test_1_dma" value="{{ old('nom_test_1_dma', $detMat->nom_test_1_dma ?? '') }}">
            </div>
        </div>
        <div class="col-md-6">
            <div class="input-style-1">
                <label>Nombre del Testigo 2</label>
                <input type="text" name="nom_test_2_dma" value="{{ old('nom_test_2_dma', $detMat->nom_test_2_dma ?? '') }}">
            </div>
        </div>
    </div>

    {{-- Padrinos --}}
    <h5 class="mb-3">Padrinos</h5>

    {{-- Padrino Nombrado --}}
    <div class="row">
        <div class="col-md-4">
            <div class="input-style-1">
                <label>Nombrado - Nombre completo</label>
                <input type="text" name="padrinoNombrado[nom_com_pad]"
                       value="{{ old('padrinoNombrado.nom_com_pad', $padrinoNombrado->nom_com_pad ?? '') }}">
            </div>
        </div>
        <div class="col-md-4">
            <div class="select-style-1">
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

    {{-- Padrino Acompañante --}}
    <div class="row">
        <div class="col-md-4">
            <div class="input-style-1">
                <label>Acompañante - Nombre completo</label>
                <input type="text" name="padrinoAcompanante[nom_com_pad]"
                       value="{{ old('padrinoAcompanante.nom_com_pad', $padrinoAcompanante->nom_com_pad ?? '') }}">
            </div>
        </div>
        <div class="col-md-4">
            <div class="select-style-1">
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
            <div class="input-style-1">
                <label>Carnet</label>
                <input type="text" name="padrinoAcompanante[carnet_pad]"
                       value="{{ old('padrinoAcompanante.carnet_pad', $padrinoAcompanante->carnet_pad ?? '') }}">
            </div>
        </div>
    </div>

    {{-- Sacerdotes --}}
    <h5 class="mb-2">Sacerdotes</h5>
    <div class="row">
        <div class="col-md-6">
            <div class="select-style-1">
                <label>Presbítero que celebra</label>
                <div class="select-position">
                    <select name="sacerdote_celebra" required>
                        <option value="">Seleccione</option>
                        @foreach($sacerdotes as $sacerdote)
                            <option value="{{ $sacerdote->id }}" @selected(isset($sacerdoteCelebranteId) && $sacerdote->id == $sacerdoteCelebranteId)>
                                {{ $sacerdote->miembro->nom_mie }} {{ $sacerdote->miembro->ape_pat_mie }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="select-style-1">
                <label>Sacerdote que certifica</label>
                <div class="select-position">
                    <select name="sacerdote_certifica" required>
                        <option value="">Seleccione</option>
                        @foreach($sacerdotes as $sacerdote)
                            <option value="{{ $sacerdote->id }}" @selected(isset($sacerdoteCertificadorId) && $sacerdote->id == $sacerdoteCertificadorId)>
                                {{ $sacerdote->miembro->nom_mie }} {{ $sacerdote->miembro->ape_pat_mie }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>
    <h5 class="mb-2">Datos del Libro</h5>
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
                <label>Partida</label>
                <input type="number" name="num_par_lib" value="{{ old('num_par_lib', $sacramento->libro->num_par_lib ?? '') }}" required>
            </div>
        </div>
    </div>

    {{-- Botones --}}
    <button type="submit" class="btn btn-primary mt-4">{{ $buttonText }}</button>
    <a href="{{ route('matrimonios.index') }}" class="btn btn-secondary mt-4">Volver Atrás</a>
</form>
