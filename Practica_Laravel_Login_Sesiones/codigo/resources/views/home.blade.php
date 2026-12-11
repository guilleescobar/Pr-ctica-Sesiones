@extends('layouts.app')

@section('title', 'Inicio')

@section('content')
    <div class="card wide">
        <h1>Inicio</h1>
        @if (session('token'))
            <p>Has iniciado sesión como <strong>{{ session('name') }}</strong>.</p>
            <p class="muted">Token guardado en la sesión:</p>
            <p><code>{{ session('token') }}</code></p>
        @else
            <p>No has iniciado sesión.</p>
            <p class="muted">Usa los botones de la cabecera para iniciar sesión o crear una cuenta.</p>
        @endif
    </div>
@endsection
