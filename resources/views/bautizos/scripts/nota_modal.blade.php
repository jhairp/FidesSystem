
<!-- Modal Notas -->
<div class="modal fade" id="notaModal" tabindex="-1" aria-labelledby="notaModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-blue"> {{-- 👈 aquí cambia --}}
        <h5 class="modal-title" id="notaModalLabel">Notas del Sacramento</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body" id="notaModalBody">
        <p class="text-center">Cargando notas...</p>
      </div>
    </div>
  </div>
</div>

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const notaButtons = document.querySelectorAll('.open-nota-modal');

            notaButtons.forEach(button => {
                button.addEventListener('click', function () {
                    const sacramentoId = this.getAttribute('data-sacramento');
                    const modalBody = document.getElementById('notaModalBody');
                    modalBody.innerHTML = '<p class="text-center">Cargando notas...</p>';

                    fetch(`/notas/${sacramentoId}`)
                        .then(res => res.text())
                        .then(html => {
                            modalBody.innerHTML = html;
                            activarFormularios(sacramentoId);
                        });
                });
            });

            function activarFormularios(sacramentoId) {
            // FORMULARIO CREAR
            const formCrear = document.getElementById('form-crear-nota');
            if (formCrear) {
                formCrear.addEventListener('submit', function (e) {
                    e.preventDefault();
                    const formData = new FormData(formCrear);
                    fetch(formCrear.action, {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                        body: formData
                    }).then(() => recargarNotas(sacramentoId));
                });
            }

            // FORMULARIOS DE EDICIÓN
            document.querySelectorAll('.form-editar-nota').forEach(form => {
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                const formData = new FormData(form);
                formData.append('_method', 'PUT');

                const sacramentoId = form.querySelector('input[name="id_sac_5"]').value;

                fetch(form.action, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: formData
                })
                .then(response => {
                    if (!response.ok) throw new Error("Error al actualizar");
                    return response.text();
                })
                .then(() => {
                    const modal = document.getElementById('notaModal');
                    const modalInstance = bootstrap.Modal.getInstance(modal);
                    if (modalInstance) modalInstance.hide();

                    document.body.classList.remove('modal-open');
                    document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());

                    setTimeout(() => recargarNotas(sacramentoId), 500);
                })
                .catch(error => alert(error.message));
            });
        });

            // FORMULARIOS DE ELIMINACIÓN
            document.querySelectorAll('.eliminar-nota').forEach(form => {
                form.addEventListener('submit', function (e) {
                    e.preventDefault();
                    if (!confirm('¿Eliminar esta nota?')) return;
                    const formData = new FormData(form);
                    formData.append('_method', 'DELETE');
                    const sacramentoId = form.querySelector('input[name="id_sac_5"]').value;

                    fetch(form.action, {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                        body: formData
                    }).then(() => recargarNotas(sacramentoId));
                });
            });
        }

        function recargarNotas(sacramentoId) {
            fetch(`/notas/${sacramentoId}`)
                .then(res => res.text())
                .then(html => {
                    document.getElementById('notaModalBody').innerHTML = html;
                    activarFormularios(sacramentoId); // 🔁 volver a enlazar JS
                });
        }

        });
    </script>
@endpush