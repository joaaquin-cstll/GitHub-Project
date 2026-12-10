@extends('layouts.app')

@section('title', 'Mi cuenta - Minibiblioteca')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header">{{ __('Dashboard') }}</div>

            <div class="card-body">
                <p class="mb-2">Hola, <strong>{{ auth()->user()->name }}</strong>.</p>
                <p class="text-muted mb-3">Rol asignado: <span class="badge bg-secondary">{{ auth()->user()->role }}</span></p>

                @if (auth()->user()->role === 'admin')
                    <a href="{{ route('admin.index') }}" class="btn btn-primary">
                        Ir al panel de administración
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
