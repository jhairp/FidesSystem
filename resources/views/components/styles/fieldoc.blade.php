
<style>
.dropzone {
    border: 2px dashed #ccc;
    border-radius: 12px;
    height: 200px;
    width: 200px;
    margin: auto;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;
    cursor: pointer;
    transition: background 0.3s, border-color 0.3s;
    position: relative;
}

.dropzone:hover {
    border-color: #007bff;
    background-color: #f0f8ff;
}

.dropzone-icon {
    font-size: 40px;
    color: #007bff;
    margin-bottom: 8px;
}

.file-input {
    position: absolute;
    top: 0;
    left: 0;
    height: 100%;
    width: 100%;
    opacity: 0;
    cursor: pointer;
}

.estado-info {
    font-size: 13px;
    color: #333;
    line-height: 1.2;
}
.dropzone.uploaded {
    background-color: #d4edda;
    border-color: #28a745;
    cursor: default;
    pointer-events: none; /* desactiva interacciones */
}

.dropzone.uploaded .dropzone-icon {
    color: #28a745;
}

.dropzone.uploaded a {
    pointer-events: auto;
}
.dropzone.recibido {
    background-color: #e6f0ff;
    border: 2px dashed #2F80ED;
}

.dropzone.rechazado {
    background-color: #fcebea;
    border: 2px dashed #F95F53;
}

.dropzone.pendiente {
    background-color: #f9f9f9;
    border: 2px dashed #ccc;
}
.dropzone-icon.recibido {
    color: #2F80ED; /* azul */
}

.dropzone-icon.rechazado {
    color: #F95F53; /* rojo */
}

.estado-info.recibido {
    color: #2F80ED;
}
.estado-info.rechazado {
    color: #F95F53;
}

.status-btn {
    padding: 6px 16px;
    border-radius: 20px;
    font-size: 13px;
    cursor: default;
    border: none;
    font-weight: 500;
    transition: all 0.3s ease;
    display: inline-block;
    margin-top: 8px;
}

.success-btn {
    background-color: #16C995;
    color: white;
}
.close-btn {
    background-color: #F95F53;
    color: white;
}
.recibido-btn {
    background-color: #e6f0ff;
    color: #2F80ED;
}
.btn-verpdf {
    font-size: 13px;
    font-weight: 500;
    border-radius: 6px;
    padding: 6px 14px;
    transition: all 0.3s ease;
}

.btn-verpdf.recibido {
    color: #2F80ED;
    border: 1px solid #2F80ED;
}

.btn-verpdf.rechazado {
    color: #F95F53;
    border: 1px solid #F95F53;
}

.btn-verpdf.aprobado {
    color: #28a745;
    border: 1px solid #28a745;
}
.eliminar-btn {
    position: absolute;
    top: 8px;
    right: 8px;
    background-color: transparent;
    border: none;
    color: #dc3545;
    font-size: 1.2rem;
    cursor: pointer;
    z-index: 10;
}

.eliminar-btn:hover {
    color: #a71d2a;
    transform: scale(1.2);
}
</style>
