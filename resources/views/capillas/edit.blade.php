@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Editar Parroquia</h2>
    <div class="card p-4">
        <form action="{{ route('capillas.update', $capilla->id) }}" method="POST">
            @method('PUT')
            @include('capillas.form', ['capilla' => $capilla])
        </form>
    </div>
</div>
@endsection
