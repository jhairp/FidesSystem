@extends('layouts.app')

@section('content')
    <h1>Registrar Bautizo</h1>
    <form method="POST" action="{{ route('bautizos.store') }}">
        @csrf
        <div class="mb-3">
            <label>Persona</label>
            <select name="id_per_1" class="form-control">
                @foreach ($personas as $persona)
                    <option value="{{ $persona->id }}">{{ $persona->nom_per }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Parroquia</label>
            <select name="id_par_2" class="form-control">
                @foreach ($parroquias as $parroquia)
                    <option value="{{ $parroquia->id }}">{{ $parroquia->nom_par }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Fecha de sacramento</label>
            <input type="date" name="fecha_sac" class="form-control">
        </div>

        <!-- Padrinos -->
        <h4>Padrinos</h4>
        <div id="padrinos-container">
            <div class="padrino mb-2">
                <input type="text" name="padrinos[0][nom_com_pad]" placeholder="Nombre completo" class="form-control mb-1">
                <input type="text" name="padrinos[0][carnet_pad]" placeholder="Carnet" class="form-control">
            </div>
        </div>

        <!-- Libro -->
        <h4>Libro</h4>
        <input type="number" name="num_lib_lib" placeholder="Número de Libro" class="form-control mb-1">
        <input type="number" name="num_pag_lib" placeholder="Página" class="form-control mb-1">
        <input type="number" name="num_par_lib" placeholder="Número de partida" class="form-control mb-3">

        <button class="btn btn-success">Guardar Bautizo</button>
    </form>
@endsection
