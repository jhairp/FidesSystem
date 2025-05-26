@extends('layouts.app')

@section('content')

<x-encabezado-modulo 
    titulo="Editar Bautizo Pendiente" 
    :breadcrumb="[
        ['label' => 'Bautizo Pendiente', 'url' => '/bautizo_pendiente'],
        ['label' => 'Editar Bautizo Pendiente']
    ]" 
/>

<x-card-formulario>
    @include('bautizo_pendiente.form', [
    'action' => route('bautizo_pendiente.update', $sacramento->id),
    'method' => 'PUT',
    'buttonText' => 'Actualizar',
    'sacramento' => $sacramento
    ])
</x-card-formulario>
@endsection
