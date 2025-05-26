@extends('layouts.app')

@section('content')

<x-encabezado-modulo 
    titulo="Crear Bautizo" 
    :breadcrumb="[
        ['label' => 'Bautizos', 'url' => '/bautizos'],
        ['label' => 'Crear Bautizo']
    ]" 
/>

<x-card-formulario>
    @include('bautizos.form', ['action' => route('bautizos.store'), 
    'method' => 'POST', 'buttonText' => 'Guardar'])
</x-card-formulario>

@endsection
