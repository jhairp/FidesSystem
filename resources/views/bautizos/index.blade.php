@php use Carbon\Carbon; @endphp
@extends('layouts.app')

@section('content')
<style>
.status-btn {
    padding: 6px 16px;
    border-radius: 20px;
    font-size: 13px;
    cursor: pointer;
    border: none;
    font-weight: 500;
    transition: all 0.3s ease;
}
</style>

<!-- ========== title-wrapper start ========== -->

<div class="title-wrapper pt-30">
    <div class="row align-items-center">
        <div class="col-md-6">
            <div class="title">
                <h2>Bautizos</h2>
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
                        <li class="breadcrumb-item active" aria-current="page">
                            Bautizos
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
                <div class="title d-flex justify-content-between align-items-center mb-3">
                    <div class="left">
                        <h6 class="text-medium mb-0">Lista de Bautizos</h6>
                    </div>
                    <a href="{{ route('bautizos.create') }}" class="btn btn-primary">Nuevo Bautizo</a>
                </div>
                <!-- End Title -->
                <table class="table mt-3">
                    <thead>
                        <tr>
                            <th style="width: 200px;">
                                <h6 class="text-sm text-medium">
                                    Persona <i class="lni lni-arrows-vertical"></i>
                                </h6>
                            </th>
                            <th style="width: 230px;">
                                <h6 class="text-sm text-medium">
                                    Parroquia <i class="lni lni-arrows-vertical"></i>
                                </h6>
                            </th>
                            <th style="width: 100px;" class="text-center">
                                <h6 class="text-sm text-medium">
                                    Libro <i class="lni lni-arrows-vertical"></i>
                                </h6>
                            </th>
                            <th style="width: 100px;" class="text-center">
                                <h6 class="text-sm text-medium">
                                    Pagina <i class="lni lni-arrows-vertical"></i>
                                </h6>
                            </th>
                            <th style="width: 100px;" class="text-center">
                                <h6 class="text-sm text-medium">
                                    Partida <i class="lni lni-arrows-vertical"></i>
                                </h6>
                            </th>
                            <th style="width: 180px;" class="text-center">
                                <h6 class="text-sm text-medium">
                                    Fecha <i class="lni lni-arrows-vertical"></i>
                                </h6>
                            </th>
                            <th style="width: 80px;">
                                <h6 class="text-sm text-medium text-end">
                                    Acciones
                                </h6>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($sacramentos as $s)
                            <tr>
                                <td><p class="text-sm mb-0">{{ $s->persona->nom_per }}</p>
                                </td>
                                <td><p class="text-sm mb-0">{{ $s->parroquia->nom_par }}</p>
                                </td>
                                <td class="text-center"><p class="text-sm mb-0">{{ $s->libro->num_lib_lib ?? '-' }}</p>
                                </td>
                                <td class="text-center"><p class="text-sm mb-0">{{ $s->libro->num_pag_lib ?? '-' }}</p>
                                </td>
                                <td class="text-center"><p class="text-sm mb-0">{{ $s->libro->num_par_lib ?? '-' }}</p>
                                </td>
                                <td class="text-center"><p class="text-sm mb-0">
                                        {{ Carbon::parse($s->fecha_sac)->locale('es')->translatedFormat('d \d\e F \d\e Y') }}
                                    </p>
                                </td>
                                <td class="align-middle">
                                    <div class="d-flex justify-content-center ps-5 align-items-center gap-3" style="height: 100%;">
                                        {{-- Botón PDF --}}
                                        <a href="{{ route('bautizos.certificado', $s->id) }}"
                                        target="_blank"
                                        class="btn p-0 border-0 bg-transparent"
                                        style="font-size: 20px; color: #6c757d;"> {{-- plomo --}}
                                            <i class="lni lni-printer"></i>
                                        </a>

                                        {{-- Botón Editar --}}
                                        <a href="{{ route('bautizos.edit', $s->id) }}"
                                        class="btn p-0 border-0 bg-transparent"
                                        style="font-size: 20px; color: #F4A100;">
                                            <i class="lni lni-pencil"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
