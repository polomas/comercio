@extends('front.layout.layout')
@section('content')
    <!-- Carousel Start -->
    <div class="container-fluid bg-secondary mb-5">
        <div class="d-flex flex-column align-items-center justify-content-center" style="min-height: 150px">
            <h1 class="font-weight-semi-bold text-uppercase mb-3">Change Password</h1>
            <div class="d-inline-flex">
                <p class="m-0"><a href="{{ url('/') }}">Home</a></p>
                <p class="m-0 px-2">/</p>
                <p class="m-0">Change Password</p>
            </div>
        </div>
    </div>

    <div class="container-fluid pt-2">
        <div class="text-center mb-4">
            <h2 class="section-title px-5"><span class="px-2">Update Your Password</span></h2>
        </div>
        <div class="row px-xl-5 justify-content-center">
            <div class="col-lg-5 mb-5">
                <!-- Mensajes -->
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <!-- FORMULARIO CORREGIDO -->
                <form action="{{ route('user.user.change.password.post') }}" method="POST" id="changePasswordForm"
                    novalidate>
                    @csrf
                    <div class="form-group mb-3">
                        <input type="email" class="form-control" value="{{ $user->email }}" id="current_password"
                            name="current_password" placeholder="Enter Current Password" readonly>
                    </div>
                    <!-- Campo de contraseña actual -->
                    <div class="form-group mb-3">
                        <label for="current_password" class="form-label">Current Password *</label>
                        <input type="password" class="form-control @error('current_password') is-invalid @enderror"
                            id="current_password" name="current_password" placeholder="Enter your current password"
                            required>
                        @error('current_password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Campo de nueva contraseña -->
                    <div class="form-group mb-3">
                        <label for="password" class="form-label">New Password *</label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" id="password"
                            name="password" placeholder="Enter new password" required>
                        <small class="text-muted d-block mt-1">
                            Minimum 8 characters, mixed case, letters, numbers, and symbols.
                        </small>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Confirmación de nueva contraseña -->
                    <div class="form-group mb-4">
                        <label for="password_confirmation" class="form-label">Confirm New Password *</label>
                        <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror"
                            id="password_confirmation" name="password_confirmation" placeholder="Confirm your new password"
                            required>
                        @error('password_confirmation')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-grid gap-2">
                        <button class="btn btn-primary py-2 px-4" type="submit">Change Password</button>
                    </div>
                </form>

                <div class="mt-3 text-center">
                    <a href="{{ route('user.account') }}" class="text-decoration-none">
                        ← Back to Account
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('changePasswordForm');

            form.addEventListener('submit', function(e) {
                const newPassword = document.getElementById('new_password').value;
                const confirmPassword = document.getElementById('password_confirmation').value;

                // Validación básica del lado del cliente
                if (newPassword !== confirmPassword) {
                    e.preventDefault();
                    alert('New password and confirmation do not match.');
                    return false;
                }

                // Validación de fortaleza de contraseña (opcional)
                if (newPassword.length < 8) {
                    e.preventDefault();
                    alert('Password must be at least 8 characters long.');
                    return false;
                }
            });
        });
    </script>
@endpush
