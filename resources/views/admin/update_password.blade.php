@extends('admin.layout.layout')
@section('content')
<main class="app-main">
    <style>
        :root {
            --gradient-start: #1e293b;
            --gradient-end: #334155;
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

        .form-label {
            color: #e6eef8;
            font-weight: 600;
        }

        .btn-primary {
            background: linear-gradient(90deg,#1e293b,#334155) !important;
            border: none;
            color: #fff !important;
        }

        .btn-primary:hover {
            background: linear-gradient(90deg,#334155,#475569) !important;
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
                        <li class="breadcrumb-item active" aria-current="page">Update Password</li>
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
            <strong>Error</strong> {{!! $error !!}}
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
                            <div class="card-title">Update Password</div>
                        </div>
                        <form method="post" action="{{ route('admin.update-password.request') }}" class="needs-validation">
                            @csrf
                            <div class="card-body">
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email Address</label>
                                    <input type="email" class="form-control" id="email" name="email" value="{{ Auth::guard('admin')->user()->email }}" readonly />
                                </div>
                                <div class="mb-3">
                                    <label for="current_pwd" class="form-label">Current Password</label>
                                    <input type="password" class="form-control" id="current_pwd" name="current_pwd"  />
                                    <span id="verifyPwd"></span>
                                </div>
                                <div class="mb-3">
                                    <label for="new_pwd" class="form-label">New Password</label>
                                    <input type="password" class="form-control" id="new_pwd" name="new_pwd"  />
                                </div>
                                <div class="mb-3">
                                    <label for="confirm_pwd" class="form-label">Confirm Password</label>
                                    <input type="password" class="form-control" id="confirm_pwd" name="confirm_pwd" />
                                </div>
                            </div>
                            <div class="card-footer">
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
                <!-- Contenedores para gráficos -->
                {{-- <div class="col-md-6">
                    <div id="chart" style="height: 350px;"></div>
                    <div id="world-map" style="height: 400px;"></div>
                </div> --}}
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