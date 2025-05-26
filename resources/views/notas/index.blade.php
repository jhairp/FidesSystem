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
.table td {
    vertical-align: middle;
    white-space: normal !important; /* Permite saltos de línea */
}

textarea.form-control {
    resize: vertical; /* Opcional: permite agrandar el campo si se desea */
}
</style>

<div class="title-wrapper pt-30">
    <div class="row align-items-center">
        <div class="col-md-6">
            <div class="title">
                <h2>Notas</h2>
            </div>
        </div>
        <div class="col-md-6">
            <div class="breadcrumb-wrapper">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Notas</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<div class="icons-wrapper">
    <div class="row">
        <div class="col-12">
            <div class="card-style">
                <div class="title d-flex justify-content-between align-items-center mb-3">
                    <div class="left">
                        <h6 class="text-medium mb-0">Notas de: {{ $sacramento->persona->nom_per }}</h6>
                    </div>
                </div>

                <table class="table">
                    <thead>
                        <tr>
                            <th style="width: 50%;">
                                <h6 class="text-sm text-medium">Descripción</h6>
                            </th>
                            <th style="width: 20%;">
                                <h6 class="text-sm text-medium">Tipo</h6>
                            </th>
                            <th style="width: 30%;" class="text-center">
                                <h6 class="text-sm text-medium">Acciones</h6>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- Fila para nueva nota --}}
                        <tr>
                            <form action="{{ route('notas.store') }}" method="POST" class="d-flex align-items-center w-100">
                                @csrf
                                <input type="hidden" name="id_sac_5" value="{{ $sacramento->id }}">
                                <td>
                                    <textarea name="desc_not" class="form-control" rows="2" placeholder="Escribe una nota..." required></textarea>
                                </td>
                                <td>
                                    <select name="tipo_not" class="form-select" required>
                                        <option value="marginal">Marginal</option>
                                        <option value="interna">Interna</option>
                                    </select>
                                </td>
                                <td class="text-center">
                                    <button type="submit" class="btn p-0 border-0 bg-transparent text-success btn-icon-center" title="Guardar">
                                        <i class="lni lni-checkmark-circle"></i>
                                    </button>
                                </td>
                            </form>
                        </tr>

                        {{-- Notas existentes --}}
                        @forelse ($notas as $nota)
                        <tr>
                            {{-- Formulario de edición --}}
                            <form action="{{ route('notas.update', $nota->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="id_sac_5" value="{{ $nota->id_sac_5 }}">
                                <td>
                                    <textarea name="desc_not" class="form-control" rows="2">{{ $nota->desc_not }}</textarea>
                                </td>
                                <td>
                                    <select name="tipo_not" class="form-select" required>
                                        <option value="marginal" {{ $nota->tipo_not == 'marginal' ? 'selected' : '' }}>Marginal</option>
                                        <option value="interna" {{ $nota->tipo_not == 'interna' ? 'selected' : '' }}>Interna</option>
                                    </select>
                                </td>
                                <td class="text-center d-flex justify-content-center gap-3">
                                    <button type="submit" class="btn p-0 border-0 bg-transparent text-success btn-icon-center" title="Guardar cambios">
                                        <i class="lni lni-save"></i>
                                    </button>
                            </form>

                            {{-- Formulario de eliminación (fuera del form de edición) --}}
                            <form action="{{ route('notas.destroy', $nota->id) }}" method="POST" onsubmit="return confirm('¿Eliminar esta nota?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn p-0 border-0 bg-transparent text-danger btn-icon-center" title="Eliminar">
                                    <i class="lni lni-trash-can"></i>
                                </button>
                            </form>
                                </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center">No hay notas registradas.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</div>
@endsection
