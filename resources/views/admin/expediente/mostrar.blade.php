
@extends('layouts.admin')

@section('title', 'Detalle del Expediente')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between">
                <h1 class="h4 mb-0">Detalle del expediente</h1>
                <span class="badge text-bg-secondary">
                    No. expediente: {{ $expediente->vchNo_expediente }}
                </span>
            </div>            
            <div class="card-body p-4">
                <h2 class="h3">Usuaria: {{ $expediente->vchNombre }} {{ $expediente->vchApaterno }} {{ $expediente->vchAmaterno }}</h2>
                <hr>                
                <div class="row">
                    <div class="col-sm-6 mb-3">
                        <div class="text-secondary small">Nombre y Fecha Ingreso Archivo</div>
                        <div class="fs-4 fw-semibold">
                           Nombre: {{ $expediente->nombre_ingresador }} {{ $expediente->apaterno_ingresador }} {{ $expediente->amaterno_ingresador }} <br>
                           Fecha: {{ $expediente->dtfechaingresoarchivo }}
                        </div>
                    </div>

                    <div class="col-sm-6 mb-3">
                        <div class="text-secondary small">Estado</div>
                        <div class="fs-4 fw-semibold">
                            {{ $expediente->vchestado }}
                        </div>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-sm-6 mb-3">
                        <div class="text-secondary small">Persona que tiene el expediente</div>
                        <div class="fs-4 fw-semibold">
                           Nombre: {{ $expediente->nombre_perquientieneexp }} {{ $expediente->apaterno_perquientieneexp }} {{ $expediente->amaterno_perquientieneexp }} <br>                           
                        </div>
                    </div>

                    <div class="col-sm-6 mb-3">
                        <div class="text-secondary small">Fecha de Movimiento</div>
                        <div class="fs-4 fw-semibold">
                            {{ $expediente->dtfechastatus }}
                        </div>
                    </div>
                </div>
                <hr>
                <div class="text-secondary small">
                    Creado: {{ $expediente->created_at->format('d/m/Y H:i') }}
                </div>
                
                <div class="d-flex gap-2 mt-4">
                    <a href="{{ route('expedientes.editar', $expediente) }}"
                        class="btn btn-primary">
                        Editar
                    </a>
                    <a href="{{ route('expedientes.index') }}"
                        class="btn btn-outline-secondary">
                        Volver al listado
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
