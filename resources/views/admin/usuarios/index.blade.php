
@extends('layouts.admin')

@section('title', 'Gestión de usuarios')
@section('heading', 'Gestión de usuarios')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Usuarios registrados</h1>
        <p class="text-secondary mb-0">
            Consulta las cuentas y administra sus permisos.
        </p>
    </div>
    <span class="badge text-bg-secondary">
        {{ $usuarios->total() }} usuarios
    </span>
    <a href="{{ route('usuarios.crear') }}" class="btn btn-primary">
        + Nuevo usuario
    </a>
</div>

<form method="GET" action="{{ route('usuarios.index') }}" class="mb-3">
    <div class="input-group">
        <input type="search" name="buscar" class="form-control"
            placeholder="Buscar por número de expediente..."
            value="{{ $buscar }}">
        <button class="btn btn-outline-primary" type="submit">
            Buscar
        </button>
        <a href="{{ route('usuarios.index') }}"
            class="btn btn-outline-secondary">Limpiar</a>
    </div>
</form>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-primary">
                <tr>
                    <th>Nombre</th>
                    <th>Area</th>
                    <th>Correo electrónico</th>
                    <th>Usuario</th>
                    <th>Estatus</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($usuarios as $usuario)
                    <tr>
                        <td>{{ $usuario->nombre }} {{ $usuario->apaterno }} {{ $usuario->amaterno }}</td>
                        <td>{{ $usuario->area->nombre_area ?? 'No asignada' }}</td>
                        <td>{{ $usuario->email }}</td>
                        <td>{{ $usuario->usuario }}</td>
                        <td>{{ $usuario->vstatus }}</td>
                        <td>
                            <div class="d-flex flex-wrap gap-1">
                                @if(auth()->user()->isAdmin())
                                    <a href="{{ route('usuarios.editar', $usuario) }}"
                                        class="btn btn-sm btn-outline-primary">
                                        Editar
                                    </a>

                                    <form action="{{ route('usuarios.eliminar', $usuario) }}"
                                        method="POST"
                                        onsubmit="return confirm('¿Eliminar este usuario?')">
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
                        <td colspan="4" class="text-center py-4">
                            No hay usuarios registrados.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($usuarios->hasPages())
        <div class="card-body border-top">
            {{ $usuarios->links() }}
        </div>
    @endif
</div>
@endsection
