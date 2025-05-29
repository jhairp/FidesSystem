@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const nombreFiltro = document.getElementById('nombreFiltro');
            const ciudadFiltro = document.getElementById('ciudadFiltro');
            const estadoFiltro = document.getElementById('estadoFiltro');
            const capillaFiltro = document.getElementById('capillaFiltro');

            function filtrarTabla() {
                const nombre = nombreFiltro.value.toLowerCase();
                const ciudad = ciudadFiltro.value.toLowerCase();
                const estado = estadoFiltro.value.toLowerCase();
                const capilla = capillaFiltro.value.toLowerCase();

                const filas = document.querySelectorAll('#tablaParroquias tr');
                filas.forEach(fila => {
                    const nombreFila = fila.cells[0]?.innerText.toLowerCase() || '';
                    const telefonoFila = fila.cells[1]?.innerText.toLowerCase() || '';
                    const capillaFila = fila.cells[2]?.innerText.toLowerCase() || '';
                    const ciudadFila = fila.cells[3]?.innerText.toLowerCase() || '';
                    const estadoFila = fila.cells[5]?.innerText.toLowerCase() || '';

                    const coincideNombre = !nombre || nombreFila.includes(nombre);
                    const coincideCiudad = !ciudad || ciudadFila.includes(ciudad);
                    const coincideEstado = !estado || estadoFila.includes(estado);
                    const coincideCapilla = !capilla || capillaFila.includes(capilla);

                    fila.style.display = (coincideNombre && coincideCiudad && coincideEstado && coincideCapilla) ? '' : 'none';
                });
            }

            nombreFiltro.addEventListener('input', filtrarTabla);
            ciudadFiltro.addEventListener('input', filtrarTabla);
            estadoFiltro.addEventListener('change', filtrarTabla);
            capillaFiltro.addEventListener('input', filtrarTabla);
        });
    </script>  
@endpush