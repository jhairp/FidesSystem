@extends('layouts.app')

@section('content')

<x-encabezado-modulo 
    titulo="Editar Usuario" 
    :breadcrumb="[
        ['label' => 'Usuarios', 'url' => '/usuarios'],
        ['label' => 'Editar Usuario']
    ]" 
/>

<x-card-formulario>
    @include('usuarios.form', [
        'action' => route('usuarios.update', $usuario->id),
        'method' => 'PUT',
        'usuario' => $usuario
    ])
</x-card-formulario>
@endsection
