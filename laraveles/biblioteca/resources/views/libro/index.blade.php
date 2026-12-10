@extends('layouts.app')

@section('title', 'Libros - Minibiblioteca')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h2 mb-0">Listado de libros</h1>
    <a href="{{ route('libro.create') }}" class="btn btn-primary">
        Nuevo libro
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        @if ($libros->isEmpty())
            <div class="p-4 text-center text-muted">
                No hay libros registrados todavía.
                <a href="{{ route('libro.create') }}" class="alert-link">Da de alta el primero</a>.
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Título</th>
                            <th>Autor</th>
                            <th>ISBN</th>
                            <th>Año</th>
                            <th>Páginas</th>
                            <th>Sinopsis</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($libros as $libro)
                            <tr>
                                <td class="fw-semibold">{{ $libro->titulo }}</td>
                                <td>{{ $libro->autor->apellidos }}, {{ $libro->autor->nombre }}</td>
                                <td><code>{{ $libro->isbn }}</code></td>
                                <td>{{ $libro->anio_publicacion }}</td>
                                <td>{{ $libro->paginas ?? '—' }}</td>
                                <td>{{ $libro->sinopsis ? \Illuminate\Support\Str::limit($libro->sinopsis, 80) : '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
