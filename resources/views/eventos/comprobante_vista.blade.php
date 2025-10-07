@extends('layouts.app')

@section('content')
<div class="container text-center">
    <h3>Evento registrado exitosamente 🎉</h3>
    <p>Gracias por tu reserva. Puedes descargar tu comprobante:</p>
    <a href="{{ route('comprobantes_evento.descargarPDF', $comprobante->id) }}" class="btn btn-primary">
        Descargar Comprobante en PDF
    </a>

    <div class="mt-4">
        <a href="{{ route('eventos.index') }}" class="btn btn-secondary">Volver al calendario</a>
    </div>
</div>
@endsection
