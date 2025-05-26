<!-- Modal para visualizar el Reporte PDF -->
<div class="modal fade" id="reporteModal" tabindex="-1" aria-labelledby="reporteModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered" style="max-width: 900px;">
    <div class="modal-content" style="height: 95vh;">
      <div class="modal-header bg-blue">
        <h5 class="modal-title">Vista previa del Reporte de Matrimonios</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body p-0" style="height: calc(95vh - 56px); overflow: hidden;">
        <iframe id="reporteViewer" src="" style="width:100%; height:100%; border: none;"></iframe>
      </div>
    </div>
  </div>
</div>

@push('scripts')
  <script>
    function generarReportePDF() {
        const filas = [...document.querySelectorAll('table tbody tr')].filter(fila => fila.style.display !== 'none');
        const ids = filas.map(fila => fila.getAttribute('data-id'));

        fetch("{{ route('matrimonios.reportePDF') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
            },
            body: JSON.stringify({ ids })
        })
        .then(res => res.blob())
        .then(blob => {
            const url = window.URL.createObjectURL(blob);
            document.getElementById('reporteViewer').src = url;
        });
    }
</script>
@endpush