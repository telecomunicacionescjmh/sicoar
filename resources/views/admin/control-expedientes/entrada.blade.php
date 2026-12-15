@extends('layouts.admin')

@section('title', 'Control Entrada')
@section('heading', 'Control Entrada')

@section('content')
    <div class="container-fluid px-0">
        <section class="card border-secondary-subtle shadow-sm mx-auto" style="max-width: 900px;">
            <div class="card-header bg-white text-uppercase small fw-semibold py-3">
                Registro de entrega de expedientes
            </div>

            <div class="card-body">
                <fieldset class="border rounded p-3 mb-3">
                    <legend class="float-none w-auto px-2 fs-6 mb-0">Control de salida de expediente</legend>
                    <div class="row g-3 align-items-center">
                        <div class="col-md-6">
                            <label for="fechaEntrada" class="form-label">Fecha de entrada:</label>
                            <input id="fechaEntrada" type="date" class="form-control" value="{{ now()->format('Y-m-d') }}">
                        </div>
                        <div class="col-md-6">
                            <label for="personalEntrega" class="form-label">Personal:</label>
                            <input id="personalEntrega" type="text" class="form-control" value="{{ auth()->user()->name }}" readonly>
                        </div>
                    </div>
                </fieldset>

                <fieldset class="border rounded p-3 mb-3">
                    <legend class="float-none w-auto px-2 fs-6 mb-2">Seleccione el tipo de búsqueda</legend>
                    <div class="row g-3">
                        <div class="col-md-3">
                            <div class="border rounded p-3 h-100 d-flex flex-column justify-content-center gap-4">
                                <label class="form-check d-flex align-items-center gap-2 mb-0">
                                    <input class="form-check-input mt-0" type="radio" name="tipoBusqueda" value="fecha">
                                    <span>Fecha de salida de expediente</span>
                                </label>
                                <label class="form-check d-flex align-items-center gap-2 mb-0">
                                    <input class="form-check-input mt-0" type="radio" name="tipoBusqueda" value="personal">
                                    <span>Personal</span>
                                </label>
                            </div>
                        </div>

                        <div class="col-md-9">
                            <div class="border rounded p-3 mb-3">
                                <div class="row g-2 align-items-center">
                                    <label for="fechaSalida" class="col-sm-4 col-form-label">Fecha de salida:</label>
                                    <div class="col-sm-5">
                                        <input id="fechaSalida" type="date" class="form-control">
                                    </div>
                                    <div class="col-sm-3 text-sm-end">
                                        <button type="button" class="btn btn-secondary">Buscar</button>
                                    </div>
                                </div>
                            </div>

                            <div class="border rounded p-3">
                                <div class="row g-2 align-items-center mb-2">
                                    <label for="areaBusqueda" class="col-sm-2 col-form-label">Área:</label>
                                    <div class="col-sm-10">
                                        <select id="areaBusqueda" class="form-select">
                                            <option value="">Seleccione un área</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row g-2 align-items-center">
                                    <label for="solicitanteBusqueda" class="col-sm-2 col-form-label">Solicitante:</label>
                                    <div class="col-sm-10">
                                        <select id="solicitanteBusqueda" class="form-select">
                                            <option value="">Seleccione un solicitante</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="text-sm-end mt-2">
                                    <button type="button" class="btn btn-secondary">Buscar</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </fieldset>

                <fieldset class="border rounded p-3">
                    <legend class="float-none w-auto px-2 fs-6 mb-2">Expedientes</legend>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col">Expediente</th>
                                    <th scope="col">Nombre completo</th>
                                    <th scope="col">Fecha salida</th>
                                    <th scope="col" class="text-center">Seleccionar</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td colspan="4" class="text-center text-secondary py-4">Los resultados de búsqueda aparecerán aquí.</td>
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
