@php use Carbon\Carbon; @endphp
@extends('layouts.app')

@section('content')
<style>
.status-btn {
    padding: 6px 16px;
    border-radius: 20px;
    font-size: 13px;
    cursor: pointer;
    border: none;
    font-weight: 500;
    transition: all 0.3s ease;
}

.success-btn {
    background-color: #16C995;
    color: white;
}

.close-btn {
    background-color: #F95F53;
    color: white;
}

.btn-icon-center {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 6px;
    font-size: 18px;
}
</style>

<!-- ========== title-wrapper start ========== -->

<div class="title-wrapper pt-30">
    <div class="row align-items-center">
        <div class="col-md-6">
            <div class="title">
                <h2>Personas</h2>
            </div>
        </div>
        <!-- end col -->
        <div class="col-md-6">
            <div class="breadcrumb-wrapper">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ url('/') }}">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">
                            Personas
                        </li>
                    </ol>
                </nav>
            </div>
        </div>
        <!-- end col -->
    </div>
    <!-- end row -->
</div>
<!-- ========== title-wrapper end ========== -->
<div class="icons-wrapper">
    <div class="row">
        <div class="col-12">
            <div class="card-style">
                <div class="title d-flex justify-content-between align-items-center mb-3">
                    <div class="left">
                        <h6 class="text-medium mb-0">Lista de Personas</h6>
                    </div>
                    <a href="{{ route('personas.create') }}" class="btn btn-primary mb-3">Nueva Persona</a>
                </div>
                <!-- End Title -->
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
                        <tr>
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
        </div>
    </div>
</div>

<!-- end container -->
@endsection
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.toggle-estado').forEach(btn => {
            btn.addEventListener('click', function () {
                const personaId = this.dataset.id;
                const button = this;

                fetch(`/personas/${personaId}/cambiar-estado`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                })
                .then(res => res.json())
                .then(data => {
                    button.textContent = data.nuevo_estado.charAt(0).toUpperCase() + data.nuevo_estado.slice(1);
                    button.classList.toggle('success-btn');
                    button.classList.toggle('close-btn');
                })
                .catch(err => console.error('Error al cambiar estado:', err));
            });
        });
    });
</script>

