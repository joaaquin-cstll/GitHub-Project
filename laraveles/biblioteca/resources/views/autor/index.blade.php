@extends('layouts.app')

@section('title', 'Autores - Minibiblioteca')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h2 mb-0">Listado de autores</h1>
    <a href="{{ route('autor.create') }}" class="btn btn-primary">
        Nuevo autor
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        @if ($autores->isEmpty())
            <div class="p-4 text-center text-muted">
                No hay autores registrados todavía.
                <a href="{{ route('autor.create') }}" class="alert-link">Da de alta el primero</a>.
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Apellidos</th>
                            <th>Nombre</th>
                            <th>Nacionalidad</th>
                            <th>Fecha de nacimiento</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($autores as $autor)
                            <tr>
                                <td>{{ $autor->apellidos }}</td>
                                <td>{{ $autor->nombre }}</td>
                                <td>{{ $autor->nacionalidad ?? '—' }}</td>
                                <td>{{ $autor->fecha_nacimiento ? $autor->fecha_nacimiento->format('d/m/Y') : '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
