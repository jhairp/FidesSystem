@extends('layouts.app')

@section('content')

@include('components.styles.estados')

<x-encabezado-modulo 
    titulo="Usuarios" 
    :breadcrumb="[
        ['label' => 'Usuarios']
    ]" 
/>

<x-card-formulario>
    <x-card-header 
        titulo="Lista de Usuarios" 
        ruta="{{ route('usuarios.create') }}" 
        texto-boton="Nueva Parroquia"
    >
    <button class="btn btn-secondary btn-icon-center" title="Ver Reporte PDF"
        data-bs-toggle="modal" data-bs-target="#reporteModal" onclick="generarReportePDF()">
        <i class="lni lni-printer"></i>
    </button>

    </x-card-header>
    <div class="table-responsive">
        <div class="row mb-3 gx-2 align-items-end">
            <div class="col-md-3">
                <input type="text" id="nombreFiltro" class="form-control" placeholder="Buscar por nombre...">
            </div>
            <div class="col-md-3">
                <input type="text" id="correoFiltro" class="form-control" placeholder="Buscar por correo...">
            </div>
            <div class="col-md-3">
                <select id="estadoFiltro" class="form-control">
                    <option value="">-- Estado --</option>
                    <option value="activo">Activo</option>
                    <option value="inactivo">Inactivo</option>
                </select>
            </div>
            <div class="col-md-3">
                <select id="cargoFiltro" class="form-control">
                    <option value="">-- Cargo --</option>
                    @foreach ($roles as $rol)
                        <option value="{{ strtolower($rol->nom_rol) }}">{{ $rol->nom_rol }}</option>
                    @endforeach
                </select>    
            </div>
        </div>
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
                            Correo <i class="lni lni-arrows-vertical"></i>
                        </h6>
                    </th>
                    <th class="min-width">
                        <h6 class="text-sm text-medium">
                            Cargo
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
                @foreach($usuarios as $usuario)
                <tr
                    data-nombre="{{ strtolower($usuario->miembro->nom_mie ?? '') }}"
                    data-correo="{{ strtolower($usuario->correo_usu) }}"
                    data-estado="{{ strtolower($usuario->estado_usu) }}"
                    data-cargo="{{ strtolower($usuario->rol->nom_rol ?? '') }}"
                    data-id="{{ $usuario->id }}"
                >
                    <td>
                        <p class="text-sm">{{ $usuario->miembro->nom_mie ?? 'N/A' }}</p>
                    </td>
                    <td>
                        <p class="text-sm">{{ $usuario->correo_usu }}</p>
                    </td>
                    <td>
                        <p class="text-sm">{{ $usuario->rol->nom_rol ?? 'N/A' }}</p>
                    </td>
                    <td>
                        <button
                            class="status-btn toggle-estado {{ $usuario->estado_usu === 'activo' ? 'success-btn' : 'close-btn' }}"
                            data-id="{{ $usuario->id }}">
                            {{ ucfirst($usuario->estado_usu) }}
                        </button>
                    </td>
                    <td class="align-middle">
                        <div class="d-flex justify-content-center ps-5 align-items-center" style="height: 100%;">
                            <a href="{{ route('usuarios.edit', $usuario->id) }}"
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

@include('usuarios.scripts.cambiarestado')
@include('usuarios.scripts.filtros')
@include('usuarios.scripts.reporte_modal')

@endsection