@extends('layouts.app')

@section('title', 'Iniciar sesión')

@section('content')
    <div class="card">
        <h1>Iniciar sesión</h1>

        @if (session('status'))
            <div class="ok">{{ session('status') }}</div>
        @endif

        <form action="{{ route('login.submit') }}" method="POST">
            @csrf

            <label for="email">Correo electrónico</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
            @error('email') <div class="error">{{ $message }}</div> @enderror

            <label for="password">Contraseña</label>
            <input type="password" id="password" name="password" required>
            @error('password') <div class="error">{{ $message }}</div> @enderror

            <p><button type="submit" class="btn btn-blue">Iniciar sesión</button></p>
        </form>

        <p class="muted">¿No tienes cuenta? <a href="{{ route('register') }}">Crear cuenta</a></p>
    </div>
@endsection
