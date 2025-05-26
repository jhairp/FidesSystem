@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Crear Evento</h2>
    <form action="{{ route('eventos.store') }}" method="POST">
        <input type="hidden" name="id_usu_3" value="{{ auth()->id() }}">
        @include('eventos.form', ['fechaPreseleccionada' => $fechaPreseleccionada ?? null])
    </form>
</div>
@endsection
