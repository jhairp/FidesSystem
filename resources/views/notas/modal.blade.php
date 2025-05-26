<div class="card-style">
    <div class="title d-flex justify-content-between align-items-center mb-3">
        <div class="left">
            <h6 class="text-medium mb-0">Notas de: {{ $sacramento->persona->nom_per }}</h6>
        </div>
    </div>

    {{-- FORMULARIO DE CREACIÓN --}}
    <form id="form-crear-nota" action="{{ route('notas.store') }}" method="POST" class="mb-3">
        @csrf
        <input type="hidden" name="id_sac_5" value="{{ $sacramento->id }}">

        <div class="row g-2">
            <div class="col-md-6">
                <textarea name="desc_not" class="form-control" rows="2" placeholder="Escribe una nota..." required></textarea>
            </div>
            <div class="col-md-3">
                <select name="tipo_not" class="form-select" required>
                    <option value="marginal">Marginal</option>
                    <option value="interna">Interna</option>
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-center">
                <button type="submit" class="btn btn-success w-100">Guardar nota</button>
            </div>
        </div>
    </form>

    {{-- TABLA DE NOTAS --}}
    <table class="table">
        <thead>
            <tr>
                <th>Descripción</th>
                <th>Tipo</th>
                <th class="text-center">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($notas as $nota)
<tr>
    <td colspan="3">
        <form class="form-editar-nota d-flex align-items-start gap-2 w-100" action="{{ route('notas.update', $nota->id) }}" method="POST">
            @csrf
            @method('PUT')
            <input type="hidden" name="id_sac_5" value="{{ $nota->id_sac_5 }}">

            <textarea name="desc_not" class="form-control" rows="2" required>{{ $nota->desc_not }}</textarea>

            <select name="tipo_not" class="form-select" required>
                <option value="marginal" {{ $nota->tipo_not == 'marginal' ? 'selected' : '' }}>Marginal</option>
                <option value="interna" {{ $nota->tipo_not == 'interna' ? 'selected' : '' }}>Interna</option>
            </select>

            <button type="submit" class="btn btn-success">
                <i class="lni lni-save"></i>
            </button>
        </form>

        {{-- Form eliminar aparte --}}
        <form class="eliminar-nota mt-2" action="{{ route('notas.destroy', $nota->id) }}" method="POST">
            @csrf
            @method('DELETE')
            <input type="hidden" name="id_sac_5" value="{{ $nota->id_sac_5 }}">
            <button type="submit" class="btn btn-danger">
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
