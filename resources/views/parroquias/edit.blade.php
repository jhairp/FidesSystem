@extends('layouts.app')

@section('content')

<x-encabezado-modulo 
    titulo="Editar Capilla" 
    :breadcrumb="[
        ['label' => 'Capillas', 'url' => '/parroquias'],
        ['label' => 'Editar Capilla']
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
