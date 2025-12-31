@extends('layouts.appadmin')

@section('content')
<div class="container">
    <h1>Crear Entidad</h1>
    <form action="{{ route('entidad.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="name">Nombre</label>
            <input type="text" name="name" id="name" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Crear Entidad</button>
    </form>
</div>
@endsection