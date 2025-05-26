@extends('layouts.app')

@section('content')

<x-encabezado-modulo 
    titulo="Nuevo Usuario" 
    :breadcrumb="[
        ['label' => 'Usuarios', 'url' => '/usuarios'],
        ['label' => 'Nuevo Usuario']
    ]" 
/>

<x-card-formulario>
    @include('usuarios.form', ['action' => route('usuarios.store'), 'method' => 'POST'])
</x-card-formulario>

@endsection
