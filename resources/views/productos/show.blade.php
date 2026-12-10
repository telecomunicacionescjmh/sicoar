
@extends('layouts.admin')

@section('title', 'Detalle del producto')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between">
                <h1 class="h4 mb-0">Detalle del producto</h1>
                <span class="badge text-bg-secondary">
                    ID: {{ $producto->id }}
                </span>
            </div>

            <div class="card-body p-4">
                <h2 class="h3">{{ $producto->nombre }}</h2>

                <p class="text-secondary">
                    {{ $producto->descripcion ?: 'Sin descripción.' }}
                </p>

                <hr>

                <div class="row">
                    <div class="col-sm-6 mb-3">
                        <div class="text-secondary small">Precio</div>
                        <div class="fs-4 fw-semibold">
                            ${{ number_format((float) $producto->precio, 2) }}
                        </div>
                    </div>

                    <div class="col-sm-6 mb-3">
                        <div class="text-secondary small">Stock disponible</div>
                        <div class="fs-4 fw-semibold">
                            {{ $producto->stock }} unidades
                        </div>
                    </div>
                </div>

                <div class="text-secondary small">
                    Creado: {{ $producto->created_at->format('d/m/Y H:i') }}
                </div>

                <div class="d-flex gap-2 mt-4">
                    <a href="{{ route('productos.edit', $producto) }}"
                        class="btn btn-primary">
                        Editar
                    </a>
                    <a href="{{ route('productos.index') }}"
                        class="btn btn-outline-secondary">
                        Volver al listado
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
