@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const nombreFiltro = document.getElementById('nombreFiltro');
        const correoFiltro = document.getElementById('correoFiltro');
        const estadoFiltro = document.getElementById('estadoFiltro');
        const cargoFiltro = document.getElementById('cargoFiltro');

        function filtrarTabla() {
            const nombre = nombreFiltro.value.toLowerCase();
            const correo = correoFiltro.value.toLowerCase();
            const estado = estadoFiltro.value.toLowerCase();
            const cargo = cargoFiltro.value.toLowerCase();

            const filas = document.querySelectorAll('table tbody tr');

            filas.forEach(fila => {
                const fNombre = fila.getAttribute('data-nombre') || '';
                const fCorreo = fila.getAttribute('data-correo') || '';
                const fEstado = fila.getAttribute('data-estado') || '';
                const fCargo = fila.getAttribute('data-cargo') || '';

                const visible =
                    (!nombre || fNombre.includes(nombre)) &&
                    (!correo || fCorreo.includes(correo)) &&
                    (!estado || fEstado === estado) &&
                    (!cargo || fCargo.includes(cargo));

                fila.style.display = visible ? '' : 'none';
            });
        }

        nombreFiltro.addEventListener('input', filtrarTabla);
        correoFiltro.addEventListener('input', filtrarTabla);
        estadoFiltro.addEventListener('change', filtrarTabla);
        cargoFiltro.addEventListener('input', filtrarTabla);
    });
</script>
@endpush
