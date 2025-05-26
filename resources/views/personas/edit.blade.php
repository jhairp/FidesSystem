@extends('layouts.app')

@section('content')
<x-encabezado-modulo 
    titulo="Editar Persona" 
    :breadcrumb="[
        ['label' => 'Personas', 'url' => '/personas'],
        ['label' => 'Editar Persona']
    ]" 
/>

<x-card-formulario>
    @include('personas.form', [
        'action' => route('personas.update', $persona->id),
        'method' => 'PUT',
        'persona' => $persona
    ])
</x-card-formulario>
@endsection
