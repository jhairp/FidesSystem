@extends('layouts.app')

@section('content')
<!-- ========== title-wrapper start ========== -->

<div class="title-wrapper pt-30">
    <div class="row align-items-center">
        <div class="col-md-6">
            <div class="title">
                <h2>Editar Bautizo</h2>
            </div>
        </div>
        <!-- end col -->
        <div class="col-md-6">
            <div class="breadcrumb-wrapper">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ url('/') }}">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ url('/bautizos') }}">Bautizos</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">
                            Editar Bautizo
                        </li>
                    </ol>
                </nav>
            </div>
        </div>
        <!-- end col -->
    </div>
    <!-- end row -->
</div>
<!-- ========== title-wrapper end ========== -->
<div class="icons-wrapper">
    <div class="row">
        <div class="col-12">
            <div class="card-style">

                @include('bautizos.form', [
                    'action' => route('bautizos.update', $sacramento->id),
                    'method' => 'PUT',
                    'buttonText' => 'Actualizar Bautizo',
                    'sacramento' => $sacramento
                ])
            </div>
        </div>
    </div>
</div>
@endsection
