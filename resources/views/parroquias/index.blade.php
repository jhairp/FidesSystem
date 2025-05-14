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
                <h2>Parroquias</h2>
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
                            Parroquias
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
                        <h6 class="text-medium mb-0">Lista de Parroquias</h6>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('parroquias.create') }}" class="btn btn-primary mb-3">Nueva Parroquia</a>
                        <a href="{{ route('parroquias.reporte.pdf') }}" class="btn btn-secondary mb-3" target="_blank">Reporte</a>
                    </div>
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
                                    Teléfono <i class="lni lni-arrows-vertical"></i>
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
                                <h6 class="text-sm text-medium text-end">
                                    Acciones
                                </h6>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($parroquias as $parroquia)
                        <tr>
                            <td>
                                <p class="text-sm">{{ $parroquia->nom_par }}</p>
                            </td>
                            <td>
                                <p class="text-sm">{{ $parroquia->telefono_par }}</p>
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
                                <div class="d-flex justify-content-center ps-5 align-items-center" style="height: 100%;">
                                    <a href="{{ route('parroquias.edit', $parroquia->id) }}"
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
                const parroquiaId = this.dataset.id;
                const button = this;

                fetch(`/parroquias/${parroquiaId}/cambiar-estado`, {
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

