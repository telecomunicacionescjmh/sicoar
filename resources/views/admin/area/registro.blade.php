
@extends('layouts.admin')

@section('title', 'Nueva área')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h1 class="h4 mb-0">Registrar área</h1>
            </div>

            <div class="card-body p-4">
                <form action="{{ route('areas.guardar') }}" method="POST">
                    @csrf

                    @include('admin.area._form', ['area' => null])

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">
                            Guardar área
                        </button>
                        <a href="{{ route('areas.index') }}"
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
