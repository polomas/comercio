@extends('admin.layout.layout')

@section('content')
    <style>
        :root {
            --primary: #06d6a0;
            --primary-dark: #04a87a;
            --secondary: #118ab2;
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
        }

        .card-header {
            background: linear-gradient(135deg, #06d6a0 0%, #118ab2 100%);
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
            border: 1px solid rgba(6, 214, 160, 0.1);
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
            box-shadow: 0 0 0 0.25rem rgba(6, 214, 160, 0.25);
            background: rgba(255, 255, 255, 0.15);
            transform: translateY(-1px);
            color: white;
        }

        /* Multi-select styling */
        select[multiple] {
            height: auto;
            min-height: 120px;
        }

        select[multiple] option {
            padding: 8px;
            background: rgba(6, 214, 160, 0.1);
            color: white;
        }

        select[multiple] option:checked {
            background: linear-gradient(#06d6a0, #06d6a0);
            background-color: #06d6a0 !important;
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
            background: linear-gradient(135deg, #06d6a0, #118ab2);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(6, 214, 160, 0.4);
            background: linear-gradient(135deg, #04a87a, #0e6f8f);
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

        #category_ids {
            field-sizing: content;
        }
    </style>

    <main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        <h3 class="mb-0">
                            <i class="fas fa-filter me-2"></i>Filter Management
                        </h3>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item active text-white" aria-current="page">{{ $title }}</li>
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
                    <div class="col-md-8">
                        @if (Session::has('error_message'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-circle me-2"></i>
                                <strong>Error!</strong> {{ Session::get('error_message') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif
                        @if (Session::has('success_message'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="fas fa-check-circle me-2"></i>
                                <strong>Success!</strong> {{ Session::get('success_message') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif
                        @foreach ($errors->all() as $error)
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-circle me-2"></i>
                                <strong>Error!</strong> {!! $error !!}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endforeach

                        <div class="card card-primary card-outline mb-4">
                            <div class="card-header">
                                <div class="card-title">{{ $title }}</div>
                            </div>

                            <form action="{{ isset($filter) ? route('filters.update', $filter->id) : route('filters.store') }}"
                                method="POST">
                                @csrf
                                @if (isset($filter))
                                    @method('PUT')
                                @endif

                                <div class="card-body">
                                    <div class="form-section">
                                        <div class="mb-3">
                                            <label for="category_ids" class="form-label">
                                                <i class="fas fa-sitemap me-1"></i>Categories <span class="text-danger">*</span>
                                            </label>
                                            <select name="category_ids[]" id="category_ids" class="form-control"
                                                style="field-sizing:content;">
                                                @foreach ($categories as $cat)
                                                    <option value="{{ $cat->id }}"
                                                        @if (in_array($cat->id, old('category_ids', $selectedCategories ?? []))) selected @endif>
                                                        {{ $cat->name }}
                                                    </option>
                                                    @if (!empty($cat->subcategories))
                                                        @foreach ($cat->subcategories as $subcat)
                                                            <option value="{{ $subcat->id }}"
                                                                @if (in_array($subcat->id, old('category_ids', $selectedCategories ?? []))) selected @endif>
                                                                &nbsp;&nbsp;{{ $subcat->name }}
                                                            </option>
                                                        @endforeach
                                                    @endif
                                                @endforeach
                                            </select>
                                            <small class="form-text text-muted d-block mt-2">
                                                <i class="fas fa-info-circle me-1"></i>Hold CTRL (Windows) or CMD (Mac) to select multiple
                                            </small>
                                        </div>
                                    </div>

                                    <div class="form-section">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="filter_name" class="form-label">
                                                        <i class="fas fa-tag me-1"></i>Filter Name <span class="text-danger">*</span>
                                                    </label>
                                                    <input type="text" class="form-control" name="filter_name" id="filter_name"
                                                        value="{{ old('filter_name', $filter->filter_name ?? '') }}"
                                                        placeholder="e.g. Color, Size">
                                                    @error('filter_name')
                                                        <div class="text-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="filter_column" class="form-label">
                                                        <i class="fas fa-database me-1"></i>Filter Column <span class="text-danger">*</span>
                                                    </label>
                                                    <input type="text" class="form-control" name="filter_column"
                                                        id="filter_column"
                                                        value="{{ old('filter_column', $filter->filter_column ?? '') }}"
                                                        placeholder="e.g. color, size">
                                                    @error('filter_column')
                                                        <div class="text-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="sort" class="form-label">
                                                        <i class="fas fa-sort me-1"></i>Sort Order
                                                    </label>
                                                    <input type="number" class="form-control" name="sort" id="sort"
                                                        value="{{ old('sort', $filter->sort ?? 0) }}" placeholder="0">
                                                    @error('sort')
                                                        <div class="text-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="status" class="form-label">
                                                        <i class="fas fa-toggle-on me-1"></i>Status
                                                    </label>
                                                    <select name="status" id="status" class="form-select">
                                                        <option value="1"
                                                            {{ old('status', $filter->status ?? 1) == 1 ? 'selected' : '' }}>
                                                            <i class="fas fa-check me-1"></i>Active
                                                        </option>
                                                        <option value="0"
                                                            {{ old('status', $filter->status ?? 1) == 0 ? 'selected' : '' }}>
                                                            <i class="fas fa-times me-1"></i>Inactive
                                                        </option>
                                                    </select>
                                                    @error('status')
                                                        <div class="text-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="card-footer">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save me-2"></i>{{ isset($filter) ? 'Update Filter' : 'Create Filter' }}
                                    </button>
                                    <a href="{{ route('filters.index') }}" class="btn btn-outline-secondary">
                                        <i class="fas fa-times me-2"></i>Cancel
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection

