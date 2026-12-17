@extends('layouts.admin')

@section('title', 'Control Salida')
@section('heading', 'Control Salida')

@php
    $idpersonal = Auth::user()->id;
    $personal = Auth::user();
@endphp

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
                            <span class="d-block small text-secondary fw-semibold mb-1">Personal</span>
                            <output id="personalPrestamo" data-id-personal="{{ $idpersonal }}" class="d-block border-bottom px-1 py-2 fw-medium text-body" style="min-height: 38px;">
                                {{ $personal->nombre . ' ' . $personal->apaterno . ' ' . $personal->amaterno }}
                            </output>
                        </div>
                    </div>
                    <div class="row g-3 align-items-center">
                        <div class="col-md-6">
                            <label for="areaPrestamo" class="form-label">Área:</label>
                            <select id="areaPrestamo" name="id_area" class="form-select">
                                <option value="">Seleccione un área</option>
                                @forelse ($areas as $area)
                                    <option value="{{ $area->id }}">{{ $area->nombre_area }}</option>
                                @empty
                                    <option value="" disabled>No hay áreas activas</option>
                                @endforelse
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="solicitantePrestamo" class="form-label">Solicitante:</label>
                            <select id="solicitantePrestamo" name="id_pers_solic_exp" class="form-select" disabled>
                                <option value="">Seleccione primero un área</option>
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
                            <span class="d-block small text-secondary fw-semibold mb-1">Nombre</span>
                            <output id="nombreExpediente" class="d-block border-bottom px-1 py-2 text-body" style="min-height: 38px;">—</output>
                        </div>
                        <div class="col-md-4">
                            <span class="d-block small text-secondary fw-semibold mb-1">A. Paterno</span>
                            <output id="apellidoPaterno" class="d-block border-bottom px-1 py-2 text-body" style="min-height: 38px;">—</output>
                        </div>
                        <div class="col-md-4">
                            <span class="d-block small text-secondary fw-semibold mb-1">A. Materno</span>
                            <output id="apellidoMaterno" class="d-block border-bottom px-1 py-2 text-body" style="min-height: 38px;">—</output>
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
    <script>
        const areaPrestamo = document.getElementById('areaPrestamo');
        const solicitantePrestamo = document.getElementById('solicitantePrestamo');
        const solicitantesUrl = @json(route('control-expedientes.salida.solicitantes', ['area' => '__area__']));

        areaPrestamo.addEventListener('change', async () => {
            const areaId = areaPrestamo.value;
            solicitantePrestamo.replaceChildren();

            if (!areaId) {
                solicitantePrestamo.disabled = true;
                solicitantePrestamo.add(new Option('Seleccione primero un área', ''));
                return;
            }

            solicitantePrestamo.disabled = true;
            solicitantePrestamo.add(new Option('Cargando solicitantes…', ''));

            try {
                const url = solicitantesUrl.replace('__area__', encodeURIComponent(areaId));
                const response = await fetch(url, { headers: { Accept: 'application/json' } });

                if (!response.ok) {
                    throw new Error('No se pudieron cargar los solicitantes.');
                }

                const solicitantes = await response.json();
                solicitantePrestamo.replaceChildren();
                solicitantePrestamo.add(new Option('Seleccione un solicitante', ''));

                solicitantes.forEach((persona) => {
                    const nombreCompleto = [persona.nombre, persona.apaterno, persona.amaterno]
                        .filter(Boolean)
                        .join(' ');

                    solicitantePrestamo.add(new Option(nombreCompleto || `Usuario ${persona.id}`, persona.id));
                });

                if (solicitantes.length === 0) {
                    solicitantePrestamo.replaceChildren(new Option('No hay solicitantes activos en esta área', ''));
                }

                solicitantePrestamo.disabled = false;
            } catch (error) {
                solicitantePrestamo.replaceChildren(new Option('Error al cargar solicitantes', ''));
            }
        });
    </script>
@endsection
