@extends('layouts.app')
@section('content')
<div class="container">
    <h3>Documentos para {{ ucfirst($tipo) }}</h3>

    @if(session('error')) 
        <div class="alert alert-danger">{{ session('error') }}</div> 
    @endif
    {{-- Formulario para agregar más códigos --}}
    <form method="POST" action="{{ route('fiel.documentos.vincular') }}" class="mb-4">
        @csrf
        <input type="hidden" name="tipo" value="{{ $tipo }}">
        <div class="row g-2 align-items-center">
            <div class="col-md-10">
                <input type="text" name="codigo" class="form-control" placeholder="Ej: DOC-123ABC" required>
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary w-100">Vincular Documentos</button>
            </div>
        </div>
    </form>

    @foreach($sacramentosAgrupados as $sacramento)
        <h4 class="mt-5">Sacramento de: <strong>{{ $sacramento['nombre'] }}</strong></h4>
        <div class="row">
            @foreach($sacramento['documentos'] as $doc)
                <div class="col-md-3 text-center mb-4">
    <div class="dropzone-wrapper position-relative">
        <form method="POST" action="{{ route('fiel.documentos.actualizar', $doc->id) }}" enctype="multipart/form-data" class="upload-form" data-id="{{ $doc->id }}">
            @csrf
            @php
                $estado = strtolower($doc->estado);
                $claseEstado = match($estado) {
                    'aprobado' => 'uploaded',
                    'recibido' => 'recibido',
                    'rechazado' => 'rechazado',
                    default => 'pendiente'
                };
                $icono = match($estado) {
                    'recibido' => 'bi-clock',
                    'rechazado' => 'bi-x-circle',
                    default => 'bi-check-circle-fill'
                };
                $mensajeEstado = match($estado) {
                    'recibido' => 'Documento subido',
                    'rechazado' => 'Documento rechazado',
                    default => 'Documento aprobado'
                };
            @endphp

            @if($doc->url_doc)
                <button type="button" class="eliminar-btn position-absolute" style="top: 8px; right: 8px;"
                    onclick="eliminarDocumento({{ $doc->id }})">
                    <i class="bi bi-x-lg"></i>
                </button>
            @endif

            <div class="dropzone {{ $claseEstado }}" id="dropzone-{{ $doc->id }}">
                @if($doc->url_doc)
                    <i class="bi {{ $icono }} dropzone-icon {{ $estado }}"></i>
                    <div class="{{ $estado === 'recibido' ? 'text-primary' : ($estado === 'rechazado' ? 'text-danger' : 'text-success') }}">
                        {{ $mensajeEstado }}
                    </div>
                    <a href="{{ asset('storage/' . $doc->url_doc) }}" target="_blank" class="btn-verpdf {{ $estado }}">
                        Ver PDF
                    </a>
                @else
                    <i class="bi bi-cloud-arrow-up dropzone-icon"></i>
                    <div>Arrastra o haz clic para subir PDF</div>
                    <input type="file" name="url_doc" class="file-input" accept="application/pdf">
                @endif
            </div>
        </form>
    </div>

    <div class="estado-info mt-2">
        <strong>{{ $doc->nom_doc }}</strong><br>
        @php
            $claseEstado = match($estado) {
                'aprobado' => 'success-btn',
                'rechazado' => 'close-btn',
                'recibido' => 'recibido-btn',
                default => 'btn-secondary'
            };
        @endphp
        @if($doc->observaciones)
            <div class="mt-2 text-sm text-muted fst-italic">
                <strong>Nota:</strong> {{ $doc->observaciones }}
            </div>
        @endif

        <span class="status-btn {{ $claseEstado }}">
            {{ ucfirst($estado) }}
        </span>
        Fecha: {{ \Carbon\Carbon::now()->format('d/m/Y') }}
    </div>
</div>

            @endforeach
        </div>
    @endforeach
</div>
@include('components.styles.fieldoc')

<script>
document.addEventListener('DOMContentLoaded', () => {
    const dropzones = document.querySelectorAll('.dropzone');

    dropzones.forEach(dropzone => {
        const form = dropzone.closest('form');
        const input = dropzone.querySelector('input[type="file"]');

        if (input) {
            input.addEventListener('change', () => {
                if (input.files.length > 0) {
                    form.submit();
                }
            });
        }

        dropzone.addEventListener('dragover', e => {
            e.preventDefault();
            dropzone.style.borderColor = '#007bff';
            dropzone.style.backgroundColor = '#e8f0ff';
        });

        dropzone.addEventListener('dragleave', e => {
            e.preventDefault();
            dropzone.style.borderColor = '#ccc';
            dropzone.style.backgroundColor = '';
        });

        dropzone.addEventListener('drop', e => {
            e.preventDefault();
            dropzone.style.borderColor = '#ccc';
            dropzone.style.backgroundColor = '';

            const files = e.dataTransfer.files;
            if (files.length > 0) {
                input.files = files;
                input.dispatchEvent(new Event('change'));
            }
        });
    });
});

function eliminarDocumento(id) {
    if (confirm("¿Eliminar este documento?")) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/fiel/documentos/${id}/eliminar`;

        const csrf = document.createElement('input');
        csrf.type = 'hidden';
        csrf.name = '_token';
        csrf.value = '{{ csrf_token() }}';

        const method = document.createElement('input');
        method.type = 'hidden';
        method.name = '_method';
        method.value = 'DELETE';

        form.appendChild(csrf);
        form.appendChild(method);
        document.body.appendChild(form);
        form.submit();
    }
}
</script>

<style>
.eliminar-btn {
    background: transparent;
    border: none;
    font-size: 18px;
    color: red;
    z-index: 10;
}
</style>


@endsection
