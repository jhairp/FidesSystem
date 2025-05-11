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
                    <a href="{{ route('bautizos.create') }}" class="btn btn-primary">Nuevo Bautizo</a>
                </div>
                <!-- End Title -->
                <table class="table mt-3">
                    <thead>
                        <tr>
                            <th>Persona</th>
                            <th>Fecha</th>
                            <th>Parroquia</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($sacramentos as $s)
                            <tr>
                                <td>{{ $s->persona->nom_per }}</td>
                                <td>{{ $s->fecha_sac }}</td>
                                <td>{{ $s->parroquia->nom_par }}</td>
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

