@extends('layouts.app')

@section('content')

<x-encabezado-modulo 
    titulo="Crear Confirmacion" 
    :breadcrumb="[
        ['label' => 'Confirmaciones', 'url' => '/confirmaciones'],
        ['label' => 'Crear Confirmacion']
    ]" 
/>

<x-card-formulario>
    @include('confirmaciones.form', ['action' => route('confirmaciones.store'), 
    'method' => 'POST', 'buttonText' => 'Guardar'])
</x-card-formulario>
@endsection
