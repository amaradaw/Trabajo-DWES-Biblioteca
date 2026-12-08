@extends('layouts.app')

@section('content')
<h1 class="mb-4">Panel de administración</h1>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Autores registrados</h5>
                <p class="display-4 fw-bold">{{ $totalAutores }}</p>
                <a href="{{ route('autor.index') }}" class="btn btn-outline-primary">Ver autores</a>
                <a href="{{ route('autor.create') }}" class="btn btn-primary">Nuevo autor</a>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Libros registrados</h5>
                <p class="display-4 fw-bold">{{ $totalLibros }}</p>
                <a href="{{ route('libro.index') }}" class="btn btn-outline-primary">Ver libros</a>
                <a href="{{ route('libro.create') }}" class="btn btn-primary">Nuevo libro</a>
            </div>
        </div>
    </div>
</div>
@endsection