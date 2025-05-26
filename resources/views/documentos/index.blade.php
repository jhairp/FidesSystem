@extends('layouts.app')

@section('content')

@include('components.styles.estados')

<x-encabezado-modulo 
    titulo="Documentos" 
    :breadcrumb="[
        ['label' => ucfirst($tipo), 'url' => url('/' . $tipoRuta)],
        ['label' => 'Documentos']
    ]"
/>

<x-card-formulario>
    @if($documentos->count() > 0 && $documentos->first()->codigo)
        <div class="alert alert-primary mt-3" role="alert" style="font-size: 15px;">
            <strong>Código:</strong> {{ $documentos->first()->codigo }}
        </div>
    @endif

    <x-card-header 
        titulo="Lista de Documentos" 
    >
    </x-card-header>
    @if(session('success'))
        <div class="alert alert-success mb-3">
            {{ session('success') }}
        </div>
    @endif
    <div class="table-responsive">
        <table class="table mt-3">
            <thead>
                <tr>
                    <th>
                        <h6 class="text-sm text-medium">
                            Tipo <i class="lni lni-arrows-vertical"></i>
                        </h6>
                    </th>
                    <th><h6 class="text-sm text-medium">Creado por</h6></th>
                    <th><h6 class="text-sm text-medium">Asignado a</h6></th>
                    <th><h6 class="text-sm text-medium">Subido por</h6></th>
                    <th>
                        <h6 class="text-sm text-medium">
                            Estado <i class="lni lni-arrows-vertical"></i>
                        </h6>
                    </th>
                    <th style="width: 100px;">
                        <h6 class="text-sm text-medium">
                            Archivo <i class="lni lni-arrows-vertical"></i>
                        </h6>
                    </th>
                    <th>
                        <h6 class="text-sm text-center">
                            Acción 
                        </h6>
                    </th>
                </tr>
            </thead>
            <tbody>
                @forelse($documentos as $doc)
                <tr>
                    <td>
                        <p class="text-sm">{{ $doc->tipo_documento }}</p>
                    </td>
                    <td><p class="text-sm">{{ $doc->creador->correo_usu ?? '—' }}</p></td>
                    <td><p class="text-sm">{{ $doc->asignado->correo_usu ?? '—' }}</p></td>
                    <td><p class="text-sm">{{ $doc->subidoPor->correo_usu ?? '—' }}</p></td>
                    <td>
                        <button
                            class="status-btn toggle-estado
                                @if($doc->estado === 'aprobado') success-btn
                                @elseif($doc->estado === 'rechazado') close-btn
                                @elseif($doc->estado === 'recibido') recibido-btn
                                @else warning-btn @endif"
                            data-id="{{ $doc->id }}">
                            {{ ucfirst($doc->estado) }}
                        </button>
                    </td>
                    <td>
                        @if($doc->url_doc)
                            <button 
                                class="btn btn-link p-0 text-sm text-primary ver-pdf-modal" 
                                data-url="{{ asset('storage/' . $doc->url_doc) }}"
                                style="text-decoration: underline;">
                                Ver PDF
                            </button>
                        @else
                            <span class="text-sm">No subido</span>
                        @endif
                    </td>
                    <td class="align-middle">
                        <div class="d-flex justify-content-center ps-5 align-items-center" style="height: 100%;">
                            <a href="{{ route('documentos.edit', $doc->id) }}"
                            class="btn p-0 border-0 bg-transparent"
                            style="font-size: 20px; color: #F4A100;">
                                <i class="lni lni-pencil"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">No hay documentos para este sacramento.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-card-formulario>
@include('documentos.scripts.cambiarestado')
@include('documentos.scripts.modal_pdf')
@endsection