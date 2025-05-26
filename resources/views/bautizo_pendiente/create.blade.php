@extends('layouts.app')

@section('content')

<x-encabezado-modulo 
    titulo="Crear Bautizo Pendiente" 
    :breadcrumb="[
        ['label' => 'Bautizo Pendiente', 'url' => '/bautizo_pendiente'],
        ['label' => 'Crear Bautizo Pendiente']
    ]" 
/>

<x-card-formulario>
    @include('bautizo_pendiente.form', ['action' => route('bautizo_pendiente.store'), 
    'method' => 'POST', 'buttonText' => 'Guardar'])
</x-card-formulario>
@endsection
