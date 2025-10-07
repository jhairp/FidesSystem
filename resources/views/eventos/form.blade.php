<form action="{{ isset($evento) ? route('eventos.update', $evento) : route('eventos.store') }}" method="POST">
    @csrf
    @if(isset($evento))
        @method('PUT')
    @endif

    @php
        $user = auth()->user();
        $esEdicion = isset($evento);
        $esCreador = $esEdicion && $user->id === $evento->id_usu_3;
        $deshabilitarCampos = $esEdicion && !$esCreador;
    @endphp

    {{-- Correo del creador (solo en edición) --}}
    @isset($creador)
        <div class="mb-3">
            <label>Correo del creador</label>
            <input type="text" class="form-control" value="{{ $creador->correo_usu }}" disabled>
        </div>
    @endisset

    {{-- Tipo de Misa --}}
    <div class="mb-3">
        <label>Tipo de Misa</label>
        <select name="tipo_eve" class="form-control" required @disabled($deshabilitarCampos)>
            <option value="">-- Selecciona un tipo de misa --</option>
            @foreach([
                'Misa de Difuntos',
                'Misa de Acción de Gracias',
                'Misa de Bodas',
                'Misa de Bautizo',
                'Misa de Salud',
                'Misa Dominical',
                'Misa de Fiesta Patronal',
                'Misa de Aniversario',
                'Misa de Quinceaños',
                'Misa Especial'
            ] as $tipo)
                <option value="{{ $tipo }}" @selected(old('tipo_eve', $evento->tipo_eve ?? '') == $tipo)>
                    {{ $tipo }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- Fecha (oculta porque viene del calendario) --}}
    <input type="hidden" name="fecha_eve" value="{{ old('fecha_eve', $evento->fecha_eve ?? $fechaPreseleccionada ?? '') }}">

    {{-- Hora --}}
    <div class="mb-3">
        <label>Hora del Evento (entre 06:00 y 21:30)</label>
        <input type="time" name="hora_eve" class="form-control"
               required min="06:00" max="21:30" step="3600"
               value="{{ old('hora_eve', $evento->hora_eve ?? $horaPreseleccionada ?? '') }}"
               @disabled($deshabilitarCampos)>
    </div>

    {{-- Estado --}}
    @if($user->id_rol_1 !== 9)
        <div class="mb-3">
            <label class="form-label fw-bold text-uppercase">Estado de la Misa</label>
            <select name="estado" class="form-select border border-2" required>
                @foreach(['pendiente', 'aprobado', 'rechazado'] as $estado)
                    <option value="{{ $estado }}"
                        @selected(old('estado', $evento->estado ?? '') == $estado)
                        class="
                            {{ $estado == 'pendiente' ? 'text-warning' : '' }}
                            {{ $estado == 'aprobado' ? 'text-primary' : '' }}
                            {{ $estado == 'rechazado' ? 'text-danger' : '' }}
                        ">
                        {{ ucfirst($estado) }}
                    </option>
                @endforeach
            </select>
        </div>
    @else
        <input type="hidden" name="estado" value="{{ old('estado', $evento->estado ?? 'pendiente') }}">
    @endif

    {{-- Detalle --}}
    <div class="mb-3">
        <label>Detalle</label>
        <textarea name="detalle" class="form-control" rows="3" @disabled($deshabilitarCampos)>
            {{ old('detalle', $evento->detalle ?? '') }}
        </textarea>
    </div>

    {{-- Parroquia --}}
    <div class="mb-3">
        <label>Parroquia</label>
        <select name="id_par_3" class="form-control" @disabled($deshabilitarCampos)>
            <option value="">Seleccione una parroquia</option>
            @foreach($parroquias as $parroquia)
                <option value="{{ $parroquia->id }}"
                    @selected(old('id_par_3', $evento->id_par_3 ?? '') == $parroquia->id)>
                    {{ $parroquia->nom_par }}
                </option>
            @endforeach
        </select>
    </div>
    {{-- BOTÓN DE WHATSAPP --}}
    <div class="mt-4" hidden>
        <button id="btnWhatsapp" class="btn btn-success" style="pointer-events: none; opacity: 0.5;">
            <i class="bi bi-whatsapp"></i> Contactar por WhatsApp
        </button>
    </div>


    {{-- Botón de Guardar --}}
    <button type="submit" class="btn btn-success">Guardar</button>
</form>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const parroquiaSelect = document.getElementById('parroquiaSelect');
        const btnWhatsapp = document.getElementById('btnWhatsapp');

        parroquiaSelect.addEventListener('change', async function () {
            const parroquiaId = this.value;
            btnWhatsapp.style.pointerEvents = 'none';
            btnWhatsapp.style.opacity = 0.5;

            if (!parroquiaId) return;

            try {
                const response = await fetch(`/parroquia/${parroquiaId}/encargado`);
                const data = await response.json();

                if (data.success) {
                    const celular = data.celular;
                    btnWhatsapp.href = `https://wa.me/591${celular}`;
                    btnWhatsapp.style.pointerEvents = 'auto';
                    btnWhatsapp.style.opacity = 1;
                }
            } catch (err) {
                console.error('Error al buscar encargado de parroquia:', err);
            }
        });
    });
</script>
