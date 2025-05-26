@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Editar Evento</h2>
    <form action="{{ route('eventos.update', $evento->id) }}" method="POST">
        @method('PUT')
        @include('eventos.form')
    </form>
</div>
@endsection
