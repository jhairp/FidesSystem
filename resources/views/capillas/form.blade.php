@csrf

<div class="mb-3">
    <label for="nombre" class="form-label">Nombre</label>
    <input type="text" name="nombre" class="form-control" value="{{ old('nombre', $capilla->nombre ?? '') }}" required>
</div>

@if(isset($capilla))
<div class="mb-3">
    <label for="estado" class="form-label">Estado</label>
    <select name="estado" class="form-control">
        <option value="activo" {{ $capilla->estado == 'activo' ? 'selected' : '' }}>Activo</option>
        <option value="inactivo" {{ $capilla->estado == 'inactivo' ? 'selected' : '' }}>Inactivo</option>
    </select>
</div>
@endif

<button type="submit" class="btn btn-success">Guardar</button>
<a href="{{ route('capillas.index') }}" class="btn btn-secondary">Cancelar</a>
