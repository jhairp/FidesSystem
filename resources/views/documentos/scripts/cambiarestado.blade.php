@push('scripts')
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.toggle-estado').forEach(btn => {
            btn.addEventListener('click', function () {
                const docId = this.dataset.id;
                const button = this;

                fetch(`/documentos/${docId}/cambiar-estado`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                })
                .then(res => res.json())
                .then(data => {
                    button.textContent = data.nuevo_estado.charAt(0).toUpperCase() + data.nuevo_estado.slice(1);

                    // Eliminar todas las clases de color anteriores
                    button.classList.remove('success-btn', 'close-btn', 'recibido-btn', 'warning-btn');

                    if (data.nuevo_estado === 'aprobado') {
                        button.classList.add('success-btn');
                    } else if (data.nuevo_estado === 'rechazado') {
                        button.classList.add('close-btn');
                    } else if (data.nuevo_estado === 'recibido') {
                        button.classList.add('recibido-btn');
                    } else {
                        button.classList.add('warning-btn'); // pendiente
                    }
                })
                .catch(err => console.error('Error al cambiar estado:', err));
            });
        });
    });
</script>
@endpush