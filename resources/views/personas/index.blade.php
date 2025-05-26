@php use Carbon\Carbon; @endphp
@extends('layouts.app')

@section('content')

@include('components.styles.estados')

<x-encabezado-modulo 
    titulo="Personas" 
    :breadcrumb="[
        ['label' => 'Personas']
    ]" 
/>

<x-card-formulario>
    
    <x-card-header 
        titulo="Lista de Personas" 
        ruta="{{ route('personas.create') }}" 
        texto-boton="Nueva Parroquia"
    >
        <button class="btn btn-secondary btn-icon-center" title="Ver Reporte PDF"
            data-bs-toggle="modal" data-bs-target="#reporteModal" onclick="generarReportePDF()">
            <i class="lni lni-printer"></i>
        </button>
    </x-card-header>
    <div class="row mb-3 gx-2 align-items-end">
        <div class="col-md-3">
            <input type="text" id="nombreFiltro" class="form-control" placeholder="Buscar por nombre...">
        </div>
        <div class="col-md-3">
            <input type="text" id="ciFiltro" class="form-control" placeholder="Buscar por CI...">
        </div>
        <div class="col-md-3">
            <select id="estadoFiltro" class="form-control">
                <option value="">-- Estado --</option>
                <option value="activo">Activo</option>
                <option value="inactivo">Inactivo</option>
            </select>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>
                        <h6 class="text-sm text-medium">
                            Nombre <i class="lni lni-arrows-vertical"></i>
                        </h6>
                    </th>
                    <th class="min-width">
                        <h6 class="text-sm text-medium">
                            Apellido Paterno <i class="lni lni-arrows-vertical"></i>
                        </h6>
                    </th>
                    <th class="min-width">
                        <h6 class="text-sm text-medium">
                            Apellido Materno <i class="lni lni-arrows-vertical"></i>
                        </h6>
                    </th>
                    <th class="min-width">
                        <h6 class="text-sm text-medium">
                            Fecha de Nacimiento <i class="lni lni-arrows-vertical"></i>
                        </h6>
                    </th>
                    <th class="min-width">
                        <h6 class="text-sm text-medium">
                            CI <i class="lni lni-arrows-vertical"></i>
                        </h6>
                    </th>
                    <th class="min-width">
                        <h6 class="text-sm text-medium">
                            Estado <i class="lni lni-arrows-vertical"></i>
                        </h6>
                    </th>
                    <th>
                        <h6 class="text-sm text-medium text-end">
                            Acciones
                        </h6>
                    </th>
                </tr>
            </thead>
            <tbody>
                @foreach($personas as $persona)
                <tr
                    data-nombre="{{ strtolower($persona->nom_per ?? '') }}"
                    data-ci="{{ strtolower($persona->carnet_per ?? '') }}"
                    data-estado="{{ strtolower($persona->estado_per ?? '') }}"
                    data-id="{{ $persona->id }}"
                >
                    <td>
                        <p class="text-sm">{{ $persona->nom_per }}</p>
                    </td>
                    <td>
                        <p class="text-sm">{{ $persona->ap_pat_per }}</p>
                    </td>
                    <td>
                        <p class="text-sm">{{ $persona->ap_mat_per }}</p>
                    </td>
                    <td>
                        <p class="text-sm">
                            {{ Carbon::parse($persona->fecha_nac_per)->locale('es')->isoFormat('D [de] MMMM [de] YYYY') }}
                        </p>
                    </td>
                    <td>
                        <p class="text-sm">{{ $persona->carnet_per }}</p>
                    </td>
                    <td>
                        <button
                            class="status-btn toggle-estado {{ $persona->estado_per === 'activo' ? 'success-btn' : 'close-btn' }}"
                            data-id="{{ $persona->id }}">
                            {{ ucfirst($persona->estado_per) }}
                        </button>
                    </td>
                    <td class="align-middle">
                        <div class="d-flex justify-content-center ps-5 align-items-center" style="height: 100%;">
                            <a href="{{ route('personas.edit', $persona->id) }}"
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

@include('personas.scripts.cambiarestado')
@include('personas.scripts.reporte_modal')
@include('personas.scripts.filtros')
@endsection
