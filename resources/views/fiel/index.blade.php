@extends('layouts.app')
@section('content')
<div class="container py-4">
    <h3 class="text-center mb-4">Seleccione un Sacramento</h3>

    <div class="row justify-content-center">
        @php
            $iconos = [
                'bautizo' => 'bi-droplet-fill',
                'primera comunion' => 'bi-star-fill',
                'confirmacion' => 'bi-check-circle-fill',
                'matrimonio' => 'bi-heart-fill'
            ];
        @endphp

        @foreach (['bautizo', 'primera comunion', 'confirmacion', 'matrimonio'] as $tipo)
            <div class="col-md-3 mb-4">
                <div class="card text-center shadow-sm border-0 h-100">
                    <div class="card-body d-flex flex-column justify-content-center align-items-center">
                        <i class="bi {{ $iconos[$tipo] }} mb-3" style="font-size: 2rem; color: #0d6efd;"></i>
                        <h5 class="card-title text-capitalize">{{ $tipo }}</h5>
                        <a href="{{ route('fiel.documentos.tipo', $tipo) }}" class="btn btn-outline-primary mt-2 w-100">
                            Ver Documentos
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
