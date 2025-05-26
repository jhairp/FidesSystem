@extends('layouts.app')

@section('content')

<x-encabezado-modulo 
    titulo="Subir Documento" 
    :breadcrumb="[
        ['label' => ucfirst($tipo), 'url' => url('/' . $tipoRuta)],
        ['label' => 'Documentos', 'url' => route('documentos.porSacramento', $documento->id_sacramento)],
        ['label' => 'Subir Documento']
    ]"
/>

<x-card-formulario>
    <form action="{{ route('documentos.update', $documento->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- Nombre del documento --}}
        <div class="mb-3">
            <label class="form-label fw-bold">Documento requerido:</label>
            <input type="text" class="form-control" value="{{ $documento->nom_doc }}" disabled>
        </div>

        {{-- Mostrar archivo si ya existe --}}
        
        @if($documento->url_doc)
            <div class="mb-3 position-relative">
                {{-- FORMULARIO SEPARADO PARA BORRAR EL ARCHIVO --}}
                <form id="formEliminarArchivo" action="{{ route('documentos.eliminarArchivo', $documento->id) }}" method="POST" style="display: none;">
                    @csrf
                    @method('DELETE')
                </form>

                {{-- BOTÓN QUE ENVÍA EL FORMULARIO --}}
                <button type="button" class="btn btn-sm btn-danger position-absolute"
                        style="right: 0; top: -10px; z-index: 10;"
                        onclick="if(confirm('¿Deseas eliminar este archivo PDF?')) document.getElementById('formEliminarArchivo').submit();">
                    ✕
                </button>

                <label class="form-label">Documento actual:</label>
                <div class="d-flex flex-column align-items-center p-2 bg-white shadow-sm rounded border"
                    style="max-width: 500px; margin: auto;">
                    <iframe 
                        src="{{ asset('storage/' . $documento->url_doc) }}#toolbar=0&navpanes=0&scrollbar=0" 
                        style="width: 100%; height: 320px; border: none; pointer-events: none;">
                    </iframe>
                    <a href="{{ asset('storage/' . $documento->url_doc) }}" 
                    class="btn btn-outline-primary btn-sm mt-2" 
                    target="_blank">
                        Abrir en nueva pestaña
                    </a>
                </div>
            </div>
        @else
            {{-- Campo de carga solo si NO hay archivo --}}
            <div class="mb-3">
                <label for="url_doc" class="form-label">Seleccionar archivo PDF:</label>
                <input type="file" name="url_doc" id="url_doc" class="form-control" accept="application/pdf" required>
                @error('url_doc')
                    <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
            </div>
        @endif

        {{-- Estado --}}
        <div class="mb-3">
            <label class="form-label">Estado:</label>
            <span class="badge bg-{{ 
                $documento->estado === 'pendiente' ? 'warning text-dark' :
                ($documento->estado === 'recibido' ? 'primary' :
                ($documento->estado === 'aprobado' ? 'success' : 'danger'))
            }}">
                {{ ucfirst($documento->estado) }}
            </span>
        </div>

        {{-- Observaciones --}}
        <div class="mb-3">
            <label class="form-label">Observaciones:</label>
            <textarea name="observaciones" class="form-control" rows="2">{{ $documento->observaciones }}</textarea>
        </div>

        {{-- Usuarios relacionados --}}
        <div class="mb-3">
            <label class="form-label">Registrado por:</label>
            <p class="text-sm text-muted">{{ $documento->creador?->correo_usu ?? '—' }}</p>
            <label class="form-label">Asignado a:</label>
            <p class="text-sm text-muted">{{ $documento->asignado?->correo_usu ?? '—' }}</p>
            <label class="form-label">Subido por:</label>
            <p class="text-sm text-muted">{{ $documento->subidoPor?->correo_usu ?? '—' }}</p>
        </div>

        {{-- Botón --}}
        <div class="text-end">
            <button type="submit" class="btn btn-primary">Guardar documento</button>
        </div>
    </form>
</x-card-formulario>

@endsection
