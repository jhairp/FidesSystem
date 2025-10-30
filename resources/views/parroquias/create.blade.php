@extends('layouts.app')

@section('content')

<x-encabezado-modulo 
    titulo="Crear Centro" 
    :breadcrumb="[
        ['label' => 'Centros', 'url' => '/parroquias'],
        ['label' => 'Crear Centro']
    ]" 
/>

<x-card-formulario>
    @include('parroquias.form', [
        'action' => route('parroquias.store'),
        'method' => 'POST'
    ])

</x-card-formulario>

@endsection
