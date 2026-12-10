@extends('layouts.app')

@section('title', 'Panel de administración - Minibiblioteca')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h2 mb-0">Panel de administración</h1>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card shadow-sm h-100">
            <div class="card-body d-flex flex-column justify-content-between">
                <div>
                    <h2 class="h5 text-muted">Autores registrados</h2>
                    <p class="display-4 fw-bold text-primary mb-3">{{ $totalAutores }}</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('autor.index') }}" class="btn btn-outline-primary">
                        Ver listado
                    </a>
                    <a href="{{ route('autor.create') }}" class="btn btn-primary">
                        Nuevo autor
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow-sm h-100">
            <div class="card-body d-flex flex-column justify-content-between">
                <div>
                    <h2 class="h5 text-muted">Libros registrados</h2>
                    <p class="display-4 fw-bold text-success mb-3">{{ $totalLibros }}</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('libro.index') }}" class="btn btn-outline-success">
                        Ver listado
                    </a>
                    <a href="{{ route('libro.create') }}" class="btn btn-success">
                        Nuevo libro
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
