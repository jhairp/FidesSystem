@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.toggle-estado').forEach(btn => {
                btn.addEventListener('click', function () {
                    const parroquiaId = this.dataset.id;
                    const button = this;

                    fetch(`/parroquias/${parroquiaId}/cambiar-estado`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                    })
                    .then(res => res.json())
                    .then(data => {
                        button.textContent = data.nuevo_estado.charAt(0).toUpperCase() + data.nuevo_estado.slice(1);
                        button.classList.toggle('success-btn');
                        button.classList.toggle('close-btn');
                    })
                    .catch(err => console.error('Error al cambiar estado:', err));
                });
            });
        });
    </script>    
@endpush

