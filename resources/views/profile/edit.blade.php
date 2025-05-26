@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4 fw-bold text-primary">Editar Perfil</h2>

    <div class="row g-4">
        {{-- Información del perfil --}}
        <div class="col-lg-6">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-light">
                    <h5 class="mb-0 text-dark">Información del Perfil</h5>
                    <small class="text-muted">Actualiza tu nombre y correo electrónico.</small>
                </div>
                <div class="card-body">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>
        </div>

        {{-- Actualizar contraseña --}}
        <div class="col-lg-6">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-light">
                    <h5 class="mb-0 text-dark">Actualizar Contraseña</h5>
                    <small class="text-muted">Utiliza una contraseña segura y única.</small>
                </div>
                <div class="card-body">
                    @include('profile.partials.update-password-form')
                </div>
            </div>
        </div>

        {{-- Eliminar cuenta --}}
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-danger text-white">
                    <h5 class="mb-0">Eliminar Cuenta</h5>
                    <small class="text-white-50">Esta acción no se puede deshacer.</small>
                </div>
                <div class="card-body">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
