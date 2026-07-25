@extends('layouts.guest')

@section('content')


<div class="login-card">

    <div class="login-header">

        <div class="brand-icon">
            <i class="bi bi-people-fill"></i>
        </div>

        <h2 class="mt-4 fw-bold">
            Employee Management System
        </h2>

        <p class="text-muted mb-0">
            Welcome back! Please login to continue.
        </p>

    </div>

    <div class="login-body">

        @if (session('status'))

        <div class="alert alert-success">

            {{ session('status') }}

        </div>

        @endif

        <form method="POST" action="{{ route('login') }}">

            @csrf

            {{-- Email --}}
            <div class="mb-3">

                <label class="form-label fw-semibold">

                    Email Address

                </label>

                <div class="input-group">

                    <span class="input-group-text">

                        <i class="bi bi-envelope-fill"></i>

                    </span>

                    <input
                        type="email"
                        name="email"
                        class="form-control @error('email') is-invalid @enderror"
                        value="{{ old('email') }}"
                        placeholder="Enter your email"
                        required
                        autofocus>

                    @error('email')

                    <div class="invalid-feedback">

                        {{ $message }}

                    </div>

                    @enderror

                </div>

            </div>

            {{-- Password --}}
            <div class="mb-3">

                <label class="form-label fw-semibold">

                    Password

                </label>

                <div class="input-group">

                    <span class="input-group-text">

                        <i class="bi bi-lock-fill"></i>

                    </span>

                    <input
                        type="password"
                        name="password"
                        class="form-control @error('password') is-invalid @enderror"
                        placeholder="Enter your password"
                        required>

                    @error('password')

                    <div class="invalid-feedback">

                        {{ $message }}

                    </div>

                    @enderror

                </div>

            </div>

            {{-- Remember --}}
            <div class="d-flex justify-content-between align-items-center mb-4">

                <div class="form-check">

                    <input
                        class="form-check-input"
                        type="checkbox"
                        name="remember"
                        id="remember">

                    <label
                        class="form-check-label"
                        for="remember">

                        Remember Me

                    </label>

                </div>

                @if (Route::has('password.request'))

                <a
                    href="{{ route('password.request') }}"
                    class="text-decoration-none">

                    Forgot Password?

                </a>

                @endif

            </div>

            <button
                type="submit"
                class="btn btn-primary w-100 btn-login">

                <i class="bi bi-box-arrow-in-right me-2"></i>

                Login

            </button>

        </form>

    </div>

</div>
@endsection