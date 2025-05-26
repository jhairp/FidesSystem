@extends('layouts.app')

@section('content')

<x-encabezado-modulo 
    titulo="Nuevo Matrimonio" 
    :breadcrumb="[
        ['label' => 'Matrimonios', 'url' => '/matrimonios'],
        ['label' => 'Nuevo Matrimonio']
    ]" 
/>

<div class="icons-wrapper">
    <div class="row">
        @if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

<x-card-formulario>
    @include('matrimonios.form', [
        'action' => route('matrimonios.store'),
        'method' => 'POST',
        'buttonText' => 'Guardar Matrimonio'
    ])
</x-card-formulario>
@endsection
