@php use Carbon\Carbon; @endphp
@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="https://cdn.lineicons.com/3.0/lineicons.css">

@include('components.styles.bautizos')

<x-encabezado-modulo 
    titulo="Bautizo Pendiente" 
    :breadcrumb="[
        ['label' => 'Bautizo Pendiente']
    ]" 
/>

<x-card-formulario>
    <div class="mb-3">
    <button id="btnPendientes" class="btn btn-outline-primary me-2">Bautizos Pendientes</button>
    <button id="btnVencidos" class="btn btn-outline-danger">Bautizos Vencidos</button>
</div>

    <x-card-header 
        titulo="Lista de Bautizos" 
        ruta="{{ route('bautizo_pendiente.create') }}" 
        texto-boton="Nuevo Bautizo Pendiente"
    >
        <button class="btn btn-secondary btn-icon-center" title="Ver Reporte PDF"
            data-bs-toggle="modal" data-bs-target="#reporteModal" onclick="generarReportePDF()">
            <i class="lni lni-printer"></i>
        </button>
    </x-card-header>
    <div class="row mb-3 gx-2 align-items-end">
        <div class="col-md-3">
            <input type="text" id="usuarioFiltro" class="form-control" placeholder="Buscar persona...">
        </div>
        <div class="col-md-3">
            <select id="parroquiaFiltro" class="form-control">
                <option value="">-- Capilla --</option>
                @foreach ($sacramentos->pluck('parroquia.nom_par')->unique() as $parroquia)
                    <option value="{{ strtolower($parroquia) }}">{{ $parroquia }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select id="edadFiltro" class="form-control">
                <option value="">-- Edad --</option>
                <option value="0-5">0 - 5 años</option>
                <option value="6-12">6 - 12 años</option>
                <option value="13-17">13 - 17 años</option>
                <option value="18-30">18 - 30 años</option>
                <option value="31-60">31 - 60 años</option>
                <option value="60+">60+ años</option>
            </select>
        </div>
        <div class="col-md-2">
            <input type="date" id="fechaInicio" class="form-control" placeholder="Desde">
        </div>
        <div class="col-md-2">
            <input type="date" id="fechaFin" class="form-control" placeholder="Hasta">
        </div>
        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" id="checkboxTopParroquias">
            <label class="form-check-label" for="checkboxTopParroquias">
                Mostrar solo parroquias con más bautizos
            </label>
        </div>
    </div>
    
    <div id="tablaPendientes" class="table-responsive">
        <table class="table mt-3">
            <thead>
                <tr>
                    <th style="width: 200px;" class="sortable" data-column="persona">
                        <h6 class="text-sm text-medium">
                            Persona <i class="lni lni-arrows-vertical"></i>
                        </h6>
                    </th>
                    <th style="width: 230px;" class="sortable" data-column="parroquia">
                        <h6 class="text-sm text-medium">
                            Capilla<i class="lni lni-arrows-vertical"></i>
                        </h6>
                    </th>
                    <th style="width: 100px;" class="text-center sortable" data-column="libro">
                        <h6 class="text-sm text-medium">
                            Libro <i class="lni lni-arrows-vertical"></i>
                        </h6>
                    </th>
                    <th style="width: 100px;" class="text-center sortable" data-column="pagina">
                        <h6 class="text-sm text-medium">
                            Pagina <i class="lni lni-arrows-vertical"></i>
                        </h6>
                    </th>
                    <th style="width: 100px;" class="text-center sortable" data-column="partida">
                        <h6 class="text-sm text-medium">
                            Partida <i class="lni lni-arrows-vertical"></i>
                        </h6>
                    </th>
                    <th style="width: 180px;" class="text-center sortable" data-column="fecha">
                        <h6 class="text-sm text-medium">
                            Fecha <i class="lni lni-arrows-vertical"></i>
                        </h6>
                    </th>
                    <th style="width: 80px;">
                        <h6 class="text-sm text-medium text-center">
                            Acciones
                        </h6>
                    </th>
                </tr>
            </thead>
            
                <tbody>
                @foreach ($sacramentos as $s)
                <tr
                    data-id="{{ $s->id }}"
                    data-fecha="{{ $s->fecha_sac }}"
                    data-persona="{{ $s->persona->nom_per ?? 'Sin nombre' }}"
                    data-parroquia="{{ $s->parroquia->nom_par ?? 'Sin parroquia' }}"
                    data-libro="{{ $s->libro->num_lib_lib ?? 0 }}"
                    data-pagina="{{ $s->libro->num_pag_lib ?? 0 }}"
                    data-partida="{{ $s->libro->num_par_lib ?? 0 }}"
                    data-fecha-nac="{{ optional($s->persona)->fecha_nac_per ? 
                    \Carbon\Carbon::parse($s->persona->fecha_nac_per)->format('Y-m-d') : '1900-01-01' }}"
                >
                        <td><p class="text-sm mb-0">{{ $s->persona->nom_per ?? 'Sin persona'}}</p>
                        </td>
                        <td><p class="text-sm mb-0">{{ $s->parroquia->nom_par ?? 'Sin parroquia' }}</p></td>
                        <td class="text-center"><p class="text-sm mb-0">{{ $s->libro->num_lib_lib ?? '-' }}</p>
                        </td>
                        <td class="text-center"><p class="text-sm mb-0">{{ $s->libro->num_pag_lib ?? '-' }}</p>
                        </td>
                        <td class="text-center"><p class="text-sm mb-0">{{ $s->libro->num_par_lib ?? '-' }}</p>
                        </td>
                        <td class="text-center"><p class="text-sm mb-0">
                                {{ Carbon::parse($s->fecha_sac)->locale('es')->translatedFormat('d \d\e F \d\e Y') }}
                            </p>
                        </td>
                        <td class="align-middle">
                            <div class="d-flex justify-content-center ps-5 align-items-center gap-3" style="height: 100%;">
                                {{-- Botón Documentos --}}
                                <a href="{{ route('documentos.porSacramento', $s->id) }}"
                                class="btn p-0 border-0 bg-transparent"
                                style="font-size: 20px; color: #007bff;"> {{-- azul --}}
                                    <i class="lni lni-folder"></i>
                                </a>
                                {{-- Botón Editar --}}
                                <a href="{{ route('bautizo_pendiente.edit', $s->id) }}"
                                class="btn p-0 border-0 bg-transparent"
                                style="font-size: 20px; color: #F4A100;">
                                    <i class="lni lni-pencil"></i>
                                </a>
                            </div>
                        </td>

                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div id="tablaVencidos" class="table-responsive" style="display: none;">
    <table class="table mt-3">
        <thead>
            <tr>
                <th style="width: 200px;" class="sortable" data-column="persona">
                    <h6 class="text-sm text-medium">Persona <i class="lni lni-arrows-vertical"></i></h6>
                </th>
                <th style="width: 230px;" class="sortable" data-column="parroquia">
                    <h6 class="text-sm text-medium">Capilla <i class="lni lni-arrows-vertical"></i></h6>
                </th>
                <th class="text-center"><h6 class="text-sm text-medium">Libro</h6></th>
                <th class="text-center"><h6 class="text-sm text-medium">Página</h6></th>
                <th class="text-center"><h6 class="text-sm text-medium">Partida</h6></th>
                <th class="text-center"><h6 class="text-sm text-medium">Fecha</h6></th>
                <th class="text-center"><h6 class="text-sm text-medium">Acciones</h6></th>
            </tr>
        </thead>
        <tbody>
            @foreach ($bautizosVencidos as $s)
            <tr
                data-id="{{ $s->id }}"
                data-fecha="{{ $s->fecha_sac }}"
                data-persona="{{ $s->persona->nom_per ?? 'Sin nombre' }}"
                data-parroquia="{{ $s->parroquia->nom_par ?? 'Sin parroquia' }}"
                data-libro="{{ $s->libro->num_lib_lib ?? 0 }}"
                data-pagina="{{ $s->libro->num_pag_lib ?? 0 }}"
                data-partida="{{ $s->libro->num_par_lib ?? 0 }}"
                data-fecha-nac="{{ optional($s->persona)->fecha_nac_per ? \Carbon\Carbon::parse($s->persona->fecha_nac_per)->format('Y-m-d') : '1900-01-01' }}"
            >
                <td><p class="text-sm mb-0">{{ $s->persona->nom_per ?? 'Sin persona' }}</p></td>
                <td><p class="text-sm mb-0">{{ $s->parroquia->nom_par ?? 'Sin parroquia' }}</p></td>
                <td class="text-center"><p class="text-sm mb-0">{{ $s->libro->num_lib_lib ?? '-' }}</p></td>
                <td class="text-center"><p class="text-sm mb-0">{{ $s->libro->num_pag_lib ?? '-' }}</p></td>
                <td class="text-center"><p class="text-sm mb-0">{{ $s->libro->num_par_lib ?? '-' }}</p></td>
                <td class="text-center">
                    <p class="text-sm mb-0">{{ \Carbon\Carbon::parse($s->fecha_sac)->locale('es')->translatedFormat('d \d\e F \d\e Y') }}</p>
                </td>
                <td class="text-center">
                    <div class="d-flex justify-content-center gap-3">
                        <a href="{{ route('documentos.porSacramento', $s->id) }}"
                           class="btn p-0 border-0 bg-transparent"
                           style="font-size: 20px; color: #007bff;">
                            <i class="lni lni-folder"></i>
                        </a>
                        <a href="{{ route('bautizo_pendiente.edit', $s->id) }}"
                           class="btn p-0 border-0 bg-transparent"
                           style="font-size: 20px; color: #F4A100;">
                            <i class="lni lni-pencil"></i>
                        </a>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

</x-card-formulario>
@include('bautizo_pendiente.scripts.tabla_aleterna')
@include('bautizo_pendiente.scripts.filtros')
@include('bautizo_pendiente.scripts.reporte_modal')
@endsection
