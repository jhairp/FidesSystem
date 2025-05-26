@extends('layouts.app')

@section('content')
<div class="container">
    <h4 class="mb-4">Documentos pendientes para tu {{ ucfirst($tipo) }}</h4>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(count($documentos) === 0)
        <div class="alert alert-info">
            No hay documentos pendientes asociados a tu código.
        </div>
    @else
        <div class="row">
            @foreach($documentos as $doc)
                <div class="col-md-6 mb-4">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">{{ $doc->nom_doc }}</h5>
                            <p class="card-text">Estado: <strong>{{ ucfirst($doc->estado) }}</strong></p>

                            @if($doc->url_doc)
                                <p><a href="{{ asset('storage/' . $doc->url_doc) }}" target="_blank" class="btn btn-outline-primary btn-sm">Ver Documento</a></p>
                            @else
                                <form action="{{ route('fiel.documentos.subir', $doc->id) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="form-group mb-2">
                                        <label for="descripcion">Descripción (opcional):</label>
                                        <input type="text" name="descripcion" class="form-control" value="{{ $doc->descripcion }}">
                                    </div>
                                    <div class="form-group mb-2">
                                        <label for="archivo">Subir PDF:</label>
                                        <input type="file" name="archivo" class="form-control" accept="application/pdf" required>
                                    </div>
                                    <button type="submit" class="btn btn-success btn-sm">Subir Documento</button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
