
@extends('layouts.admin')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')

@section('content')
<div class="mb-4">
    <h1 class="h3 fw-bold">Bienvenido, {{ auth()->user()->name }}</h1>
    <p class="text-secondary">
        Resumen general del inventario.
    </p>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-secondary">Total de productos</div>
                <div class="display-6 fw-bold text-primary">
                    {{ number_format($totalProductos) }}
                </div>
                <a href="{{ route('productos.index') }}"
                    class="small">Consultar productos</a>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-secondary">Unidades en inventario</div>
                <div class="display-6 fw-bold text-success">
                    {{ number_format($totalStock) }}
                </div>
                <span class="small text-secondary">Suma de existencias</span>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-secondary">Valor del inventario</div>
                <div class="h2 fw-bold">
                    ${{ number_format((float) $valorInventario, 2) }}
                </div>
                <span class="small text-secondary">Precio por unidades</span>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between">
        <h2 class="h5 mb-0">Productos recientes</h2>
        <a href="{{ route('productos.index') }}" class="small">
            Ver todos
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Producto</th>
                    <th>Precio</th>
                    <th>Stock</th>
                    <th>Detalle</th>
                </tr>
            </thead>
            <tbody>
                @forelse($productosRecientes as $producto)
                    <tr>
                        <td>{{ $producto->nombre }}</td>
                        <td>${{ number_format((float) $producto->precio, 2) }}</td>
                        <td>{{ $producto->stock }}</td>
                        <td>
                            <a href="{{ route('productos.show', $producto) }}"
                                class="btn btn-sm btn-outline-primary">Ver</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-4">
                            Aún no hay productos registrados.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
