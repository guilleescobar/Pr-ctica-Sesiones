@extends('layouts.app')

@section('title', 'Crear cuenta')

@section('content')
    <div class="card">
        <h1>Crear cuenta</h1>

        <form action="{{ route('register.submit') }}" method="POST">
            @csrf

            <label for="name">Nombre</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus>
            @error('name') <div class="error">{{ $message }}</div> @enderror

            <label for="email">Correo electrónico</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required>
            @error('email') <div class="error">{{ $message }}</div> @enderror

            <label for="password">Contraseña</label>
            <input type="password" id="password" name="password" required>
            @error('password') <div class="error">{{ $message }}</div> @enderror

            <label for="password_confirmation">Repetir contraseña</label>
            <input type="password" id="password_confirmation" name="password_confirmation" required>

            <p><button type="submit" class="btn btn-blue">Crear cuenta</button></p>
        </form>

        <p class="muted">¿Ya tienes cuenta? <a href="{{ route('login') }}">Iniciar sesión</a></p>
    </div>
@endsection
