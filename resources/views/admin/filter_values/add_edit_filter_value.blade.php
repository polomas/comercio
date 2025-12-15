@extends('admin.layout.layout')

@section('content')
    <style>
        :root {
            --primary: #7209b7;
            --primary-dark: #560bad;
            --secondary: #b5179e;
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
            background: linear-gradient(135deg, #7209b7 0%, #b5179e 100%);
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
            border: 1px solid rgba(114, 9, 183, 0.1);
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
            box-shadow: 0 0 0 0.25rem rgba(114, 9, 183, 0.25);
            background: rgba(255, 255, 255, 0.15);
            transform: translateY(-1px);
            color: white;
        }

        .btn {
            border-radius: 10px;
            padding: 12px 30px;
            font-weight: 600;
            transition: var(--transition);
            border: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, #7209b7, #b5179e);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(114, 9, 183, 0.4);
            background: linear-gradient(135deg, #560bad, #9d0d7a);
            color: white;
        }

        .btn-success {
            background: linear-gradient(135deg, #06d6a0, #04a87a);
            color: white;
        }

        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(6, 214, 160, 0.4);
            background: linear-gradient(135deg, #04a87a, #038060);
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
            color: #ef476f !important;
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
            margin-bottom: 15px;
        }

        .alert-danger {
            background: rgba(239, 71, 111, 0.15);
        }

        .alert-success {
            background: rgba(6, 214, 160, 0.15);
        }
    </style>

<main class="app-main">
    <!--begin::App Content Header-->
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h3>
                        <i class="fas fa-list me-2"></i>{{ $title }} - <strong>{{ $filter->filter_name }}</strong>
                    </h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="{{route('filters.index')}}">Filters</a></li>
                        <li class="breadcrumb-item active text-white" aria-current="page">Filter Values</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!--end::App Content Header-->

    <!--begin::App Content-->
    <div class="app-content">
        <div class="container-fluid">
            <div class="row g-4">
                {{-- FORMULARIO DE CREAR/EDITAR --}}
                <div class="col-md-8">
                    <div class="card card-primary card-outline">
                        <div class="card-header">
                            <div class="card-title">
                                <i class="fas fa-plus-circle me-2"></i>{{ $title }}
                            </div>
                        </div>
                        <div class="card-body">
                            <form 
                                action="{{ isset($filterValue) 
                                    ? route('filter-values.update', [$filter->id, $filterValue->id]) 
                                    : route('filter-values.store', $filter->id) 
                                }}" 
                                method="POST">
                                @csrf
                                @if (isset($filterValue))
                                    @method('PUT')
                                @endif

                                <div class="form-section">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="value" class="form-label">
                                                    <i class="fas fa-tag me-1"></i>Value <span class="text-danger">*</span>
                                                </label>
                                                <input type="text" name="value" id="value" class="form-control" 
                                                    value="{{ old('value', $filterValue->value ?? '') }}"
                                                    placeholder="e.g. Red, Large, XL">
                                                @error('value')
                                                    <div class="text-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="sort" class="form-label">
                                                    <i class="fas fa-sort me-1"></i>Sort Order
                                                </label>
                                                <input type="number" name="sort" id="sort" class="form-control" 
                                                    value="{{ old('sort', $filterValue->sort ?? 0) }}"
                                                    placeholder="0">
                                                @error('sort')
                                                    <div class="text-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="status" class="form-label">
                                            <i class="fas fa-toggle-on me-1"></i>Status
                                        </label>
                                        <select name="status" id="status" class="form-select">
                                            <option value="1" {{ isset($filterValue) && $filterValue->status == 1 ? 'selected' : (old('status') == 1 ? 'selected' : '') }}>
                                                <i class="fas fa-check me-1"></i>Active
                                            </option>
                                            <option value="0" {{ isset($filterValue) && $filterValue->status == 0 ? 'selected' : (old('status') == 0 ? 'selected' : '') }}>
                                                <i class="fas fa-times me-1"></i>Inactive
                                            </option>
                                        </select>
                                        @error('status')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="card-footer">
                                    <button type="submit" class="btn btn-success">
                                        <i class="fas fa-save me-2"></i>{{ isset($filterValue) ? 'Update Value' : 'Add Value' }}
                                    </button>
                                    <a href="{{ route('filter-values.index', $filter->id) }}" class="btn btn-secondary">
                                        <i class="fas fa-times me-2"></i>Cancel
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection

