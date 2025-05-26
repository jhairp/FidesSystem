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
                        <li class="breadcrumb-item"><a href="{{ url('/parroquias') }}">Capillas</a></li>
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
                <div class="flex flex-col">
                    @foreach ($miembros as $miembro)
                        @php
                            $asignado = in_array($miembro->id, $miembrosAsignados);
                        @endphp
                        <div class="compact-item {{ $asignado ? 'assigned-row' : '' }}">
                            <span>
                                {{ $miembro->nom_mie }} {{ $miembro->ape_pat_mie }} {{ $miembro->ape_mat_mie }}
                                @php
                                    $usuario = $miembro->usuarios->first();
                                @endphp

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
@endsection
