@extends('layouts.app')

@section('content')
<!-- Contenedor principal para el formulario de creación de proyectos -->
<div class="container">
    <h1>Crear Proyecto</h1>
    <!-- Formulario para crear un nuevo proyecto -->
    <form action="{{ route('proyectos.store') }}" method="POST">
        @csrf <!-- Protección contra ataques CSRF -->
        <div class="mb-3">
            <label for="name" class="form-label">Nombre</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="descripcion" class="form-label">Descripción</label>
            <textarea name="descripcion" class="form-control" required></textarea>
        </div>
        <div class="mb-3">
            <label for="fecha_inicio" class="form-label">Fecha de Inicio</label>
            <input type="date" name="fecha_inicio" class="form-control">
        </div>
        <div class="mb-3">
            <label for="estado" class="form-label">Estado</label>
            <input type="text" name="estado" class="form-control">
        </div>
        <div class="mb-3">
            <label for="responsable" class="form-label">Responsable</label>
            <input type="text" name="responsable" class="form-control">
        </div>
        <div class="mb-3">
            <label for="monto" class="form-label">Monto</label>
            <input type="number" step="0.01" name="monto" class="form-control">
        </div>
        <!-- Botón para guardar el proyecto -->
        <button type="submit" class="btn btn-success">Guardar</button>
        <!-- Botón para volver al listado de proyectos -->
        <a href="{{ route('proyectos.index') }}" class="btn btn-secondary">Volver</a>
    </form>
</div>
@endsection
