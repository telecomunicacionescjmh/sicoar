
@extends('layouts.admin')

@section('title', 'Lista de productos')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h3 mb-1">Productos</h1>
        <p class="text-secondary mb-0">Administra tu inventario.</p>
    </div>

    <a href="{{ route('productos.create') }}" class="btn btn-primary">
        + Nuevo producto
    </a>
</div>

<form method="GET" action="{{ route('productos.index') }}" class="mb-3">
    <div class="input-group">
        <input type="search" name="buscar" class="form-control"
            placeholder="Buscar por nombre..."
            value="{{ $buscar }}">
        <button class="btn btn-outline-primary" type="submit">
            Buscar
        </button>
        <a href="{{ route('productos.index') }}"
            class="btn btn-outline-secondary">Limpiar</a>
    </div>
</form>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-primary">
                <tr>
                    <th>ID</th>
                    <th>Producto</th>
                    <th>Precio</th>
                    <th>Stock</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($productos as $producto)
                    <tr>
                        <td>{{ $producto->id }}</td>
                        <td>
                            <div class="fw-semibold">{{ $producto->nombre }}</div>
                            <small class="text-secondary">
                                {{ Str::limit($producto->descripcion ?? '', 60) }}
                            </small>
                        </td>
                        <td>${{ number_format((float) $producto->precio, 2) }}</td>
                        <td>
                            <span class="badge {{ $producto->stock > 0 ? 'text-bg-success' : 'text-bg-danger' }}">
                                {{ $producto->stock }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex flex-wrap gap-1">
                                <a href="{{ route('productos.show', $producto) }}"
                                    class="btn btn-sm btn-outline-info">
                                    Ver
                                </a>
                                @if(auth()->user()->isAdmin())
                                    <a href="{{ route('productos.edit', $producto) }}"
                                        class="btn btn-sm btn-outline-primary">
                                        Editar
                                    </a>

                                    <form action="{{ route('productos.destroy', $producto) }}"
                                        method="POST"
                                        onsubmit="return confirm('¿Eliminar este producto?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" type="submit">
                                            Eliminar
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <p class="mb-2">No se encontraron productos.</p>
                            @auth
                                @if(auth()->user()->isAdmin())
                                    <a href="{{ route('productos.create') }}"
                                    class="btn btn-primary">
                                        + Nuevo producto
                                    </a>
                                @endif
                            @endauth
                            
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $productos->links('pagination::bootstrap-5') }}
</div>
@endsection
