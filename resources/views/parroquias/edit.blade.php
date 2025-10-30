@extends('layouts.app')

@section('content')

<x-encabezado-modulo 
    titulo="Editar Centro" 
    :breadcrumb="[
        ['label' => 'Centros', 'url' => '/parroquias'],
        ['label' => 'Editar Centro']
    ]" 
/>

<x-card-formulario>
    @include('parroquias.form', [
        'action' => route('parroquias.update', $parroquia->id),
        'method' => 'PUT',
        'parroquia' => $parroquia
    ])
</x-card-formulario>

@endsection
