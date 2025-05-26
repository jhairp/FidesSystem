@extends('layouts.app')

@section('content')

@include('components.styles.estados')

<x-encabezado-modulo 
    titulo="Capillas" 
    :breadcrumb="[
        ['label' => 'Capillas']
    ]" 
/>

<x-card-formulario>
    
    @if(auth()->user()->id_rol_1 == 5)
        <div class="alert alert-info">
            Capillas asociadas a tu parroquia:
            <ul>
                @foreach(auth()->user()->miembro->parroquias as $parroquia)
                    <li>{{ $parroquia->capilla->nombre ?? 'Sin capilla' }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    
    <x-card-header 
        titulo="Lista de Capillas" 
        ruta="{{ route('parroquias.create') }}" 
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
            <input type="text" id="ciudadFiltro" class="form-control" placeholder="Buscar por ciudad...">
        </div>
        <div class="col-md-3">
            <select id="estadoFiltro" class="form-control">
                <option value="">-- Estado --</option>
                <option value="activo">Activo</option>
                <option value="inactivo">Inactivo</option>
            </select>
        </div>
        <div class="col-md-3">
            <input type="text" id="capillaFiltro" class="form-control" placeholder="Buscar por parroquia...">
        </div>
    </div>

    
    <!-- End Title -->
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
                            Teléfono <i class="lni lni-arrows-vertical"></i>
                        </h6>
                    </th>
                    <th class="min-width">
                        <h6 class="text-sm text-medium">
                            Capilla <i class="lni lni-arrows-vertical"></i>
                        </h6>
                    </th>
                    <th class="min-width">
                        <h6 class="text-sm text-medium">
                            Ciudad <i class="lni lni-arrows-vertical"></i>
                        </h6>
                    </th>
                    <th class="min-width">
                        <h6 class="text-sm text-medium">
                            Calle <i class="lni lni-arrows-vertical"></i>
                        </h6>
                    </th>
                    <th class="min-width">
                        <h6 class="text-sm text-medium">
                            Estado <i class="lni lni-arrows-vertical"></i>
                        </h6>
                    </th>
                    <th>
                        <h6 class="text-sm text-medium text-center">
                            Acciones
                        </h6>
                    </th>
                </tr>
            </thead>
            <tbody id="tablaParroquias">
                @foreach($parroquias as $parroquia)
                <tr data-id="{{ $parroquia->id }}">
                    <td>
                        <p class="text-sm">{{ $parroquia->nom_par }}</p>
                    </td>
                    <td>
                        <p class="text-sm">{{ $parroquia->telefono_par }}</p>
                    </td>
                    <td>
                        <p class="text-sm">{{ $parroquia->capilla->nombre ?? 'Sin asignar' }}</p>
                    </td>
                    <td>
                        <p class="text-sm">{{ $parroquia->ciudad_par }}</p>
                    </td>
                    <td>
                        <p class="text-sm">{{ $parroquia->calle_par }}</p>
                    </td>
                    <td>
                        <button
                            class="status-btn toggle-estado {{ $parroquia->estado_par === 'activo' ? 'success-btn' : 'close-btn' }}"
                            data-id="{{ $parroquia->id }}">
                            {{ ucfirst($parroquia->estado_par) }}
                        </button>
                    </td>
                    <td class="align-middle">
                        <div class="d-flex justify-content-center align-items-center gap-3" style="height: 100%;">
                            <a href="{{ route('parroquias.asignar.miembros', $parroquia->id) }}"
                            class="p-0 border-0 bg-transparent"
                            style="font-size: 20px; color: #2F80ED;"
                            title="Asignar Sacerdotes">
                                <i class="lni lni-users"></i>
                            </a>
                            <a href="{{ route('parroquias.edit', $parroquia->id) }}"
                            class="p-0 border-0 bg-transparent"
                            style="font-size: 20px; color: #F4A100;"
                            title="Editar Parroquia">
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

@include('parroquias.scripts.filtros')
@include('parroquias.scripts.cambiarestado')
@include('parroquias.scripts.reporte_modal')

@endsection
