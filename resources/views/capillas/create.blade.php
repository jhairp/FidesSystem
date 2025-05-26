@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Registrar Parroquia</h2>
    <div class="card p-4">
        <form action="{{ route('capillas.store') }}" method="POST">
            @include('capillas.form')
        </form>
    </div>
</div>
@endsection
