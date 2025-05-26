@extends('layouts.app')

@section('content')

<x-encabezado-modulo 
    titulo="Crear Capilla" 
    :breadcrumb="[
        ['label' => 'Capillas', 'url' => '/parroquias'],
        ['label' => 'Crear Capilla']
    ]" 
/>

<x-card-formulario>
    @include('parroquias.form', [
        'action' => route('parroquias.store'),
        'method' => 'POST'
    ])

</x-card-formulario>

@endsection
