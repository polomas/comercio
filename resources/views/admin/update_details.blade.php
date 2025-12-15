@extends('admin.layout.layout')
@section('content')
<main class="app-main">
    <style>
        :root {
            --gradient-start: #374151;
            --gradient-end: #4b5563;
            --glass-1: rgba(255,255,255,0.03);
            --glass-2: rgba(255,255,255,0.02);
            --border-glow: rgba(255,255,255,0.04);
        }

        .app-content-header {
            background: linear-gradient(135deg,var(--gradient-start),var(--gradient-end));
            color: #fff;
            padding: 1rem;
            border-radius: 0.5rem;
            box-shadow: 0 10px 30px rgba(2,6,23,0.5);
            margin-bottom: 1rem;
        }

        .app-content-header h3,
        .app-content-header .breadcrumb {
            color: #fff;
        }

        .card {
            background: linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));
            border: 1px solid var(--border-glow);
            backdrop-filter: blur(6px);
            color: #e6eef8;
        }

        .card-header {
            background: linear-gradient(90deg,var(--gradient-start),var(--gradient-end));
            color: #fff;
            border-bottom: none;
        }

        .card .card-title {
            color: #fff;
            font-weight: 700;
        }

        .form-control,
        .form-select {
            background: rgba(0,0,0,0.35) !important;
            border: 1px solid rgba(255,255,255,0.06) !important;
            color: #fff !important;
        }

        .form-control::placeholder {
            color: rgba(255,255,255,0.55) !important;
        }

        .form-control[readonly] {
            background: rgba(0,0,0,0.5) !important;
            color: rgba(255,255,255,0.7) !important;
        }

        .form-control[type="file"] {
            background: rgba(0,0,0,0.35) !important;
            border: 1px solid rgba(255,255,255,0.06) !important;
            color: #fff !important;
        }

        .form-control[type="file"]::-webkit-file-upload-button {
            background: rgba(255,255,255,0.1) !important;
            color: #fff !important;
            border: none !important;
            padding: 0.5rem 1rem !important;
            border-radius: 0.25rem !important;
            cursor: pointer !important;
        }

        .form-label {
            color: #e6eef8;
            font-weight: 600;
        }

        .btn-primary {
            background: linear-gradient(90deg,#374151,#4b5563) !important;
            border: none;
            color: #fff !important;
        }

        .btn-primary:hover {
            background: linear-gradient(90deg,#4b5563,#6b7280) !important;
        }

        .alert {
            background: rgba(255,255,255,0.05) !important;
            border: 1px solid rgba(255,255,255,0.1) !important;
            color: #e6eef8 !important;
        }

        .alert-danger {
            background: rgba(239, 68, 68, 0.1) !important;
            border-color: rgba(239, 68, 68, 0.3) !important;
            color: #fca5a5 !important;
        }

        .alert-success {
            background: rgba(34, 197, 94, 0.1) !important;
            border-color: rgba(34, 197, 94, 0.3) !important;
            color: #86efac !important;
        }

        #profileImageBlock a {
            color: #60a5fa !important;
            text-decoration: none;
        }

        #profileImageBlock a:hover {
            color: #93c5fd !important;
        }

        #deleteProfileImage {
            color: #f87171 !important;
        }

        #deleteProfileImage:hover {
            color: #fca5a5 !important;
        }

        /* Responsive adjustments */
        @media (max-width: 767px) {
            .app-content-header { padding: 0.75rem; }
            .card .card-body { padding: 0.85rem; }
        }
    </style>
    <!--begin::App Content Header-->
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6"><h3 class="mb-0">Admin Manage</h3></div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Update Details</li>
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
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="card card-primary card-outline mb-4">
                        <div class="card-header">
                            <div class="card-title">Update Details</div>
                        </div>
                        <form action="{{ route('admin.update-details.request') }}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="card-body">
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email Address</label>
                                    <input type="email" class="form-control" id="email"  value="{{ Auth::guard('admin')->user()->email }}" readonly style="background-color: #ccc">
                                </div>
                                <div class="mb-3">
                                    <label for="name" class="form-label">Name</label>
                                    <input type="text" class="form-control" id="name" name="name" value="{{ Auth::guard('admin')->user()->name }}">
                                </div>
                                <div class="mb-3">
                                    <label for="mobile" class="form-label">Mobile</label>
                                    <input type="text" class="form-control" id="mobile" name="mobile" value="{{ Auth::guard('admin')->user()->mobile }}" required>
                                </div>
                                <div class="mb-3">
                                    <label for="image" class="form-label">Image</label>
                                    <input type="file" class="form-control" id="image" name="image" accept="image/*">
                                    @if (!empty(Auth::guard('admin')->user()->image))
                                        <div id="profileImageBlock">
                                            <a target="_blank" href="{{ url('admin/images/photos/'.Auth::guard('admin')->user()->image)}}">View</a> |
                                            <input type="hidden" name="current_image" value="{{ Auth::guard('admin')->user()->image }}">
                                            <a href="javascript:void(0)" id="deleteProfileImage" class="text-danger" data-admin-id="{{ Auth::guard('admin')->user()->id }}">Delete</a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <div class="card-footer">
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
    // Example starter JavaScript for disabling form submissions if there are invalid fields
    (() => {
        'use strict';
        const forms = document.querySelectorAll('.needs-validation');
        Array.from(forms).forEach((form) => {
            form.addEventListener('submit', (event) => {
                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                form.classList.add('was-validated');
            }, false);
        });
    })();
</script>
@endsection