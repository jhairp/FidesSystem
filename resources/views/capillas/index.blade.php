@extends('layouts.app')

@section('content')

@include('components.styles.estados')


<div class="title-wrapper pt-30">
    <div class="row align-items-center">
        <div class="col-md-6">
            <h2>Parroquias</h2>
        </div>
    </div>
</div>

<div class="icons-wrapper mt-4">
    <div class="card-style">
        <div class="title d-flex justify-content-between align-items-center mb-3">
            <h6 class="text-medium mb-0">Lista de Parroquias</h6>
            <a href="{{ route('capillas.create') }}" class="btn btn-primary">Nueva Parroquia</a>
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Estado</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($capillas as $capilla)
                    <tr>
                        <td>{{ $capilla->nombre }}</td>
                        <td>
                            <button class="status-btn toggle-estado {{ $capilla->estado === 'activo' ? 'success-btn' : 'close-btn' }}" data-id="{{ $capilla->id }}">
                                {{ ucfirst($capilla->estado) }}
                            </button>
                        </td>
                        <td class="text-center">
                            <a href="{{ route('capillas.edit', $capilla->id) }}" title="Editar">
                                <i class="lni lni-pencil" style="font-size: 20px; color: #F4A100;"></i>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.toggle-estado').forEach(btn => {
        btn.addEventListener('click', function () {
            const capillaId = this.dataset.id;
            const button = this;

            fetch(`/capillas/${capillaId}/cambiar-estado`, {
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
            .catch(err => console.error('Error:', err));
        });
    });
});
</script>
