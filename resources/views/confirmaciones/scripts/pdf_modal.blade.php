<!-- Modal para visualizar PDF en formato más alto que largo -->
<div class="modal fade" id="pdfModal" tabindex="-1" aria-labelledby="pdfModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered" style="max-width: 800px;">
    <div class="modal-content" style="height: 95vh;">
      <div class="modal-header">
        <h5 class="modal-title" id="pdfModalLabel">Vista previa del Certificado</h5>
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
            const buttons = document.querySelectorAll('.view-pdf-btn');
            const pdfViewer = document.getElementById('pdfViewer');

            buttons.forEach(btn => {
                btn.addEventListener('click', function () {
                    const url = this.getAttribute('data-url');
                    pdfViewer.src = url;
                });
            });
        });
    </script>
@endpush