@extends('layouts.app')
@section('content')
<div class="container">
    <h4>Ingrese el código de su {{ ucfirst($tipo) }}</h4>
    @if(session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif
    <form method="POST" action="{{ route('fiel.documentos.vincular') }}" class="mb-4">
        @csrf
        <input type="hidden" name="tipo" value="{{ $tipo }}">
        <div class="row g-2 align-items-center">
            <div class="col-md-10">
                <input type="text" name="codigo" class="form-control" placeholder="Ej: DOC-123ABC" required>
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary w-100">Vincular Documentos</button>
            </div>
        </div>
    </form>
</div>
@endsection
