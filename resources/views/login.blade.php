@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-center align-items-center" style="height:80vh;">
    <div class="card p-4" style="background: rgba(0,0,0,0.7); color:white; width:400px;">
        <h2 class="text-center mb-4">Login to BookLibrary</h2>

        <!-- Formulaire de connexion -->
        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email -->
            <div class="mb-3">
                <label for="email" class="form-label">Email address</label>
                <input id="email" type="email" 
                       class="form-control @error('email') is-invalid @enderror" 
                       name="email" value="{{ old('email') }}" required autofocus>
                @error('email')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <!-- Password -->
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input id="password" type="password" 
                       class="form-control @error('password') is-invalid @enderror" 
                       name="password" required>
                @error('password')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <!-- Remember Me -->
            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" id="remember" name="remember">
                <label class="form-check-label" for="remember">Remember Me</label>
            </div>

            <!-- Bouton Login -->
            <div class="d-grid">
                <button type="submit" class="btn btn-primary">Login</button>
            </div>
        </form>

        <!-- Lien vers Register -->
        <div class="text-center mt-3">
            <p>Don't have an account? 
               <a href="{{ route('register') }}" class="text-info">Sign Up</a>
            </p>
        </div>
    </div>
</div>
@endsection
