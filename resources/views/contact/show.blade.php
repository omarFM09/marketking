@extends('layouts.appadmin')

@section('content')
    <div class="container">
        <h1>Detalles del Mensaje</h1>

        <div class="card">
            <div class="card-body">
                <h4 class="card-title"></h4>
                <p><strong>Interesado:</strong> {{ $message->name }}</p>
                <p><strong>Email:</strong> {{ $message->email }}</p>
                <p><strong>Teléfono:</strong> {{ $message->phone }}</p>
                <p><strong>Mensaje:</strong> {{ $message->message }}</p>
                <p><strong>Fecha:</strong> {{ $message->created_at->format('d/m/Y H:i') }}</p>

                <a href="{{ route('contact.index') }}" class="btn btn-primary">Volver</a>
            </div>
        </div>
    </div>
@endsection
