@extends('layouts.admin')

@section('title', 'Control de expedientes')
@section('heading', 'Control de expedientes')

@section('content')
    <h1 class="h4 mb-3">Control entrada y salida de expedientes</h1>
    <div class="row g-3">
        <div class="col-md-6">
            <a href="{{ route('control-expedientes.entrada') }}" class="card border-0 shadow-sm text-decoration-none h-100">
                <div class="card-body">
                    <h2 class="h5 text-dark">Control Entrada</h2>
                    <p class="text-secondary mb-0">Acceder al control de entrada de expedientes.</p>
                </div>
            </a>
        </div>
        <div class="col-md-6">
            <a href="{{ route('control-expedientes.salida') }}" class="card border-0 shadow-sm text-decoration-none h-100">
                <div class="card-body">
                    <h2 class="h5 text-dark">Control Salida</h2>
                    <p class="text-secondary mb-0">Acceder al control de salida de expedientes.</p>
                </div>
            </a>
        </div>
    </div>
@endsection
