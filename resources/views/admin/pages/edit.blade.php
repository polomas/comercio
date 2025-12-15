@extends('admin.layout.layout')
@section('content')
    <style>
        :root { --primary: #4361ee; --secondary: #7209b7; --border-radius: 12px; --box-shadow: 0 10px 30px rgba(0,0,0,0.08); --transition: all 0.3s ease; }
        .modern-background{background:transparent;padding:30px 20px}
        .app-content-header{background:rgba(255,255,255,0.03);border-radius:var(--border-radius);padding:20px;border:1px solid rgba(255,255,255,0.06);margin-bottom:20px}
        .card{border:none;border-radius:var(--border-radius);background:transparent}
        .card-header{background:linear-gradient(135deg,var(--primary),var(--secondary));color:#fff;padding:18px;border-radius:var(--border-radius) var(--border-radius) 0 0}
        .card-title{font-weight:600;font-size:1.2rem}
        .card-body{padding:25px;background:rgba(255,255,255,0.02);border-radius:0 0 var(--border-radius) var(--border-radius)}
        .form-section{background:rgba(255,255,255,0.02);padding:18px;border-radius:10px;border:1px solid rgba(67,97,238,0.06);margin-bottom:20px}
        .section-title{font-weight:600;color:var(--primary);margin-bottom:12px}
        .form-label{font-weight:600;margin-bottom:6px;color:#fff}
        .form-control{border-radius:8px;padding:10px 12px;border:1px solid rgba(255,255,255,0.12);background:rgba(255,255,255,0.03);color:#fff}
        .form-columns{display:grid;grid-template-columns:1fr 1fr;gap:20px}
        .full-width{grid-column:1 / -1}
        @media(max-width:768px){.form-columns{grid-template-columns:1fr}}
    </style>

    <main class="app-main modern-background">
        <div class="app-content-header">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <div class="col-sm-6">
                        <h3 class="header-title"><i class="fas fa-file-alt"></i> Edit Page</h3>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="#"><i class="fas fa-home"></i> Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Edit Page</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="app-content">
            <div class="container-fluid">
                <div class="row g-4">
                    <div class="col-12">
                        <div class="card mb-4">
                            <div class="card-header">
                                <div class="card-title"><i class="fas fa-edit"></i> Edit Page</div>
                            </div>

                            <form action="{{ url('admin/pages/'.$page->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="card-body">
                                    @if (Session::has('error_message'))
                                        <div class="alert alert-danger">{{ Session::get('error_message') }}</div>
                                    @endif
                                    @if (Session::has('success_message'))
                                        <div class="alert alert-success">{{ Session::get('success_message') }}</div>
                                    @endif
                                    @if ($errors->any())
                                        <div class="alert alert-danger">
                                            <ul class="mb-0">
                                                @foreach ($errors->all() as $error)
                                                    <li>{!! $error !!}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif
                                    <div class="form-columns">
                                        <div class="form-section full-width">
                                            <h4 class="section-title"><i class="fas fa-info-circle"></i> Page Details</h4>

                                            <div class="mb-3">
                                                <label class="form-label">Title</label>
                                                <input type="text" name="title" class="form-control" value="{{ old('title', $page->title) }}" required>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label">URL</label>
                                                <input type="text" name="url" class="form-control" value="{{ old('url', $page->url) }}" required>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label">Description</label>
                                                <textarea id="description" name="description" class="form-control description" rows="6">{{ old('description', $page->description) }}</textarea>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label">Meta Title</label>
                                                <input type="text" name="meta_title" class="form-control" value="{{ old('meta_title', $page->meta_title) }}">
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label">Meta Description</label>
                                                <textarea name="meta_description" class="form-control" rows="3">{{ old('meta_description', $page->meta_description) }}</textarea>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label">Meta Keywords</label>
                                                <input type="text" name="meta_keywords" class="form-control" value="{{ old('meta_keywords', $page->meta_keywords) }}">
                                            </div>

                                            <div class="mb-3 form-check">
                                                <input type="checkbox" name="status" value="1" class="form-check-input" id="status" {{ old('status', $page->status) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="status">Active</label>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label">Sort Order</label>
                                                <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $page->sort_order) }}">
                                            </div>

                                            <div class="mt-3">
                                                <button class="btn btn-primary">Update</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
