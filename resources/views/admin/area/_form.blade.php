
<div class="mb-3">
    <label for="nombre_area" class="form-label">Nombre *</label>
    <input type="text" id="nombre_area" name="nombre_area" class="form-control @error('nombre_area') is-invalid @enderror" value="{{ old('nombre_area', $area?->nombre_area) }}" maxlength="150" required>
    @error('nombre_area')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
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
