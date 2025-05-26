@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const fechaInicio = document.getElementById('fechaInicio');
        const fechaFin = document.getElementById('fechaFin');
        const personaFiltro = document.getElementById('personaFiltro');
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
            const persona = personaFiltro.value.toLowerCase();
            const parroquia = parroquiaFiltro.value.toLowerCase();
            const edadSeleccionada = edadFiltro.value;

            document.querySelectorAll('table tbody tr').forEach(fila => {
                const fechaStr = fila.getAttribute('data-fecha');
                const fecha = new Date(fechaStr);
                const esposo = fila.getAttribute('data-esposo') || '';
                const esposa = fila.getAttribute('data-esposa') || '';
                const parroquiaFila = fila.getAttribute('data-parroquia') || '';

                const fechaNacEsposo = fila.getAttribute('data-fecha-nac-esposo');
                const fechaNacEsposa = fila.getAttribute('data-fecha-nac-esposa');
                const edadEsposo = fechaNacEsposo ? calcularEdad(fechaNacEsposo) : null;
                const edadEsposa = fechaNacEsposa ? calcularEdad(fechaNacEsposa) : null;

                const coincideFecha = (!inicio || fecha >= inicio) && (!fin || fecha <= fin);
                const coincidePersona = !persona || esposo.includes(persona) || esposa.includes(persona);
                const coincideParroquia = !parroquia || parroquiaFila.includes(parroquia);
                const coincideEdad = !edadSeleccionada || (
                    (edadSeleccionada === '0-5' && (edadEsposo <= 5 || edadEsposa <= 5)) ||
                    (edadSeleccionada === '6-12' && ((edadEsposo >= 6 && edadEsposo <= 12) || (edadEsposa >= 6 && edadEsposa <= 12))) ||
                    (edadSeleccionada === '13-17' && ((edadEsposo >= 13 && edadEsposo <= 17) || (edadEsposa >= 13 && edadEsposa <= 17))) ||
                    (edadSeleccionada === '18-30' && ((edadEsposo >= 18 && edadEsposo <= 30) || (edadEsposa >= 18 && edadEsposa <= 30))) ||
                    (edadSeleccionada === '31-60' && ((edadEsposo >= 31 && edadEsposo <= 60) || (edadEsposa >= 31 && edadEsposa <= 60))) ||
                    (edadSeleccionada === '60+' && (edadEsposo > 60 || edadEsposa > 60))
                );

                fila.style.display = (coincideFecha && coincidePersona && coincideParroquia && coincideEdad) ? '' : 'none';
            });
        }

        [fechaInicio, fechaFin, parroquiaFiltro, edadFiltro].forEach(el => el.addEventListener('change', filtrarTabla));
        personaFiltro.addEventListener('input', filtrarTabla);
    });
</script>
@endpush
