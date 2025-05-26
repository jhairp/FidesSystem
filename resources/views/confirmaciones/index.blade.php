@php use Carbon\Carbon; @endphp
@extends('layouts.app')

@section('content')
@include('components.styles.bautizos')
<link rel="stylesheet" href="https://cdn.lineicons.com/3.0/lineicons.css">

<x-encabezado-modulo 
    titulo="Confirmacion" 
    :breadcrumb="[
        ['label' => 'Confirmacion']
    ]" 
/>

<x-card-formulario>
    <x-card-header 
        titulo="Lista de Confirmacion" 
        ruta="{{ route('confirmaciones.create') }}" 
        texto-boton="Nueva Confirmacion"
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
                Mostrar solo capillas con más confirmaciones
            </label>
        </div>
    </div>
    <!-- End Title -->
    <div class="table-responsive">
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
                            Capilla <i class="lni lni-arrows-vertical"></i>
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
                                {{-- Botón Nota --}}
                            <button 
                                class="btn p-0 border-0 bg-transparent open-nota-modal" 
                                data-sacramento="{{ $s->id }}" 
                                style="font-size: 20px; color: #845EC2;" 
                                data-bs-toggle="modal" 
                                data-bs-target="#notaModal"
                                title="Ver notas">
                                <i class="lni lni-comments-alt"></i>
                            </button>

                                {{-- Botón PDF --}}
                                <button 
                                    class="btn p-0 border-0 bg-transparent view-pdf-btn" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#pdfModal" 
                                    data-url="{{ route('confirmaciones.certificado', $s->id) }}"
                                    style="font-size: 20px; color: #6c757d;">
                                    <i class="lni lni-printer"></i>
                                </button>
                                {{-- Botón Editar --}}
                                <a href="{{ route('confirmaciones.edit', $s->id) }}"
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
@include('confirmaciones.scripts.filtros')
@include('confirmaciones.scripts.nota_modal')
@include('confirmaciones.scripts.pdf_modal')
@include('confirmaciones.scripts.reporte_modal')
@endsection
