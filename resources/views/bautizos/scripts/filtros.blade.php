@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const checkboxTopParroquias = document.getElementById('checkboxTopParroquias');
            const fechaInicio = document.getElementById('fechaInicio');
            const fechaFin = document.getElementById('fechaFin');
            const usuarioFiltro = document.getElementById('usuarioFiltro');
            const parroquiaFiltro = document.getElementById('parroquiaFiltro');
            const edadFiltro = document.getElementById('edadFiltro');

            function calcularEdad(fechaNacimiento) {
                const hoy = new Date();
                const nacimiento = new Date(fechaNacimiento);
                let edad = hoy.getFullYear() - nacimiento.getFullYear();
                const m = hoy.getMonth() - nacimiento.getMonth();
                if (m < 0 || (m === 0 && hoy.getDate() < nacimiento.getDate())) {
                    edad--;
                }
                return edad;
            }

            function filtrarTabla() {
                const inicio = fechaInicio.value ? new Date(fechaInicio.value) : null;
                const fin = fechaFin.value ? new Date(fechaFin.value) : null;
                const usuario = usuarioFiltro.value.toLowerCase();
                const parroquia = parroquiaFiltro.value.toLowerCase();
                const edadSeleccionada = edadFiltro.value;
                const filtrarTopParroquias = checkboxTopParroquias.checked;

                const parroquiasContadas = {};
                document.querySelectorAll('table tbody tr').forEach(fila => {
                    const parroquiaFila = fila.getAttribute('data-parroquia')?.toLowerCase();
                    if (parroquiaFila) {
                        parroquiasContadas[parroquiaFila] = (parroquiasContadas[parroquiaFila] || 0) + 1;
                    }
                });

                // Sacar el top de parroquias
                let topParroquias = [];
                if (filtrarTopParroquias) {
                    const max = Math.max(...Object.values(parroquiasContadas));
                    topParroquias = Object.entries(parroquiasContadas)
                        .filter(([_, count]) => count === max)
                        .map(([name]) => name);
                }

                const filas = document.querySelectorAll('table tbody tr');
                filas.forEach(fila => {
                    const fechaStr = fila.getAttribute('data-fecha');
                    const fecha = new Date(fechaStr);
                    const persona = fila.getAttribute('data-persona')?.toLowerCase();
                    const parroquiaFila = fila.getAttribute('data-parroquia')?.toLowerCase();
                    const fechaNacimiento = fila.getAttribute('data-fecha-nac');
                    const edad = fechaNacimiento ? calcularEdad(fechaNacimiento) : null;

                    const coincideFecha = (!inicio || fecha >= inicio) && (!fin || fecha <= fin);
                    const coincidePersona = !usuario || persona.includes(usuario);
                    const coincideParroquia = !parroquia || parroquiaFila.includes(parroquia);
                    const coincideEdad = !edadSeleccionada || (
                        (edadSeleccionada === '0-5' && edad <= 5) ||
                        (edadSeleccionada === '6-12' && edad >= 6 && edad <= 12) ||
                        (edadSeleccionada === '13-17' && edad >= 13 && edad <= 17) ||
                        (edadSeleccionada === '18-30' && edad >= 18 && edad <= 30) ||
                        (edadSeleccionada === '31-60' && edad >= 31 && edad <= 60) ||
                        (edadSeleccionada === '60+' && edad > 60)
                    );
                    const coincideTopParroquia = !filtrarTopParroquias || topParroquias.includes(parroquiaFila);

                    fila.style.display = (coincideFecha && coincidePersona && coincideParroquia && coincideEdad && coincideTopParroquia) ? '' : 'none';
                });
            }
            fechaInicio.addEventListener('change', filtrarTabla);
            fechaFin.addEventListener('change', filtrarTabla);
            parroquiaFiltro.addEventListener('change', filtrarTabla);
            edadFiltro.addEventListener('change', filtrarTabla);
            checkboxTopParroquias.addEventListener('change', filtrarTabla);

            // 👇 este escucha mientras se escribe, sin enter
            usuarioFiltro.addEventListener('input', filtrarTabla);
        });
    </script>
@endpush