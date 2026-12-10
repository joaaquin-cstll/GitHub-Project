@extends('layouts.app')

@section('title', 'Nuevo libro - Minibiblioteca')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h1 class="h5 mb-0">Alta de libro</h1>
                <a href="{{ route('libro.index') }}" class="btn btn-sm btn-outline-secondary">Volver al listado</a>
            </div>

            <div class="card-body">
                @if ($autores->isEmpty())
                    <div class="alert alert-warning" role="alert">
                        No hay autores registrados todavía. Para poder dar de alta un libro, primero debes
                        <a href="{{ route('autor.create') }}" class="alert-link">registrar un autor</a>.
                    </div>
                @endif

                <form method="POST" action="{{ route('libro.store') }}" novalidate>
                    @csrf

                    <div class="mb-3">
                        <label for="autor_id" class="form-label">Autor <span class="text-danger">*</span></label>
                        <select
                            id="autor_id"
                            name="autor_id"
                            class="form-select @error('autor_id') is-invalid @enderror"
                            required
                            @disabled($autores->isEmpty())
                        >
                            <option value="">-- Selecciona un autor --</option>
                            @foreach ($autores as $autor)
                                <option value="{{ $autor->id }}" @selected(old('autor_id') == $autor->id)>
                                    {{ $autor->apellidos }}, {{ $autor->nombre }}
                                </option>
                            @endforeach
                        </select>
                        @error('autor_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="titulo" class="form-label">Título <span class="text-danger">*</span></label>
                        <input
                            type="text"
                            id="titulo"
                            name="titulo"
                            maxlength="200"
                            value="{{ old('titulo') }}"
                            class="form-control @error('titulo') is-invalid @enderror"
                            required
                        >
                        @error('titulo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="isbn" class="form-label">ISBN <span class="text-danger">*</span></label>
                        <input
                            type="text"
                            id="isbn"
                            name="isbn"
                            maxlength="13"
                            value="{{ old('isbn') }}"
                            class="form-control @error('isbn') is-invalid @enderror"
                            placeholder="Ej: 9788437604947"
                            required
                        >
                        <div class="form-text">Introduce 10 o 13 dígitos sin guiones.</div>
                        @error('isbn')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="anio_publicacion" class="form-label">Año de publicación <span class="text-danger">*</span></label>
                            <input
                                type="number"
                                id="anio_publicacion"
                                name="anio_publicacion"
                                min="1000"
                                max="{{ date('Y') }}"
                                value="{{ old('anio_publicacion') }}"
                                class="form-control @error('anio_publicacion') is-invalid @enderror"
                                required
                            >
                            @error('anio_publicacion')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="paginas" class="form-label">Páginas</label>
                            <input
                                type="number"
                                id="paginas"
                                name="paginas"
                                min="1"
                                value="{{ old('paginas') }}"
                                class="form-control @error('paginas') is-invalid @enderror"
                            >
                            @error('paginas')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="sinopsis" class="form-label">Sinopsis</label>
                        <textarea
                            id="sinopsis"
                            name="sinopsis"
                            rows="4"
                            maxlength="2000"
                            class="form-control @error('sinopsis') is-invalid @enderror"
                        >{{ old('sinopsis') }}</textarea>
                        @error('sinopsis')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('libro.index') }}" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary" @disabled($autores->isEmpty())>
                            Guardar libro
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
