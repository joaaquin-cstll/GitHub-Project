@extends('layouts.app')

@section('title', 'Inicio - Minibiblioteca')

@section('content')
<div class="p-5 mb-4 bg-white rounded-3 shadow-sm border">
    <div class="container-fluid py-3">
        <h1 class="display-6 fw-bold mb-3">Bienvenido a la Minibiblioteca</h1>
        <p class="col-md-9 fs-5 text-muted">
            Sistema de gestión del catálogo de autores y libros de nuestra biblioteca de barrio.
            En esta primera fase, el acceso de administración permite dar de alta autores y libros en el catálogo.
        </p>

        @auth
            @if (auth()->user()->role === 'admin')
                <a href="{{ route('admin.index') }}" class="btn btn-primary btn-lg me-2">
                    Ir al panel de administración
                </a>
            @else
                <a href="{{ route('home') }}" class="btn btn-primary btn-lg">
                    Mi cuenta
                </a>
            @endif
        @else
            <a href="{{ route('login') }}" class="btn btn-primary btn-lg">
                Iniciar sesión
            </a>
        @endauth
    </div>
</div>
@endsection
