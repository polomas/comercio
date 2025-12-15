@extends('admin.layout.layout')
@section('content')
    <style>
        :root {
            --primary: #4361ee;
            --primary-dark: #3a56d4;
            --secondary: #7209b7;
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

        .modern-background {
            background: transparent;
            min-height: 100vh;
            padding: 30px 20px;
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
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            border-radius: var(--border-radius) var(--border-radius) 0 0 !important;
            padding: 20px 25px;
            border: none;
        }

        .card-title {
            font-weight: 600;
            font-size: 1.4rem;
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
            border: 1px solid rgba(67, 97, 238, 0.1);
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
            box-shadow: 0 0 0 0.25rem rgba(67, 97, 238, 0.25);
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
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(67, 97, 238, 0.4);
        }

        .card-footer {
            background: transparent;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding: 20px 30px;
            display: flex;
            gap: 10px;
        }

        .text-danger {
            color: var(--danger) !important;
            font-size: 0.85rem;
            margin-top: 5px;
        }

        .alert {
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(15px);
            padding: 15px 20px;
        }

        .alert-danger {
            background: rgba(239, 71, 111, 0.15);
        }

        .alert-success {
            background: rgba(6, 214, 160, 0.15);
        }

        .mt-2 img {
            border-radius: 8px;
            border: 1px solid rgba(67, 97, 238, 0.3);
        }
    </style>

    <main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        <h3 class="mb-0">Category Management</h3>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a class="text-white" href="#">Home</a></li>
                            <li class="breadcrumb-item active text-white" aria-current="page">{{ $title }}</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <!--end::App Content Header-->
        @if (Session::has('error_message'))
            <div class="alert alert-danger alert-dismissible fade show m-3" role="alert">
                <strong>Error</strong> {{ Session::get('error_message') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if (Session::has('success_message'))
            <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
                <strong>Success</strong> {{ Session::get('success_message') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @foreach ($errors->all() as $error)
            <div class="alert alert-danger alert-dismissible fade show m-3" role="alert">
                <strong>Error!</strong> {!! $error !!}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endforeach
        <!--begin::App Content-->
        <div class="app-content">
            <div class="container-fluid">
                <form action="{{ !empty($category->id) ? route('categories.update', $category->id) : route('categories.store') }}"
                    method="POST" enctype="multipart/form-data">
                    @csrf
                    @if (!empty($category->id))
                        @method('PUT')
                    @endif

                    <div class="row g-4">
                        <!-- Left Column -->
                        <div class="col-lg-8">
                            <div class="card card-primary card-outline mb-4">
                                <div class="card-header">
                                    <div class="card-title">Basic Information</div>
                                </div>
                                <div class="card-body">
                                    <div class="form-section">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label" for="parent_id">Parent Category</label>
                                                    <select name="parent_id" id="parent_id" class="form-select">
                                                        <option value="">Main Category (No parent)</option>
                                                        @foreach ($getCategories as $parent)
                                                            <option value="{{ $parent->id }}"
                                                                {{ old('parent_id', $category->parent_id ?? '') == $parent->id ? 'selected' : '' }}>
                                                                {{ $parent->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    @error('parent_id')
                                                        <div class="text-danger">{{ $message }}</div>
                                                    @enderror
                                                    <input type="hidden" name="category_level"
                                                        value="{{ old('category_level', $category->category_level ?? 1) }}">
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label" for="category_discount">Discount (%)</label>
                                                    <input type="number" step="0.01" class="form-control" id="discount" name="discount"
                                                        placeholder="0.00"
                                                        value="{{ old('discount', $category->category_discount ?? '') }}">
                                                    @error('discount')
                                                        <div class="text-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label" for="name">Category Name</label>
                                                    <input type="text" class="form-control" id="name" name="name"
                                                        placeholder="Enter category name"
                                                        value="{{ old('name', $category->name ?? '') }}">
                                                    @error('name')
                                                        <div class="text-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label" for="url">Category URL (Slug)</label>
                                                    <input type="text" class="form-control" id="url" name="url"
                                                        placeholder="category-name"
                                                        value="{{ old('url', $category->url ?? '') }}">
                                                    @error('url')
                                                        <div class="text-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label" for="description">Description</label>
                                            <textarea class="form-control" id="description" name="description" placeholder="Enter category description"
                                                rows="3">{{ old('description', $category->description ?? '') }}</textarea>
                                            @error('description')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card card-primary card-outline mb-4">
                                <div class="card-header">
                                    <div class="card-title">SEO Settings</div>
                                </div>
                                <div class="card-body">
                                    <div class="form-section">
                                        <div class="mb-3">
                                            <label class="form-label" for="meta_title">Meta Title</label>
                                            <input type="text" class="form-control" name="meta_title" id="meta_title"
                                                placeholder="Enter Meta title (60 chars)"
                                                value="{{ old('meta_title', $category->meta_title ?? '') }}">
                                            @error('meta_title')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label" for="meta_description">Meta Description</label>
                                            <textarea class="form-control" name="meta_description"
                                                id="meta_description" placeholder="Enter Meta description (160 chars)" rows="2">{{ old('meta_description', $category->meta_description ?? '') }}</textarea>
                                            @error('meta_description')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label" for="meta_keywords">Meta Keywords</label>
                                            <input type="text" class="form-control" name="meta_keywords"
                                                id="meta_keywords" placeholder="keyword1, keyword2, keyword3"
                                                value="{{ old('meta_keywords', $category->meta_keywords ?? '') }}">
                                            @error('meta_keywords')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Right Column -->
                        <div class="col-lg-4">
                            <div class="card card-primary card-outline mb-4">
                                <div class="card-header">
                                    <div class="card-title">Category Image</div>
                                </div>
                                <div class="card-body">
                                    <div class="form-section">
                                        <div class="mb-3">
                                            <label class="form-label" for="image">Upload Image</label>
                                            <input type="file" class="form-control" id="image" name="image"
                                                accept="image/*">
                                            <small class="text-muted d-block mt-2">Recommended: 500x500px</small>
                                            @error('category_image')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        @if (!empty($category->image))
                                            <div class="mt-3" id="categoryImageBlock">
                                                <div style="background: rgba(255,255,255,0.05); border-radius: 10px; padding: 10px; text-align: center;">
                                                    <a target="_blank"
                                                        href="{{ url('front/images/categories/' . $category->image) }}">
                                                        <img src="{{ asset('front/images/categories/' . $category->image) }}"
                                                            width="120" style="border-radius: 8px; border: 1px solid rgba(67,97,238,0.3);" alt="Category Image">
                                                    </a>
                                                    <div class="mt-2">
                                                        <a href="javascript:void(0);" id="deleteCategoryImage"
                                                            data-category-id="{{ $category->id }}" class="text-danger text-decoration-none">
                                                            <i class="fas fa-trash me-1"></i>Delete
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="card card-primary card-outline mb-4">
                                <div class="card-header">
                                    <div class="card-title">Size Chart</div>
                                </div>
                                <div class="card-body">
                                    <div class="form-section">
                                        <div class="mb-3">
                                            <label class="form-label" for="size_chart">Upload Chart</label>
                                            <input type="file" class="form-control" id="size_chart" name="size_chart"
                                                accept="image/*">
                                            <small class="text-muted d-block mt-2">Image for size reference</small>
                                            @error('size_chart')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        @if (!empty($category->size_chart))
                                            <div class="mt-3" id="sizeChartImageBlock">
                                                <div style="background: rgba(255,255,255,0.05); border-radius: 10px; padding: 10px; text-align: center;">
                                                    <a target="_blank"
                                                        href="{{ url('front/images/sizecharts/' . $category->size_chart) }}">
                                                        <img src="{{ asset('front/images/sizecharts/' . $category->size_chart) }}"
                                                            width="120" style="border-radius: 8px; border: 1px solid rgba(67,97,238,0.3);" alt="Size Chart">
                                                    </a>
                                                    <div class="mt-2">
                                                        <a href="javascript:void(0);" id="deleteSizeChartImage"
                                                            data-category-id="{{ $category->id }}" class="text-danger text-decoration-none">
                                                            <i class="fas fa-trash me-1"></i>Delete
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="card card-primary card-outline mb-4">
                                <div class="card-header">
                                    <div class="card-title">Display Settings</div>
                                </div>
                                <div class="card-body">
                                    <div class="form-section">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="menu_status" value="1" id="menu_status"
                                                {{ !empty($category->menu_status) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="menu_status">
                                                Show in Header Menu
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card-footer d-grid gap-2" style="border-radius: var(--border-radius); background: transparent; border: none; padding: 0;">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-save me-2"></i>{{ !empty($category->id) ? 'Update Category' : 'Create Category' }}
                                </button>
                                <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary btn-lg">
                                    <i class="fas fa-times me-2"></i>Cancel
                                </a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <script>
        // Delete category image
        document.getElementById('deleteCategoryImage')?.addEventListener('click', function (e) {
            e.preventDefault();
            const categoryId = this.dataset.categoryId;
            if (confirm('Are you sure you want to delete this image?')) {
                fetch(`/admin/categories/${categoryId}/delete-image`, { method: 'POST' })
                    .then(r => r.json())
                    .then(d => {
                        if (d.success) document.getElementById('categoryImageBlock').remove();
                    });
            }
        });

        // Delete size chart image
        document.getElementById('deleteSizeChartImage')?.addEventListener('click', function (e) {
            e.preventDefault();
            const categoryId = this.dataset.categoryId;
            if (confirm('Are you sure you want to delete this image?')) {
                fetch(`/admin/categories/${categoryId}/delete-sizechart-image`, { method: 'POST' })
                    .then(r => r.json())
                    .then(d => {
                        if (d.success) document.getElementById('sizeChartImageBlock').remove();
                    });
            }
        });
    </script>
@endsection

