
@extends('layouts.admin')

@section('title', 'Lista de Areas')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h3 mb-1">Areas</h1>
        <p class="text-secondary mb-0">Administra tus áreas.</p>
    </div>

    <a href="{{ route('areas.crear') }}" class="btn btn-primary">
        + Nueva área
    </a>
</div>

<form method="GET" action="{{ route('areas.index') }}" class="mb-3">
    <div class="input-group">
        <input type="search" name="buscar" class="form-control"
            placeholder="Buscar por nombre..."
            value="{{ $buscar }}">
        <button class="btn btn-outline-primary" type="submit">
            Buscar
        </button>
        <a href="{{ route('areas.index') }}"
            class="btn btn-outline-secondary">Limpiar</a>
    </div>
</form>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-primary">
                <tr>
                    <th>ID</th>
                    <th>Área</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($areas as $key =>$area)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>
                            <div class="fw-semibold">{{ $area->nombre_area }}</div>
                        </td>                        
                        <td>
                            <div class="d-flex flex-wrap gap-1">
                                <a href="{{ route('areas.mostrar', $area) }}"
                                    class="btn btn-sm btn-outline-info">
                                    Ver
                                </a>
                                @if(auth()->user()->isAdmin())
                                    <a href="{{ route('areas.editar', $area) }}"
                                        class="btn btn-sm btn-outline-primary">
                                        Editar
                                    </a>

                                    <form action="{{ route('areas.eliminar', $area) }}"
                                        method="POST"
                                        onsubmit="return confirm('¿Eliminar esta área?')">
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
                            <p class="mb-2">No se encontraron áreas.</p>
                            @auth
                                @if(auth()->user()->isAdmin())
                                    <a href="{{ route('areas.create') }}"
                                    class="btn btn-primary">
                                        + Nueva área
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
    {{ $areas->links('pagination::bootstrap-5') }}
</div>
@endsection
