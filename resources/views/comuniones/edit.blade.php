@extends('layouts.app')

@section('content')

<x-encabezado-modulo 
    titulo="Editar Primera Comunion" Primera Comunion
    :breadcrumb="[
        ['label' => 'Primera Comunion', 'url' => '/comuniones'],
        ['label' => 'Editar Primera Comunion']
    ]" 
/>

<x-card-formulario>
    @include('comuniones.form', [
        'action' => route('comuniones.update', $sacramento->id),
        'method' => 'PUT',
        'buttonText' => 'Actualizar',
        'sacramento' => $sacramento
    ])
</x-card-formulario>
@endsection
