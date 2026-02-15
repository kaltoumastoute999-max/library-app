@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-center align-items-center min-vh-100 py-5">
    <div class="register-card">
        <h2 class="text-center mb-4">Create Your Account</h2>

        <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
            @csrf

            <!-- Name -->
            <div class="mb-3">
                <label for="name" class="form-label">Full Name</label>
                <input id="name" type="text"
                       class="form-control @error('name') is-invalid @enderror"
                       name="name" value="{{ old('name') }}" required autofocus>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Email -->
            <div class="mb-3">
                <label for="email" class="form-label">Email address</label>
                <input id="email" type="email"
                       class="form-control @error('email') is-invalid @enderror"
                       name="email" value="{{ old('email') }}" required>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Password -->
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input id="password" type="password"
                       class="form-control @error('password') is-invalid @enderror"
                       name="password" required>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Confirm Password -->
            <div class="mb-3">
                <label for="password_confirmation" class="form-label">Confirm Password</label>
                <input id="password_confirmation" type="password"
                       class="form-control"
                       name="password_confirmation" required>
            </div>

            <!-- CV Upload -->
            <div class="mb-3">
                <label for="cv" class="form-label">Upload Your CV</label>
                <input id="cv" type="file"
                       class="form-control @error('cv') is-invalid @enderror"
                       name="cv"
                       accept=".pdf,.doc,.docx">
                @error('cv')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Submit -->
            <div class="d-grid">
                <button type="submit" class="btn btn-primary">
                    Sign Up
                </button>
            </div>
        </form>

        <!-- Login Link -->
        <div class="text-center mt-4">
            <p class="mb-0">
                Already have an account?
                <a href="{{ route('login') }}" class="text-info fw-bold">Login</a>
            </p>
        </div>
    </div>
</div>
@endsection
