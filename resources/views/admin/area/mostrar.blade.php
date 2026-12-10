
@extends('layouts.admin')

@section('title', 'Detalle del área')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between">
                <h1 class="h4 mb-0">Detalle del área</h1>
                <span class="badge text-bg-secondary">
                    ID: {{ $area->id }}
                </span>
            </div>

            <div class="card-body p-4">
                <h2 class="h3">{{ $area->nombre_area }}</h2>                
                <hr>
                <div class="text-secondary small">
                    Creado: {{ $area->created_at->format('d/m/Y H:i') }}
                </div>

                <div class="d-flex gap-2 mt-4">
                    <a href="{{ route('areas.editar', $area) }}"
                        class="btn btn-primary">
                        Editar
                    </a>
                    <a href="{{ route('areas.index') }}"
                        class="btn btn-outline-secondary">
                        Volver al listado
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
