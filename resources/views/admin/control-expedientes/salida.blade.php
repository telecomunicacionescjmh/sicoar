@extends('layouts.admin')

@section('title', 'Control Salida')
@section('heading', 'Control Salida')

@section('content')
    <div class="container-fluid px-0">
        <section class="card border-secondary-subtle shadow-sm mx-auto" style="max-width: 900px;">
            <div class="card-header bg-white text-uppercase small fw-semibold py-3">
                Registro de préstamo de expediente
            </div>

            <div class="card-body">
                <fieldset class="border rounded p-3 mb-3">
                    <legend class="float-none w-auto px-2 fs-6 mb-0">Control de salida de expediente</legend>
                    <div class="row g-3 align-items-center mb-3">
                        <div class="col-md-6">
                            <label for="fechaSalidaPrestamo" class="form-label">Fecha de salida:</label>
                            <input id="fechaSalidaPrestamo" type="date" class="form-control" value="{{ now()->format('Y-m-d') }}">
                        </div>
                        <div class="col-md-6">
                            <label for="personalPrestamo" class="form-label">Personal:</label>
                            <input id="personalPrestamo" type="text" class="form-control" value="{{ auth()->user()->name }}" readonly>
                        </div>
                    </div>
                    <div class="row g-3 align-items-center">
                        <div class="col-md-6">
                            <label for="areaPrestamo" class="form-label">Área:</label>
                            <select id="areaPrestamo" class="form-select">
                                <option value="">Seleccione un área</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="solicitantePrestamo" class="form-label">Solicitante:</label>
                            <select id="solicitantePrestamo" class="form-select">
                                <option value="">Seleccione un solicitante</option>
                            </select>
                        </div>
                    </div>
                </fieldset>

                <fieldset class="border rounded p-3 mb-3">
                    <legend class="float-none w-auto px-2 fs-6 mb-0">Control de salida de expediente</legend>
                    <div class="row g-3 align-items-end">
                        <div class="col-md-4">
                            <label for="numeroExpediente" class="form-label">No. Expediente:</label>
                            <div class="input-group">
                                <input id="numeroExpediente" type="text" class="form-control">
                                <button type="button" class="btn btn-outline-secondary" aria-label="Buscar expediente">🔍</button>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label for="nombreExpediente" class="form-label">Nombre:</label>
                            <input id="nombreExpediente" type="text" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label for="apellidoPaterno" class="form-label">A. Paterno:</label>
                            <input id="apellidoPaterno" type="text" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label for="apellidoMaterno" class="form-label">A. Materno:</label>
                            <input id="apellidoMaterno" type="text" class="form-control">
                        </div>
                    </div>
                </fieldset>

                <fieldset class="border rounded p-3 mb-3">
                    <legend class="float-none w-auto px-2 fs-6 mb-2">Control de salida de expediente</legend>
                    <div class="d-flex flex-wrap gap-2">
                        <button type="button" class="btn btn-outline-secondary">Agregar ＋</button>
                        <button type="button" class="btn btn-outline-secondary">Quitar ×</button>
                        <button type="button" class="btn btn-outline-primary">Nuevo ＋</button>
                    </div>
                </fieldset>

                <fieldset class="border rounded p-3">
                    <legend class="float-none w-auto px-2 fs-6 mb-2">Control de salida de expediente</legend>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col">No. Expediente</th>
                                    <th scope="col">Nombre</th>
                                    <th scope="col">A. Paterno</th>
                                    <th scope="col">A. Materno</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td colspan="4" class="text-center text-secondary py-4">Los expedientes agregados aparecerán aquí.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="d-flex justify-content-end mt-3">
                        <button type="button" class="btn btn-primary">Guardar</button>
                    </div>
                </fieldset>
            </div>
        </section>
    </div>
@endsection
