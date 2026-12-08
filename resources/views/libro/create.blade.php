@extends('layouts.app')

@section('content')
<h1 class="mb-4">Nuevo libro</h1>

@if ($autores->isEmpty())
    <div class="alert alert-warning">
        No hay ningún autor registrado todavía. Para dar de alta un libro, primero debes
        <a href="{{ route('autor.create') }}" class="alert-link">crear un autor</a>.
    </div>
@else
    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('libro.store') }}" method="POST" novalidate>
                @csrf

                <div class="mb-3">
                    <label for="autor_id" class="form-label">Autor *</label>
                    <select name="autor_id" id="autor_id"
                            class="form-select @error('autor_id') is-invalid @enderror" required>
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
                    <label for="titulo" class="form-label">Título *</label>
                    <input type="text" name="titulo" id="titulo"
                           class="form-control @error('titulo') is-invalid @enderror"
                           value="{{ old('titulo') }}" maxlength="200" required>
                    @error('titulo')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="isbn" class="form-label">ISBN (10 o 13 dígitos sin guiones) *</label>
                    <input type="text" name="isbn" id="isbn"
                           class="form-control @error('isbn') is-invalid @enderror"
                           value="{{ old('isbn') }}" maxlength="13" required>
                    @error('isbn')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="anio_publicacion" class="form-label">Año de publicación *</label>
                    <input type="number" name="anio_publicacion" id="anio_publicacion"
                           class="form-control @error('anio_publicacion') is-invalid @enderror"
                           value="{{ old('anio_publicacion') }}" min="1000" max="{{ date('Y') }}" required>
                    @error('anio_publicacion')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="paginas" class="form-label">Páginas</label>
                    <input type="number" name="paginas" id="paginas"
                           class="form-control @error('paginas') is-invalid @enderror"
                           value="{{ old('paginas') }}" min="1">
                    @error('paginas')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="sinopsis" class="form-label">Sinopsis</label>
                    <textarea name="sinopsis" id="sinopsis" rows="4"
                              class="form-control @error('sinopsis') is-invalid @enderror"
                              maxlength="2000">{{ old('sinopsis') }}</textarea>
                    @error('sinopsis')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Guardar libro</button>
                    <a href="{{ route('libro.index') }}" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
@endif
@endsection