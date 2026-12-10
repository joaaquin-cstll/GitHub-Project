@extends('layouts.app')

@section('title', 'Nuevo autor - Minibiblioteca')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h1 class="h5 mb-0">Alta de autor</h1>
                <a href="{{ route('autor.index') }}" class="btn btn-sm btn-outline-secondary">Volver al listado</a>
            </div>

            <div class="card-body">
                <form method="POST" action="{{ route('autor.store') }}" novalidate>
                    @csrf

                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre <span class="text-danger">*</span></label>
                        <input
                            type="text"
                            id="nombre"
                            name="nombre"
                            maxlength="100"
                            value="{{ old('nombre') }}"
                            class="form-control @error('nombre') is-invalid @enderror"
                            required
                            autofocus
                        >
                        @error('nombre')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="apellidos" class="form-label">Apellidos <span class="text-danger">*</span></label>
                        <input
                            type="text"
                            id="apellidos"
                            name="apellidos"
                            maxlength="150"
                            value="{{ old('apellidos') }}"
                            class="form-control @error('apellidos') is-invalid @enderror"
                            required
                        >
                        @error('apellidos')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="nacionalidad" class="form-label">Nacionalidad</label>
                        <input
                            type="text"
                            id="nacionalidad"
                            name="nacionalidad"
                            maxlength="60"
                            value="{{ old('nacionalidad') }}"
                            class="form-control @error('nacionalidad') is-invalid @enderror"
                        >
                        @error('nacionalidad')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="fecha_nacimiento" class="form-label">Fecha de nacimiento</label>
                        <input
                            type="date"
                            id="fecha_nacimiento"
                            name="fecha_nacimiento"
                            max="{{ date('Y-m-d', strtotime('-1 day')) }}"
                            value="{{ old('fecha_nacimiento') }}"
                            class="form-control @error('fecha_nacimiento') is-invalid @enderror"
                        >
                        @error('fecha_nacimiento')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('autor.index') }}" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Guardar autor</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
