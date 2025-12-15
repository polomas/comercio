@extends('admin.layout.layout')
@section('content')
    <style>
        :root {
            --primary: #0f172a;
            --accent: #ffb703;
            --muted: #94a3b8;
            --glass-bg: rgba(255, 255, 255, 0.04);
            --glass-border: rgba(255, 255, 255, 0.06);
            --glass-shadow: 0 8px 28px rgba(2, 6, 23, 0.45);
            --radius: 12px;
        }

        /* Header */
        .app-content-header {
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
            color: #fff;
            padding: 20px 22px;
            border-radius: var(--radius);
            box-shadow: 0 8px 30px rgba(2, 6, 23, 0.55);
            margin-bottom: 18px;
        }

        .app-content-header h3 { font-weight: 700; margin: 0; }

        /* Glass card */
        .glass-card {
            background: linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));
            border-radius: 14px;
            border: 1px solid var(--glass-border);
            box-shadow: var(--glass-shadow);
            padding: 22px;
        }

        .glass-header { font-size: 20px; font-weight: 700; color: #fff; margin-bottom: 14px; }

        /* Labels & controls */
        .form-group label { font-weight: 600; color: var(--muted); }

        .form-control, .form-select, input[type=file] {
            background: var(--glass-bg) !important;
            border: 1px solid var(--glass-border) !important;
            color: #fff !important;
            border-radius: 10px;
            padding: 10px 12px;
            transition: all .18s ease;
        }

        .form-control::placeholder { color: rgba(255,255,255,0.45) !important; }

        .form-control:focus, .form-select:focus {
            outline: none;
            box-shadow: 0 8px 24px rgba(30,58,138,0.12);
            border-color: #1e40af !important;
            background: rgba(255,255,255,0.03) !important;
        }

        /* Preview image */
        .preview-img { width: 100%; max-width: 320px; height: auto; display:block; border-radius:10px; border:1px solid var(--glass-border); }

        /* Button */
        .btn-primary {
            background: linear-gradient(135deg,#1e40af 0%, var(--accent) 100%);
            border: none; color: #fff; font-weight:700; border-radius:10px; padding:10px 14px;
        }

        .btn-primary:hover { transform: translateY(-2px); }

        /* Status checkbox as inline label */
        .form-group .text-white{ color: #e6eef8; margin-left:8px }

        /* Responsive tweaks */
        @media (max-width: 768px) {
            .preview-img { max-width: 100%; }
        }
    </style>

    <main class="app-main">

        <div class="app-content-header">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        <h3 class="mb-0 text-white">Banner Management</h3>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="#" class="text-warning">Home</a></li>
                            <li class="breadcrumb-item active text-white" aria-current="page">{{ $title }}</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <!-- FORMULARIO GLASS -->
        <div class="app-content">
            <div class="container-fluid">
                <div class="row g-4">
                    <div class="col-md-8">

                        <div class="glass-card">

                            <div class="glass-header">{{ $title }}</div>

                            <form name="bannerForm" id="bannerForm"
                                action="{{ isset($banner) ? route('banners.update', $banner->id) : route('banners.store') }}"
                                method="POST" enctype="multipart/form-data">

                                @csrf
                                @if (isset($banner))
                                    @method('PUT')
                                @endif

                                {{-- Alerts --}}
                                @if (Session::has('error_message'))
                                    <div class="alert alert-danger">{{ Session::get('error_message') }}</div>
                                @endif
                                @if (Session::has('success_message'))
                                    <div class="alert alert-success">{{ Session::get('success_message') }}</div>
                                @endif
                                @foreach ($errors->all() as $error)
                                    <div class="alert alert-danger">{{ $error }}</div>
                                @endforeach

                                <div class="form-group mb-3">
                                    <label>Banner Type</label>
                                    <select name="type" class="form-control">
                                        <option value="">Select Type</option>
                                        <option value="Slyder"
                                            {{ old('type', $banner->type ?? '') == 'Slyder' ? 'selected' : '' }}>Slyder
                                        </option>
                                        <option value="Fix"
                                            {{ old('type', $banner->type ?? '') == 'Fix' ? 'selected' : '' }}>Fix</option>
                                        <option value="Logo"
                                            {{ old('type', $banner->type ?? '') == 'Logo' ? 'selected' : '' }}>Logo</option>
                                    </select>
                                </div>

                                <div class="form-group mb-3">
                                    <label>Banner Title</label>
                                    <input type="text" class="form-control" name="title"
                                        value="{{ old('title', $banner->title ?? '') }}">
                                </div>

                                <div class="form-group mb-3">
                                    <label>Alt Text</label>
                                    <input type="text" class="form-control" name="alt"
                                        value="{{ old('alt', $banner->alt ?? '') }}">
                                </div>

                                <div class="form-group mb-3">
                                    <label>Banner Link</label>
                                    <input type="text" class="form-control" name="link"
                                        value="{{ old('link', $banner->link ?? '') }}">
                                </div>

                                <div class="form-group mb-3">
                                    <label>Banner Order</label>
                                    <input type="number" class="form-control" name="sort"
                                        value="{{ old('sort', $banner->sort ?? '') }}">
                                </div>

                                <div class="form-group mb-3">
                                    <label>Banner Image @if (!isset($banner->id))
                                            *
                                        @endif
                                    </label>
                                    <input type="file" name="image" class="form-control">

                                    @if (!empty($banner->image))
                                        <img src="{{ asset('front/images/banners/' . $banner->image) }}" width="100"
                                            class="preview-img" alt="Banner">
                                    @endif
                                </div>

                                <div class="form-group mb-3">
                                    <label>Status</label><br>
                                    <input type="checkbox" name="status" value="1"
                                        {{ old('status', isset($banner) ? $banner->status : 1) ? 'checked' : '' }}>
                                    <span class="text-white">Active</span>
                                </div>

                                <button type="submit" class="btn btn-primary w-100 mt-3">Submit</button>

                            </form>
                        </div>

                    </div>
                </div>
            </div>
        </div>

    </main>
@endsection
