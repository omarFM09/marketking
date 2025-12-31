@extends('layouts.appadmin')

@section('content')
<div class="container">
    <h1>Crear Ficha</h1>
    <form action="{{ route('fichas.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="name">Nombre</label>
            <input type="text" name="name" id="name" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Crear Ficha</button>
    </form>
</div>
@endsection