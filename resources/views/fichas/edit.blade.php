@extends('layouts.appadmin')

@section('content')
<div class="container">
    <h1>Editar Ficha</h1>
    <form action="{{ route('fichas.update', $ficha->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="name">Nombre</label>
            <input type="text" name="name" id="name" class="form-control" value="{{ $ficha->name }}" required>
        </div>
        
        <button type="submit" class="btn btn-primary">Actualizar Ficha</button>
    </form>
</div>
@endsection