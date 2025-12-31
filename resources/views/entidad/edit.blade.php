@extends('layouts.appadmin')

@section('content')
<div class="container">
    <h1>Editar Entidad</h1>
    <form action="{{ route('entidad.update', $entidad->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="name">Nombre</label>
            <input type="text" name="name" id="name" class="form-control" value="{{ $entidad->name }}" required>
        </div>
        
        <button type="submit" class="btn btn-primary">Actualizar Entidad</button>
    </form>
</div>
@endsection