@extends('layouts.app')

@section('content')
<div class="p-5 mb-4 bg-light rounded-3 border">
    <div class="container-fluid py-3">
        <h1 class="display-5 fw-bold">Minibiblioteca</h1>
        <p class="col-md-8 fs-4">Gestión del catálogo de autores y libros de la biblioteca del barrio.</p>
        @auth
            @if (auth()->user()->role === 'admin')
                <a href="{{ route('admin.index') }}" class="btn btn-primary btn-lg">Ir al panel de administración</a>
            @endif
        @else
            <a href="{{ route('login') }}" class="btn btn-primary btn-lg">Iniciar sesión</a>
        @endauth
    </div>
</div>
@endsection