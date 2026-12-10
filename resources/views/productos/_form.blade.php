
<div class="mb-3">
    <label for="nombre" class="form-label">Nombre *</label>
    <input type="text" id="nombre" name="nombre"
        class="form-control @error('nombre') is-invalid @enderror"
        value="{{ old('nombre', $producto?->nombre) }}"
        maxlength="150" required>
    @error('nombre')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="descripcion" class="form-label">Descripción</label>
    <textarea id="descripcion" name="descripcion" rows="4"
        class="form-control @error('descripcion') is-invalid @enderror">{{ old('descripcion', $producto?->descripcion) }}</textarea>
    @error('descripcion')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="precio" class="form-label">Precio *</label>
        <div class="input-group">
            <span class="input-group-text">$</span>
            <input type="number" id="precio" name="precio"
                class="form-control @error('precio') is-invalid @enderror"
                value="{{ old('precio', $producto?->precio) }}"
                min="0" max="99999999.99" step="0.01" required>
            @error('precio')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="col-md-6 mb-3">
        <label for="stock" class="form-label">Stock *</label>
        <input type="number" id="stock" name="stock"
            class="form-control @error('stock') is-invalid @enderror"
            value="{{ old('stock', $producto?->stock ?? 0) }}"
            min="0" max="4294967295" step="1" required>
        @error('stock')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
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
