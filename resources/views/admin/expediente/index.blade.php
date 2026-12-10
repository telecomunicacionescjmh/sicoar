
@extends('layouts.admin')

@section('title', 'Lista de Expedientes')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h3 mb-1">Expedientes</h1>
        <p class="text-secondary mb-0">Administra tus expedientes.</p>
    </div>

    <a href="{{ route('expedientes.crear') }}" class="btn btn-primary">
        + Nuevo expediente
    </a>
</div>

<form method="GET" action="{{ route('expedientes.index') }}" class="mb-3">    
    <div class="row mb-3">
        <div class="col-md-4">
            <div class="form-group row">
                <label for="vchNombre" class="col-sm-4 col-form-label">Nombre</label>
                <div class="col-sm-6">
                    <input type="text" id="vchNombre" name="vchNombre" class="form-control" value="{{ old('vchNombre', $vchNombre) }}">
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group row">
                <label for="vchApaterno" class="col-sm-4 col-form-label">Primer Apellido</label>
                <div class="col-sm-6">
                    <input type="text" id="vchApaterno" name="vchApaterno" class="form-control" value="{{ old('vchApaterno', $vchApaterno) }}">
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group row">
                <label for="vchAmaterno" class="col-sm-4 col-form-label">Segundo Apellido</label>
                <div class="col-sm-6">
                    <input type="text" id="vchAmaterno" name="vchAmaterno" class="form-control" value="{{ old('vchAmaterno', $vchAmaterno) }}">
                </div>
            </div>
        </div>
    </div>
    <div class="row mb-3">
        <div class="col-md-4">
            <div class="form-group row">
                <label for="vchNo_expediente" class="col-sm-4 col-form-label">Número de Expediente</label>
                <div class="col-sm-6">
                <input type="text" id="vchNo_expediente" name="vchNo_expediente" class="form-control" value="{{ old('vchNo_expediente', $vchNo_expediente) }}">    
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group row">
                <div class="col-sm-6">
                    <button class="btn btn-outline-primary" type="submit"> Buscar </button>
                    <a href="{{ route('expedientes.index') }}" class="btn btn-outline-secondary">Limpiar</a>
                </div>
            </div>
        </div> 
    </div>
    <div class="input-group">        
        
    </div>
</form>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-primary">
                <tr>
                    <th>No.</th>
                    <th>No expediente</th>
                    <th>Nombre Completo</th>
                    <th>Fecha de Ingreso archivo</th>
                    <th>Persona quien registro ingreso</th>
                    <th>Persona quien tiene el expediente</th>
                    <th>Fecha ultimo Movimiento</th>
                    <th>Estado</th>
                    <th>Fecha Cierre Expediente</th>
                    <th>Estatus cierre expediente</th>
                    <th>Personal quien cerró expediente</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($expedientes as $key =>$expediente)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>
                            <div class="fw-semibold">{{ $expediente->vchNo_expediente }}</div>
                        </td>   
                        <td>
                            <div class="fw-semibold">{{ $expediente->vchNombre }} {{ $expediente->vchApaterno }} {{ $expediente->vchAmaterno }}</div>
                        </td> 
                        <td>
                            <div class="fw-semibold">{{ $expediente->dtfechaingresoarchivo }}</div>
                        </td> 
                        <td>
                            <div class="fw-semibold">{{ $expediente->nombre_ingresador }} {{ $expediente->apaterno_ingresador }} {{ $expediente->amaterno_ingresador }}</div>
                        </td> 
                        <td>
                            <div class="fw-semibold">{{ $expediente->nombre_perquientieneexp }} {{ $expediente->apaterno_perquientieneexp }} {{ $expediente->amaterno_perquientieneexp }}</div>
                        </td>                         
                        <td>
                            <div class="fw-semibold">{{ $expediente->dtfechastatus }}</div>
                        </td> 
                        <td>
                            <div class="fw-semibold">{{ $expediente?->vchestado }}</div>
                        </td> 
                        <td>
                            <div class="fw-semibold">{{ $expediente?->fechadecierreexpediente }}</div>
                        </td> 
                        <td>
                            <div class="fw-semibold">{{ $expediente?->vchNombre_statusexp }}</div>
                        </td> 
                        <td>
                            <div class="fw-semibold">{{ $expediente?->nombrepers_cierreexpediente }}</div>
                        </td>                      
                        <td>
                            <div class="d-flex flex-wrap gap-1">
                                <a href="{{ route('expedientes.mostrar', $expediente) }}"
                                    class="btn btn-sm btn-outline-info">
                                    Ver
                                </a>
                                @if(auth()->user()->isAdmin())
                                    <a href="{{ route('expedientes.editar', $expediente) }}"
                                        class="btn btn-sm btn-outline-primary">
                                        Editar
                                    </a>

                                    <form action="{{ route('expedientes.eliminar', $expediente) }}"
                                        method="POST"
                                        onsubmit="return confirm('¿Eliminar este expediente?')">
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
                            <p class="mb-2">No se encontraron Expedientes.</p>
                            {{-- @auth
                                @if(auth()->user()->isAdmin())
                                    <a href="{{ route('expedientes.crear') }}"
                                        class="btn btn-primary">
                                        + Nuevo expediente
                                    </a>
                                @endif
                            @endauth --}}
                            
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $expedientes->links('pagination::bootstrap-5') }}
</div>
@endsection
