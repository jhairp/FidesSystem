@extends('layouts.app')

@section('content')
<x-encabezado-modulo 
    titulo="Nueva Persona" 
    :breadcrumb="[
        ['label' => 'Personas', 'url' => '/personas'],
        ['label' => 'Nueva Persona']
    ]" 
/>

<x-card-formulario>
    @include('personas.form', [
        'action' => route('personas.store'),
        'method' => 'POST',
        'persona' => null
    ])
</x-card-formulario>
@endsection
