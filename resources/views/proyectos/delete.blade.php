@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Eliminar Proyecto</h1>
    <div class="alert alert-danger">¿Está seguro que desea eliminar el proyecto <strong>{{ $proyecto->name }}</strong>?</div>
    <form action="{{ route('proyectos.destroy', $proyecto->id) }}" method="POST">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger">Eliminar</button>
        <a href="{{ route('proyectos.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection
