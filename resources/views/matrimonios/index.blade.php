@php use Carbon\Carbon; @endphp
@extends('layouts.app')

@section('content')
@include('components.styles.bautizos')
<link rel="stylesheet" href="https://cdn.lineicons.com/3.0/lineicons.css">

<x-encabezado-modulo 
    titulo="Matrimonio" 
    :breadcrumb="[
        ['label' => 'Matrimonios']
    ]" 
/>

<x-card-formulario>
    <x-card-header 
        titulo="Lista de Matrimonios" 
        ruta="{{ route('matrimonios.create') }}" 
        texto-boton="Nuevo Matrimonio"
    >
        <button class="btn btn-secondary btn-icon-center" title="Ver Reporte PDF"
            data-bs-toggle="modal" data-bs-target="#reporteModal" onclick="generarReportePDF()">
            <i class="lni lni-printer"></i>
        </button>
    </x-card-header>
    <div class="row mb-3 gx-2 align-items-end">
    {{-- Filtro general por nombre de persona --}}
    <div class="col-md-3">
        <input type="text" id="personaFiltro" class="form-control" placeholder="Buscar esposo/a...">
    </div>

    {{-- Parroquia como select --}}
    <div class="col-md-3">
        <select id="parroquiaFiltro" class="form-control">
            <option value="">-- Capilla --</option>
            @foreach ($matrimonios->pluck('parroquia.nom_par')->unique() as $parroquia)
                <option value="{{ strtolower($parroquia) }}">{{ $parroquia }}</option>
            @endforeach
        </select>
    </div>

    {{-- Edad combinada de esposos --}}
    <div class="col-md-2">
        <select id="edadFiltro" class="form-control">
            <option value="">-- Edad (esposo/a) --</option>
            <option value="0-5">0 - 5 años</option>
            <option value="6-12">6 - 12 años</option>
            <option value="13-17">13 - 17 años</option>
            <option value="18-30">18 - 30 años</option>
            <option value="31-60">31 - 60 años</option>
            <option value="60+">60+ años</option>
        </select>
    </div>

    {{-- Fechas --}}
    <div class="col-md-2">
        <input type="date" id="fechaInicio" class="form-control" placeholder="Desde">
    </div>
    <div class="col-md-2">
        <input type="date" id="fechaFin" class="form-control" placeholder="Hasta">
    </div>
</div>

    <div class="table-responsive">
        <table class="table mt-3">
            <thead>
                <tr>
                    <th><h6 class="text-sm text-medium">Esposo</h6></th>
                    <th><h6 class="text-sm text-medium">Esposa</h6></th>
                    <th class="text-center"><h6 class="text-sm text-medium">Fecha</h6></th>
                    <th><h6 class="text-sm text-medium">Lugar</h6></th>
                    <th class="text-center"><h6 class="text-sm text-medium">Libro</h6></th>
                    <th class="text-center"><h6 class="text-sm text-medium">Partida</h6></th>
                    <th class="text-center"><h6 class="text-sm text-medium">Acciones</h6></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($matrimonios as $mat)
                    @php $det = $mat->detMats->first(); @endphp
                    <tr
    data-id="{{ $mat->id }}"
    data-fecha="{{ $mat->fecha_sac }}"
    data-esposo="{{ strtolower($det?->esposo?->nom_per . ' ' . $det?->esposo?->ap_pat_per) }}"
    data-esposa="{{ strtolower($det?->esposa?->nom_per . ' ' . $det?->esposa?->ap_pat_per) }}"
    data-parroquia="{{ strtolower($mat->parroquia->nom_par ?? '') }}"
    data-fecha-nac-esposo="{{ optional($det?->esposo)->fecha_nac_per ? \Carbon\Carbon::parse($det->esposo->fecha_nac_per)->format('Y-m-d') : null }}"
    data-fecha-nac-esposa="{{ optional($det?->esposa)->fecha_nac_per ? \Carbon\Carbon::parse($det->esposa->fecha_nac_per)->format('Y-m-d') : null }}"
>

                        <td><p class="text-sm mb-0">{{ $det?->esposo?->nom_per ?? '—' }}</p></td>
                        <td><p class="text-sm mb-0">{{ $det?->esposa?->nom_per ?? '—' }}</p></td>
                        <td class="text-center">
                            <p class="text-sm mb-0">
                                {{ Carbon::parse($mat->fecha_sac)->locale('es')->translatedFormat('d \d\e F \d\e Y') }}
                            </p>
                        </td>
                        <td><p class="text-sm mb-0">{{ $det?->lug_mat_civ_dma ?? '—' }}</p></td>
                        <td class="text-center"><p class="text-sm mb-0">{{ $det?->lib_mat_civ_dma ?? '—' }}</p></td>
                        <td class="text-center"><p class="text-sm mb-0">{{ $det?->par_mat_civ_dma ?? '—' }}</p></td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center align-items-center gap-3">
                                {{-- Botón Nota --}}
                                <button 
                                    class="btn p-0 border-0 bg-transparent open-nota-modal" 
                                    data-sacramento="{{ $mat->id }}" 
                                    style="font-size: 20px; color: #845EC2;" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#notaModal"
                                    title="Ver notas">
                                    <i class="lni lni-comments-alt"></i>
                                </button>
                                {{-- Botón Documentos --}}
                                <a hidden href="{{ route('documentos.porSacramento', $mat->id) }}"
                                class="btn p-0 border-0 bg-transparent"
                                style="font-size: 20px; color: #007bff;">
                                    <i class="lni lni-folder"></i>
                                </a>
                                <!-- Botón PDF -->
                                <button 
                                    class="btn p-0 border-0 bg-transparent view-pdf-btn" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#pdfModal" 
                                    data-url="{{ route('matrimonios.certificado', $mat->id) }}"
                                    style="font-size: 20px; color: #6c757d;">
                                    <i class="lni lni-printer"></i>
                                </button>
                                <a href="{{ route('matrimonios.edit', $mat->id) }}" class="btn p-0 border-0 bg-transparent" style="font-size: 20px; color: #F4A100;">
                                    <i class="lni lni-pencil"></i>
                                </a>
                                {{-- Agrega aquí los botones de PDF, documentos o notas si es necesario --}}
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-card-formulario>

@include('matrimonios.scripts.filtros')
@include('matrimonios.scripts.nota_modal')
@include('matrimonios.scripts.pdf_modal')
@include('matrimonios.scripts.reporte_modal')

@endsection
