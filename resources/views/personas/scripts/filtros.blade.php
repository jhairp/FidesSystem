@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const nombreFiltro = document.getElementById('nombreFiltro');
        const ciFiltro = document.getElementById('ciFiltro');
        const estadoFiltro = document.getElementById('estadoFiltro');

        function filtrarTabla() {
            const nombre = nombreFiltro.value.toLowerCase();
            const ci = ciFiltro.value.toLowerCase();
            const estado = estadoFiltro.value.toLowerCase();

            const filas = document.querySelectorAll('table tbody tr');

            filas.forEach(fila => {
                const fNombre = fila.getAttribute('data-nombre') || '';
                const fCI = fila.getAttribute('data-ci') || '';
                const fEstado = fila.getAttribute('data-estado') || '';

                const visible =
                    (!nombre || fNombre.includes(nombre)) &&
                    (!ci || fCI.includes(ci)) &&
                    (!estado || fEstado === estado);

                fila.style.display = visible ? '' : 'none';
            });
        }

        nombreFiltro.addEventListener('input', filtrarTabla);
        ciFiltro.addEventListener('input', filtrarTabla);
        estadoFiltro.addEventListener('change', filtrarTabla);
    });
</script>
@endpush
