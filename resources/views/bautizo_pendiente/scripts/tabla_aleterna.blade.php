@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const btnPendientes = document.getElementById('btnPendientes');
        const btnVencidos = document.getElementById('btnVencidos');
        const tablaPendientes = document.getElementById('tablaPendientes');
        const tablaVencidos = document.getElementById('tablaVencidos');

        btnPendientes.addEventListener('click', function () {
            tablaPendientes.style.display = 'block';
            tablaVencidos.style.display = 'none';
        });

        btnVencidos.addEventListener('click', function () {
            tablaPendientes.style.display = 'none';
            tablaVencidos.style.display = 'block';
        });
    });
</script>
@endpush
