@extends('layouts.app')

@section('content')

<x-encabezado-modulo 
    titulo="Eventos" 
    :breadcrumb="[
        ['label' => 'Eventos']
    ]" 
/>

<x-card-formulario>
    <x-card-header 
    titulo="Lista de Eventos"
>
    <button class="btn btn-secondary btn-icon-center me-2" title="Generar PDF"
        data-bs-toggle="modal" data-bs-target="#reporteModal" onclick="generarReportePDF()">
        <i class="lni lni-printer"></i>
    </button>

    <a href="#" class="btn btn-primary btn-icon-center" title="Ver Intenciones">
        <i class="lni lni-bulb"></i>
    </a>
</x-card-header>


    <form id="filtro-form" method="GET" class="mb-4">
    <div class="row g-2">
        <div class="col-md-3">
            <label>Desde</label>
            <input type="date" name="fecha_inicio" id="fecha_inicio" class="form-control">
        </div>
        <div class="col-md-3">
            <label>Hasta</label>
            <input type="date" name="fecha_fin" id="fecha_fin" class="form-control">
        </div>
        <div class="col-md-2">
            <label>Solo Hoy</label><br>
            <input type="checkbox" name="solo_hoy" id="solo_hoy" class="form-check-input">
        </div>
        <div class="col-md-2">
            <label>Tipo de Evento</label>
            <select name="tipo_eve" id="tipo_eve" class="form-select">
                <option value="">Todos</option>
                @foreach($tipos as $tipo)
                    <option value="{{ $tipo }}">{{ ucfirst($tipo) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label>Estado</label>
            <select name="estado" id="estado" class="form-select">
                <option value="">Todos</option>
                @foreach($estados as $estado)
                    <option value="{{ $estado }}">{{ ucfirst($estado) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label>Código Comprobante</label>
            <input type="text" name="codigo" id="codigo" class="form-control" placeholder="Ej: CMP-XXXX">
        </div>
    </div>
</form>


    <div id="tabla-eventos" class="table-responsive">
    <table  class="table mt-3">
        <thead>
                <tr>
                    <th>
                        <h6 class="text-sm text-medium">
                            Correo Usuario <i class="lni lni-arrows-vertical"></i>
                        </h6>
                    </th>
                    <th>
                        <h6 class="text-sm text-medium">
                            Fecha <i class="lni lni-arrows-vertical"></i>
                        </h6>
                    </th>
                    <th>
                        <h6 class="text-sm text-medium">
                            Hora <i class="lni lni-arrows-vertical"></i>
                        </h6>
                    </th>
                    <th>
                        <h6 class="text-sm text-medium">
                            Tipo <i class="lni lni-arrows-vertical"></i>
                        </h6>
                    </th>
                    <th>
                        <h6 class="text-sm text-medium">
                            Estado <i class="lni lni-arrows-vertical"></i>
                        </h6>
                    </th>
                    <th>
                        <h6 class="text-sm text-medium">
                            Detalle <i class="lni lni-arrows-vertical"></i>
                        </h6>
                    </th>
                    <th><h6 class="text-sm text-medium">Código</h6></th>
                </tr>
            </thead>
        <tbody id="tablaEventos">
            @foreach($eventos as $evento)
                <tr data-id="{{ $evento->id }}">
                    <td>{{ $evento->usuario->correo_usu ?? '-' }}</td>
                    <td>{{ \Carbon\Carbon::parse($evento->fecha_eve)->locale('es')->translatedFormat('d \d\e F \d\e y') }}</td>
                    <td>{{ $evento->hora_eve }}</td>
                    <td>{{ ucfirst($evento->tipo_eve) }}</td>
                    <td>{{ ucfirst($evento->estado) }}</td>
                    <td>{{ $evento->detalle }}</td>
                    <td>{{ $evento->comprobante->codigo_comprobante ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@include('eventos.scripts.reporte_modal')
</x-card-formulario>
@endsection
@push('scripts')
<script>
$(document).ready(function () {
    $('#filtro-form input, #filtro-form select').on('input change', function () {
        const datos = $('#filtro-form').serialize();

        $.ajax({
            url: "{{ route('eventos.reporte') }}",
            type: 'GET',
            data: datos,
            success: function (data) {
                const nuevaTabla = $(data).find('#tabla-eventos').html();
                $('#tabla-eventos').html(nuevaTabla);
            },
            error: function () {
                alert('Error al cargar los eventos filtrados.');
            }
        });
    });
});
</script>
@endpush
