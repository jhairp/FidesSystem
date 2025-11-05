@extends('layouts.app')

@section('content')
<style>
.compact-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    padding: 10px 16px;
    font-size: 15px;
    margin-bottom: 8px;
    background-color: #fff;
    transition: background-color 0.3s ease;
}

.compact-item.assigned-row {
    background-color: #e6f9f1; /* verde claro pastel */
    border-color: #b6e5d3;
}

.compact-item span {
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    max-width: 75%;
    font-weight: 500;
    color: #333;
}

.toggle-btn {
    padding: 6px 14px;
    border: none;
    border-radius: 20px;
    font-size: 13px;
    cursor: pointer;
    font-weight: 600;
    transition: all 0.3s ease;
    white-space: nowrap;
    min-width: 100px;
    text-align: center;
}

.toggle-btn.assigned {
    background-color: #16C995;
    color: white;
}

.toggle-btn.unassigned {
    background-color: #ddd;
    color: #333;
}

/* Estilo del buscador */
.search-filters {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 10px;
    margin-bottom: 15px;
}

.search-filters input,
.search-filters select {
    padding: 8px 12px;
    border: 1px solid #ccc;
    border-radius: 8px;
    font-size: 15px;
    transition: border-color 0.2s ease;
}

.search-filters input:focus,
.search-filters select:focus {
    border-color: #16C995;
    outline: none;
    box-shadow: 0 0 0 2px rgba(22,201,149,0.2);
}
</style>

<div class="title-wrapper pt-30">
    <div class="row align-items-center">
        <div class="col-md-6">
            <div class="title">
                <h2>Asignar Sacerdote a <span class="text-blue-600">{{ $parroquia->nom_par }}</span></h2>
            </div>
        </div>
        <div class="col-md-6">
            <div class="breadcrumb-wrapper">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ url('/parroquias') }}">Centros</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Asignar Sacerdote</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<div class="icons-wrapper mt-3">
    <div class="row">
        @if ($errors->has('asignacion'))
            <div class="alert alert-danger">
                {{ $errors->first('asignacion') }}
            </div>
        @endif
        <div class="col-12">
            <div class="card-style p-4">

                {{-- 🔍 Buscador y filtro de rol --}}
                <div class="search-filters mb-3">
                    <input type="text" id="searchInput" placeholder="Buscar por nombre o apellido..." class="flex-grow-1">
                    
                    <select id="roleFilter">
                        <option value="">Todos los roles</option>
                        @php
                            $roles = $miembros->pluck('usuarios')->flatten()->pluck('rol.nom_rol')->unique()->filter();
                        @endphp
                        @foreach ($roles as $rol)
                            <option value="{{ strtolower($rol) }}">{{ $rol }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex flex-col" id="miembrosList">
                    @foreach ($miembros as $miembro)
                        @php
                            $asignado = in_array($miembro->id, $miembrosAsignados);
                            $usuario = $miembro->usuarios->first();
                            $rolNombre = $usuario && $usuario->rol ? strtolower($usuario->rol->nom_rol) : '';
                        @endphp
                        <div class="compact-item {{ $asignado ? 'assigned-row' : '' }}" data-rol="{{ $rolNombre }}">
                            <span class="miembro-nombre">
                                {{ $miembro->nom_mie }} {{ $miembro->ape_pat_mie }} {{ $miembro->ape_mat_mie }}
                                @if($usuario && $usuario->rol)
                                    <small class="text-muted">({{ $usuario->rol->nom_rol }})</small>
                                @endif
                            </span>

                            <form action="{{ route('parroquias.toggle.miembro', [$parroquia->id, $miembro->id]) }}" method="POST">
                                @csrf
                                <button type="submit"
                                    class="toggle-btn {{ $asignado ? 'assigned' : 'unassigned' }}">
                                    {{ $asignado ? 'Asignado' : 'No asignado' }}
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

{{-- 🔎 Script para filtrado por texto + rol --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('searchInput');
    const roleFilter = document.getElementById('roleFilter');
    const miembrosList = document.getElementById('miembrosList');
    const items = miembrosList.querySelectorAll('.compact-item');

    function filtrar() {
        const query = searchInput.value.toLowerCase();
        const rolSeleccionado = roleFilter.value.toLowerCase();

        items.forEach(item => {
            const nombre = item.querySelector('.miembro-nombre').textContent.toLowerCase();
            const rol = item.getAttribute('data-rol');

            const coincideNombre = nombre.includes(query);
            const coincideRol = !rolSeleccionado || rol === rolSeleccionado;

            item.style.display = (coincideNombre && coincideRol) ? 'flex' : 'none';
        });
    }

    searchInput.addEventListener('keyup', filtrar);
    roleFilter.addEventListener('change', filtrar);
});
</script>

@endsection
