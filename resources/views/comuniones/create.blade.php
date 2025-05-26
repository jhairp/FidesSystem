@extends('layouts.app')

@section('content')

<x-encabezado-modulo 
    titulo="Crear Primera Comunion" 
    :breadcrumb="[
        ['label' => 'Primera Comunion', 'url' => '/comuniones'],
        ['label' => 'Crear Primera Comunion']
    ]" 
/>

<x-card-formulario>
    @include('comuniones.form', ['action' => route('comuniones.store'), 
    'method' => 'POST', 'buttonText' => 'Guardar'])
</x-card-formulario>
@endsection
