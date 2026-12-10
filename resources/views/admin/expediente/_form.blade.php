    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="vchNo_expediente" class="form-label">No Expediente *</label>
            <div class="input-group">
                <input type="text" id="vchNo_expediente" name="vchNo_expediente" class="form-control @error('vchNo_expediente') is-invalid @enderror"
                    value="{{ old('vchNo_expediente', $expediente?->vchNo_expediente) }}" placeholder="0-0000" maxlength="10" 
                    onkeypress="return numerosguion(event)" onBlur="return cadenadetexto(this)" required>

                
                @error('vchNo_expediente')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
        <div class="col-md-6 mb-3">
            <label for="dtfechaingresoarchivo" class="form-label">Fecha de Ingreso al Archivo *</label>
            <div class="input-group">
                <input type="date" id="dtfechaingresoarchivo" name="dtfechaingresoarchivo" class="form-control @error('dtfechaingresoarchivo') is-invalid @enderror"
                    value="{{ old('dtfechaingresoarchivo', $expediente?->dtfechaingresoarchivo) }}" max="{{ date('Y-m-d') }}" required>
                @error('dtfechaingresoarchivo')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-4 mb-3">
            <label for="vchNombre" class="form-label">Nombre *</label>
            <div class="input-group">            
                <input type="text" id="vchNombre" name="vchNombre" class="form-control @error('vchNombre') is-invalid @enderror"
                    value="{{ old('vchNombre', $expediente?->vchNombre) }}" required>
                @error('vchNombre')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <label for="vchApaterno" class="form-label">Primer Apellido *</label>
            <div class="input-group">            
                <input type="text" id="vchApaterno" name="vchApaterno" class="form-control @error('vchApaterno') is-invalid @enderror"
                    value="{{ old('vchApaterno', $expediente?->vchApaterno) }}" required>
                @error('vchApaterno')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <label for="vchAmaterno" class="form-label">Segundo Apellido *</label>
            <div class="input-group">
                <input type="text" id="vchAmaterno" name="vchAmaterno" class="form-control @error('vchAmaterno') is-invalid @enderror"
                    value="{{ old('vchAmaterno', $expediente?->vchAmaterno) }}" required>
                @error('vchAmaterno')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div> 
    </div>   
    
    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="vchestado" class="form-label">Estado *</label>
            <div class="input-group">
                @if($expediente?->vchestado == 'Prestado')
                    <input type="hidden" name="vchestado" id="vchestado" value="{{ $expediente?->vchestado }}"> <h4>{{ $expediente?->vchestado }}</h4>
                @else
                    <select name="vchestado" id="vchestado" class="form-control" required>
                        <option value="">SELECCIONE UNA OPCIÓN</option>
                        <option value="Disponible" {{ old('vchestado', $expediente?->vchestado) == 'Disponible' ? 'selected' : '' }}>Disponible</option>
                        <option value="Extraviado" {{ old('vchestado', $expediente?->vchestado) == 'Extraviado' ? 'selected' : '' }}>Extraviado</option>
                        <option value="No ingresado" {{ old('vchestado', $expediente?->vchestado) == 'No ingresado' ? 'selected' : '' }}>No ingresado</option>
                    </select>
                @endif
                @error('vchestado')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div> 
    </div>

@if ($errors->any())
    <div class="alert alert-danger">
        <strong>Revisa los datos:</strong>
        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
