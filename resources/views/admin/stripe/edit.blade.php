@extends('admin.layout.layout')
@section('content')
    <style>
        :root {
            --primary: #6772e5;
            --primary-dark: #5469d4;
            --secondary: #b794f6;
            --success: #48bb78;
            --danger: #f56565;
            --warning: #ed8936;
            --info: #4299e1;
            --dark: #2d3748;
            --light: #f7fafc;
            --gray: #718096;
            --gray-light: #e2e8f0;
            --border-radius: 12px;
            --box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            --transition: all 0.3s ease;
        }

        .app-content-header {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: var(--border-radius);
            padding: 25px 30px;
            box-shadow: var(--box-shadow);
            border: 1px solid rgba(255, 255, 255, 0.15);
            margin-bottom: 30px;
        }

        .app-content-header h3 {
            color: white;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.5);
        }

        .breadcrumb {
            background: transparent;
            margin: 0;
        }

        .breadcrumb-item a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
        }

        .breadcrumb-item a:hover {
            color: white;
        }

        .breadcrumb-item.active {
            color: rgba(255, 255, 255, 0.6);
        }

        .app-content {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(25px);
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .card {
            border: none;
            border-radius: var(--border-radius);
            box-shadow: none;
            background: transparent;
            margin-bottom: 30px;
        }

        .card-header {
            background: linear-gradient(135deg, #6772e5 0%, #b794f6 100%);
            color: white;
            border-radius: var(--border-radius) var(--border-radius) 0 0 !important;
            padding: 20px 25px;
            border: none;
        }

        .card-title {
            font-weight: 600;
            font-size: 1.3rem;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card-body {
            padding: 30px;
            background: transparent;
        }

        .btn {
            border-radius: 10px;
            padding: 12px 20px;
            font-weight: 600;
            transition: var(--transition);
            border: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, #6772e5, #b794f6);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(103, 114, 229, 0.4);
            background: linear-gradient(135deg, #5469d4, #9f7aea);
            color: white;
        }

        .btn-outline-secondary {
            background: rgba(255, 255, 255, 0.15);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .btn-outline-secondary:hover {
            background: rgba(255, 255, 255, 0.25);
            border-color: rgba(255, 255, 255, 0.4);
            color: white;
        }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.15);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.25);
            border-color: rgba(255, 255, 255, 0.4);
            color: white;
        }

        .form-label {
            color: rgba(255, 255, 255, 0.9);
            font-weight: 600;
            margin-bottom: 8px;
        }

        .form-control {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            color: white;
            padding: 12px 16px;
            transition: var(--transition);
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.05);
            border-color: #6772e5;
            box-shadow: 0 0 0 0.2rem rgba(103, 114, 229, 0.25);
            color: white;
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.5);
        }

        .form-control.is-invalid {
            border-color: #f56565;
        }

        .form-control.is-invalid:focus {
            border-color: #f56565;
            box-shadow: 0 0 0 0.2rem rgba(245, 101, 101, 0.25);
        }

        .invalid-feedback {
            color: #f56565;
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }

        .form-text {
            color: rgba(255, 255, 255, 0.6);
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }

        .form-check-input {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: var(--transition);
        }

        .form-check-input:checked {
            background-color: #6772e5;
            border-color: #6772e5;
        }

        .form-check-input:focus {
            border-color: #6772e5;
            box-shadow: 0 0 0 0.2rem rgba(103, 114, 229, 0.25);
        }

        .form-check-label {
            color: rgba(255, 255, 255, 0.8);
            margin-left: 8px;
        }

        .alert {
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(15px);
            padding: 15px 20px;
            margin-bottom: 20px;
            color: white;
        }

        .alert-danger {
            background: rgba(245, 101, 101, 0.15);
            border-color: rgba(245, 101, 101, 0.3);
        }

        .alert-info {
            background: rgba(66, 153, 225, 0.15);
            border-color: rgba(66, 153, 225, 0.3);
            color: white;
        }

        .btn-close {
            background: rgba(255, 255, 255, 0.3);
            filter: brightness(0) invert(1);
        }

        .btn-close:hover {
            background: rgba(255, 255, 255, 0.5);
        }

        .text-danger {
            color: #f56565 !important;
        }

        .text-muted {
            color: rgba(255, 255, 255, 0.6) !important;
        }
    </style>

    <main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        <h3 class="mb-0">
                            <i class="fab fa-stripe me-2"></i>{{ __('Edit Stripe Settings') }}
                        </h3>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="{{ url('admin/stripe-settings') }}">{{ __('Stripe Settings') }}</a></li>
                            <li class="breadcrumb-item active">{{ __('Edit') }}</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <!--end::App Content Header-->

        <!--begin::App Content-->
        <div class="app-content">
            <div class="container-fluid">
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissable fade show">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Errors!</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-cogs me-2"></i>Stripe API Configuration
                        </h3>
                    </div>

                    <div class="card-body">
                        <form action="{{ url('admin/stripe-settings/'.$setting->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="mb-4">
                                <label for="publishable_key" class="form-label">
                                    <i class="fas fa-key me-2"></i>Publishable Key <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control @error('publishable_key') is-invalid @enderror"
                                    id="publishable_key" name="publishable_key"
                                    value="{{ old('publishable_key', $setting->publishable_key) }}" placeholder="pk_test_...">
                                @error('publishable_key')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-text">Get from your Stripe Dashboard</small>
                            </div>

                            <div class="mb-4">
                                <label for="secret_key" class="form-label">
                                    <i class="fas fa-lock me-2"></i>Secret Key <span class="text-danger">*</span>
                                </label>
                                <input type="password" class="form-control @error('secret_key') is-invalid @enderror"
                                    id="secret_key" name="secret_key"
                                    value="{{ old('secret_key', $setting->secret_key) }}" placeholder="sk_test_...">
                                @error('secret_key')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-text">Keep this secret and secure</small>
                            </div>

                            <div class="mb-4">
                                <label for="webhook_secret" class="form-label">
                                    <i class="fas fa-webhook me-2"></i>Webhook Secret <span class="text-muted">(Optional)</span>
                                </label>
                                <input type="password" class="form-control @error('webhook_secret') is-invalid @enderror"
                                    id="webhook_secret" name="webhook_secret"
                                    value="{{ old('webhook_secret', $setting->webhook_secret) }}" placeholder="whsec_...">
                                @error('webhook_secret')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-text">For webhook signature verification</small>
                            </div>

                            <div class="mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="status" name="status"
                                        value="1" {{ old('status', $setting->status) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="status">
                                        <i class="fas fa-toggle-on me-2"></i>
                                        <strong>Enable Stripe Payment Method</strong>
                                    </label>
                                </div>
                                <small class="form-text d-block mt-2">When enabled, Stripe payment will be available on the frontend</small>
                            </div>

                            <div class="alert alert-info mt-4">
                                <i class="fas fa-info-circle me-2"></i> <strong>Last Updated:</strong> {{ $setting->updated_at->format('M d, Y H:i:s') }}
                            </div>

                            <div class="d-flex gap-3">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i>Update Settings
                                </button>
                                <a href="{{ url('admin/stripe-settings') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-times me-2"></i>Cancel
                                </a>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </main>
@endsection
