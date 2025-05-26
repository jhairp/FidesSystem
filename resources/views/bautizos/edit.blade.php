@extends('layouts.app')

@section('content')

<x-encabezado-modulo 
    titulo="Editar Bautizo" 
    :breadcrumb="[
        ['label' => 'Bautizos', 'url' => '/bautizos'],
        ['label' => 'Editar Bautizo']
    ]" 
/>

<x-card-formulario>
    @include('bautizos.form', [
        'action' => route('bautizos.update', $sacramento->id),
        'method' => 'PUT',
        'buttonText' => 'Actualizar',
        'sacramento' => $sacramento
    ])
</x-card-formulario>

@endsection
