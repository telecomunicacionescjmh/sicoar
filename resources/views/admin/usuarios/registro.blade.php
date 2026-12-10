
@extends('layouts.admin')

@section('title', 'Nuevo Usuario')

@section('content')
 <script type="text/javascript">
    // validaciones numeros y guion
    function numerosguion(e)
    {
      key = e.keyCode || e.which;
        tecla = String.fromCharCode(key).toLowerCase();
        letras = "0123456789";
        especiales = [45];
     
        tecla_especial = false
        for(var i in especiales)
        {
          if(key == especiales[i])
          {
             tecla_especial = true;
             break;
          } 
        }       
        if(letras.indexOf(tecla)==-1 && !tecla_especial)
            return false;
    }

    
 </script>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h1 class="h4 mb-0">Registrar Usuario</h1>
            </div>

            <div class="card-body p-4">
                <form action="{{ route('usuarios.guardar') }}" method="POST" name="registro">
                    @csrf
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="nombre" class="form-label">Nombre *</label>
                            <div class="input-group">            
                                <input type="text" id="nombre" name="nombre" class="form-control @error('nombre') is-invalid @enderror"
                                    value="{{ old('nombre') }}" required>
                                @error('nombre')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="apaterno" class="form-label">Primer Apellido *</label>
                            <div class="input-group">            
                                <input type="text" id="apaterno" name="apaterno" class="form-control @error('apaterno') is-invalid @enderror"
                                    value="{{ old('apaterno') }}" required>
                                @error('apaterno')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="amaterno" class="form-label">Segundo Apellido *</label>
                            <div class="input-group">
                                <input type="text" id="amaterno" name="amaterno" class="form-control @error('amaterno') is-invalid @enderror"
                                    value="{{ old('amaterno') }}" required>
                                @error('amaterno')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div> 
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label" for="email">Correo electrónico</label>
                            <div class="input-group">            
                                <input class="form-control" type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="email" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>                        
                        <div class="col-md-4 mb-3">
                            <label for="usuario" class="form-label">Usuario *</label>
                            <div class="input-group">
                                <input type="text" id="usuario" name="usuario" class="form-control @error('usuario') is-invalid @enderror"
                                    value="{{ old('usuario') }}" required>
                                @error('usuario')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label" for="password">Contraseña</label>
                            <div class="input-group">            
                                <input class="form-control" type="password" id="password" name="password" autocomplete="new-password" required>                            
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                          <label class="form-label" for="area_id">Área *</label>
                          <div class="input-group">
                              <select name="area_id" id="area_id" class="form-control" required>
                                  <option value="">SELECCIONE UNA OPCIÓN</option>
                                  @foreach($areas as $area)
                                      <option value="{{ $area->id }}"
                                          {{ old('area_id') == $area->id ? 'selected' : '' }}>
                                          {{ $area->nombre_area }}
                                      </option>
                                  @endforeach
                              </select>
                              @error('area_id')
                                  <div class="invalid-feedback">{{ $message }}</div>
                              @enderror
                          </div>
                      </div>                      
                        <div class="col-md-4 mb-3">
                            <label for="usuario" class="form-label">Rol *</label>
                            <div class="input-group">
                                <select name="nivel_permiso_id" id="nivel_permiso_id" class="form-control" required>
                                  <option value="">SELECCIONE UNA OPCIÓN</option>
                                  @foreach($nivel_permisos as $nivel_permiso)
                                      <option value="{{ $nivel_permiso->id }}"
                                          {{ old('nivel_permiso_id') == $nivel_permiso->id ? 'selected' : '' }}>
                                          {{ $nivel_permiso->nivelpermiso }}
                                      </option>
                                  @endforeach
                              </select>

                                @error('nivel_permisos')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label" for="vstatus">Estatus</label>
                            <div class="input-group">            
                                <select name="vstatus" id="vstatus" class="form-control" required>
                                    <option value="">SELECCIONE UNA OPCIÓN</option>
                                    <option value="ACTIVO">ACTIVO</option>
                                    <option value="DESACTIVADO">DESACTIVADO</option>
                                </select>
                                @error('vstatus')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">
                            Guardar usuario
                        </button>
                        <a href="{{ route('usuarios.index') }}"
                            class="btn btn-outline-secondary">
                            Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
