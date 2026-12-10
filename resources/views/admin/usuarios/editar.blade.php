
@extends('layouts.admin')

@section('title', 'Editar Usuario')

@section('content')
 
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h1 class="h4 mb-0">Editar Usuario #{{ $user->id }}</h1>
            </div>

            <div class="card-body p-4">
                <form action="{{ route('usuarios.actualizar', $user) }}" method="POST" name="registro">
                    @csrf
                    @method('PUT')

                   <div class="row">
                      <div class="col-md-4 mb-3">
                          <label for="nombre" class="form-label">Nombre *</label>
                          <div class="input-group">            
                              <input type="text" id="nombre" name="nombre" class="form-control @error('nombre') is-invalid @enderror"
                                  value="{{ old('nombre', $user->nombre) }}" required>
                              @error('nombre')
                                  <div class="invalid-feedback">{{ $message }}</div>
                              @enderror
                          </div>
                      </div>
                      <div class="col-md-4 mb-3">
                          <label for="apaterno" class="form-label">Primer Apellido *</label>
                          <div class="input-group">            
                              <input type="text" id="apaterno" name="apaterno" class="form-control @error('apaterno') is-invalid @enderror"
                                  value="{{ old('apaterno', $user->apaterno) }}" required>
                              @error('apaterno')
                                  <div class="invalid-feedback">{{ $message }}</div>
                              @enderror
                          </div>
                      </div>
                      <div class="col-md-4 mb-3">
                          <label for="amaterno" class="form-label">Segundo Apellido *</label>
                          <div class="input-group">
                              <input type="text" id="amaterno" name="amaterno" class="form-control @error('amaterno') is-invalid @enderror"
                                  value="{{ old('amaterno', $user->amaterno) }}" required>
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
                              <input class="form-control" type="email" id="email" name="email" value="{{ old('email', $user->email) }}" autocomplete="email" required>
                              @error('email')
                                  <div class="invalid-feedback">{{ $message }}</div>
                              @enderror
                          </div>
                      </div>                        
                      <div class="col-md-4 mb-3">
                          <label for="usuario" class="form-label">Usuario *</label>
                          <div class="input-group">
                              <input type="text" id="usuario" name="usuario" class="form-control @error('usuario') is-invalid @enderror"
                                  value="{{ old('usuario', $user->usuario) }}" required>
                              @error('usuario')
                                  <div class="invalid-feedback">{{ $message }}</div>
                              @enderror
                          </div>
                      </div>
                      <div class="col-md-4 mb-3">
                          <label class="form-label" for="password">Contraseña</label>
                          <div class="input-group">            
                              <input class="form-control" type="password" id="password" name="password" autocomplete="new-password">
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
                                <option value="{{ $area->id }}"{{ $user->area_id == $area->id ? 'selected' : '' }}>{{ $area->nombre_area }} </option>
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
                                  <option value="{{ $nivel_permiso->id }}" {{ $user->nivel_permiso_id == $nivel_permiso->id ? 'selected' : '' }}> {{ $nivel_permiso->nivelpermiso }} </option>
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
                                  <option value="" {{ $user->vstatus == '' ? 'selected' : '' }}>SELECCIONE UNA OPCIÓN</option>
                                  <option value="ACTIVO" {{ $user->vstatus == 'ACTIVO' ? 'selected' : '' }}>ACTIVO</option>
                                  <option value="DESACTIVADO" {{ $user->vstatus == 'DESACTIVADO' ? 'selected' : '' }}>DESACTIVADO</option>
                              </select>
                              @error('vstatus')
                                  <div class="invalid-feedback">{{ $message }}</div>
                              @enderror
                          </div>
                      </div>
                    </div>
                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">
                            Guardar cambios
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
