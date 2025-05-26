@extends('layouts.app')

@section('content')
<x-encabezado-modulo 
    titulo="Editar Confirmacion" 
    :breadcrumb="[
        ['label' => 'Confirmaciones', 'url' => '/confirmaciones'],
        ['label' => 'Editar Confirmacion']
    ]" 
/>

<x-card-formulario>
    @include('confirmaciones.form', [
        'action' => route('confirmaciones.update', $sacramento->id),
        'method' => 'PUT',
        'buttonText' => 'Actualizar',
        'sacramento' => $sacramento
    ])
</x-card-formulario>

@endsection
