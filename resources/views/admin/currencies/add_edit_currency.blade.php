@extends('admin.layout.layout')
@section('content')
    <style>
        :root {
            --primary: #ff6b6b;
            --primary-dark: #ee5a52;
            --secondary: #ffa94d;
            --success: #06d6a0;
            --danger: #ef476f;
            --warning: #ffd166;
            --dark: #212529;
            --light: #f8f9fa;
            --gray: #6c757d;
            --gray-light: #e9ecef;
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
            background: linear-gradient(135deg, #ff6b6b 0%, #ffa94d 100%);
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

        .form-section {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(15px);
            border-radius: var(--border-radius);
            padding: 20px;
            margin-bottom: 25px;
            border: 1px solid rgba(255, 107, 107, 0.1);
        }

        .form-label {
            font-weight: 600;
            margin-bottom: 8px;
            color: white;
            display: flex;
            align-items: center;
            gap: 8px;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.5);
        }

        .form-control,
        .form-select {
            border-radius: 10px;
            padding: 12px 15px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            transition: var(--transition);
            font-size: 0.95rem;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            color: white;
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.6);
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.25rem rgba(255, 107, 107, 0.25);
            background: rgba(255, 255, 255, 0.15);
            transform: translateY(-1px);
            color: white;
        }

        .form-control:read-only {
            background: rgba(255, 255, 255, 0.05);
            cursor: not-allowed;
        }

        .form-check-input {
            border-color: rgba(255, 255, 255, 0.4);
            background: rgba(255, 255, 255, 0.1);
            cursor: pointer;
        }

        .form-check-input:checked {
            background-color: var(--primary);
            border-color: var(--primary);
        }

        .form-check-label {
            color: white;
            cursor: pointer;
            margin-left: 8px;
        }

        .btn {
            border-radius: 10px;
            padding: 12px 30px;
            font-weight: 600;
            transition: var(--transition);
            border: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, #ff6b6b, #ffa94d);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(255, 107, 107, 0.4);
            background: linear-gradient(135deg, #ee5a52, #ff9933);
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

        .card-footer {
            background: transparent;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding: 20px 30px;
            display: flex;
            gap: 10px;
        }

        .text-danger {
            color: #ff6b6b !important;
            font-size: 0.85rem;
            margin-top: 5px;
        }

        .text-muted {
            color: rgba(255, 255, 255, 0.6) !important;
        }

        small.form-text {
            color: rgba(255, 255, 255, 0.6);
        }

        .alert {
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(15px);
            padding: 15px 20px;
        }
    </style>

    <main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        <h3 class="mb-0">
                            {{ isset($currency) ? 'Edit Currency' : 'Add Currency' }}
                        </h3>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="{{ url('admin/dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item"><a href="{{ url('admin/currencies') }}">Currencies</a></li>
                            <li class="breadcrumb-item active" aria-current="page">
                                {{ isset($currency) ? 'Edit Currency' : 'Add Currency' }}
                            </li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <!--end::App Content Header-->

        <!--begin::App Content-->
        <div class="app-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-8">
                        <div class="card card-primary card-outline mb-4">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="fas fa-money-bill-wave me-2"></i>
                                    {{ isset($currency) ? 'Edit Currency' : 'Add Currency' }}
                                </h3>
                            </div>
                            <form
                                @if (isset($currency)) action="{{ url('admin/currencies/' . $currency->id) }}"
                                @else
                                action="{{ url('admin/currencies') }}" @endif
                                method="POST" enctype="multipart/form-data">
                                @csrf
                                @if (isset($currency))
                                    @method('PUT')
                                @endif

                                <div class="card-body">
                                    <div class="form-section">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label" for="code">Currency Code <span
                                                            class="text-danger">*</span></label>
                                                    <input type="text" name="code" id="code" class="form-control"
                                                        value="{{ old('code', $currency->code ?? '') }}" placeholder="e.g. USD"
                                                        required>
                                                    @error('code')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label" for="symbol">Currency Symbol <span
                                                            class="text-danger">*</span></label>
                                                    <input type="text" name="symbol" id="symbol" class="form-control"
                                                        value="{{ old('symbol', $currency->symbol ?? '') }}" placeholder="e.g. $"
                                                        required>
                                                    @error('symbol')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label" for="name">Currency Name <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" name="name" id="name" class="form-control"
                                                value="{{ old('name', $currency->name ?? '') }}" placeholder="e.g. US Dollar"
                                                required>
                                            @error('name')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label" for="rate">Rate <span
                                                    class="text-danger">*</span></label>
                                            <input type="number" step="0.00000001" name="rate" id="rate"
                                                class="form-control" value="{{ old('rate', $currency->rate ?? 1) }}"
                                                {{ isset($currency) && $currency->is_base ? 'readonly' : '' }}
                                                placeholder="e.g. 1.00000000" required>
                                            @if (isset($currency) && $currency->is_base)
                                                <small class="form-text text-muted"> Base Currency always has rate=1</small>
                                            @endif
                                            @error('rate')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-section">
                                        <label class="form-label mb-3">Status & Configuration</label>
                                        <div class="mb-3">
                                            <label class="form-label">Status</label><br>
                                            <div class="form-check form-check-inline">
                                                <input type="radio" name="status" id="statusActive" class="form-check-input"
                                                    value="1"
                                                    {{ old('status', $currency->status ?? 1) == 1 ? 'checked' : '' }}>
                                                <label for="statusActive" class="form-check-label">Active</label>
                                            </div>

                                            <div class="form-check form-check-inline">
                                                <input type="radio" name="status" id="statusInactive"
                                                    class="form-check-input" value="0"
                                                    {{ old('status', $currency->status ?? 1) == 0 ? 'checked' : '' }}>
                                                <label for="statusInactive" class="form-check-label">Inactive</label>
                                            </div>
                                            @error('status')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Base Currency</label>
                                            <div class="form-check">
                                                <input type="checkbox" name="is_base" id="is_base" class="form-check-input"
                                                    value="1"
                                                    {{ old('is_base', $currency->is_base ?? 0) == 1 ? 'checked' : '' }}
                                                    {{ isset($currency) && $currency->is_base ? 'disabled' : '' }}>
                                                <label for="is_base" class="form-check-label">Mark as base currency</label>
                                            </div>
                                            @if (isset($currency) && $currency->is_base)
                                                <small class="form-text text-muted d-block mt-2">This is the base currency. Its rate is
                                                    fixed to 1 and cannot be changed.</small>
                                                <input type="hidden" name="is_base" value="1">
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-section">
                                        <label class="form-label mb-3">Flag Image</label>
                                        <div class="mb-3">
                                            <label class="form-label" for="flag">Upload Flag</label>
                                            <input type="file" name="flag" id="flag" class="form-control"
                                                accept=".png,.jpg,.jpeg,.svg,.webp">
                                            <small class="text-muted d-block mt-2">PNG, JPG, SVG or WebP (24x16px recommended)</small>
                                        </div>

                                        @if (isset($currency) && $currency->flag)
                                            <div style="background: rgba(255,255,255,0.05); border-radius: 10px; padding: 15px; border: 1px solid rgba(255,107,107,0.2);">
                                                <label class="form-label">Current Flag</label>
                                                <div class="mt-2">
                                                    <img src="{{ asset('front/images/flags/' . $currency->flag) }}"
                                                        alt="flag" style="height: 40px; border-radius: 6px; border: 1px solid rgba(255,107,107,0.3);" />
                                                    <small class="text-muted d-block mt-2">{{ $currency->flag }}</small>
                                                </div>
                                            </div>
                                        @endif

                                        @error('flag')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                </div>
                                <div class="card-footer">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save me-2"></i>
                                        {{ isset($currency) ? 'Update Currency' : 'Add Currency' }}
                                    </button>
                                    <a href="{{ url('admin/currencies') }}" class="btn btn-secondary">
                                        <i class="fas fa-times me-2"></i>Cancel
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const baseCheckbox = document.getElementById('is_base');
                const rateInput = document.getElementById('rate');

                if (baseCheckbox && rateInput) {
                    function updateRateState() {
                        if (baseCheckbox.checked) {
                            rateInput.value = '1.00000000';
                            rateInput.readOnly = true;
                        } else {
                            rateInput.readOnly = false;
                        }
                    }

                    baseCheckbox.addEventListener('change', updateRateState);
                    updateRateState();
                }
            });
        </script>
    </main>
@endsection

