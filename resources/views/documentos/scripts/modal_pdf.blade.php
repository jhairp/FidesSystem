<!-- Modal PDF Viewer (vertical) -->
<div class="modal fade" id="pdfModal" tabindex="-1" aria-labelledby="pdfModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered" style="max-width: 800px;">
    <div class="modal-content" style="height: 95vh;">
      <div class="modal-header">
        <h5 class="modal-title" id="pdfModalLabel">Vista previa del documento</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body p-0" style="height: calc(95vh - 56px); overflow: hidden;">
        <iframe id="pdfViewer" src="" style="width:100%; height:100%; border: none;"></iframe>
      </div>
    </div>
  </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const botones = document.querySelectorAll('.ver-pdf-modal');
        const visor = document.getElementById('pdfViewer');

        botones.forEach(btn => {
            btn.addEventListener('click', function () {
                const url = this.getAttribute('data-url');
                visor.src = url;
                const modal = new bootstrap.Modal(document.getElementById('pdfModal'));
                modal.show();
            });
        });
    });
</script>
@endpush
