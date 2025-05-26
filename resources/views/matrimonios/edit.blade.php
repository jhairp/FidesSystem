@extends('layouts.app')

@section('content')

<x-encabezado-modulo 
    titulo="Editar Matrimonio" 
    :breadcrumb="[
        ['label' => 'Matrimonios', 'url' => '/matrimonios'],
        ['label' => 'Editar Matrimonio']
    ]" 
/>

<x-card-formulario>
    @include('matrimonios.form', [
        'action' => route('matrimonios.update', $sacramento->id),
        'method' => 'PUT',
        'buttonText' => 'Actualizar Matrimonio',
        'sacramento' => $sacramento,
        'detMat' => $detMat,
        'esposo' => $esposo,
        'esposa' => $esposa,
        'padrinoNombrado' => $padrinoNombrado,
        'padrinoAcompanante' => $padrinoAcompanante,
        'sacerdoteCelebranteId' => $sacerdoteCelebranteId,
        'sacerdoteCertificadorId' => $sacerdoteCertificadorId
    ])
</x-card-formulario>

@endsection
