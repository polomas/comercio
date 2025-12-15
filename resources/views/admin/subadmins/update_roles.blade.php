@extends('admin.layout.layout')
@section('content')
<style>
:root {
  --gradient-start: #3b82f6;
  --gradient-end: #60a5fa;
}

body {
  background: linear-gradient(135deg, var(--gradient-start), var(--gradient-end));
  min-height: 100vh;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.app-main {
  background: rgba(0, 0, 0, 0.15);
  backdrop-filter: blur(5px);
  border-radius: 10px;
  margin: 20px;
  padding: 20px;
  box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
}

.app-content-header {
  background: rgba(0, 0, 0, 0.25);
  backdrop-filter: blur(5px);
  border-radius: 8px;
  padding: 15px;
  margin-bottom: 20px;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.card {
  background: rgba(0, 0, 0, 0.2);
  backdrop-filter: blur(5px);
  border: 1px solid rgba(255, 255, 255, 0.3);
  border-radius: 10px;
  box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
  color: white;
  margin-bottom: 15px;
}

.card-header {
  background: linear-gradient(135deg, var(--gradient-start), var(--gradient-end));
  border-bottom: 1px solid rgba(255, 255, 255, 0.3);
  border-radius: 10px 10px 0 0;
  color: white;
  padding: 15px;
}

.card-title {
  margin: 0;
  font-weight: bold;
}

.card-body {
  padding: 20px;
}

.card-footer {
  background: rgba(0, 0, 0, 0.1);
  border-top: 1px solid rgba(255, 255, 255, 0.2);
  border-radius: 0 0 15px 15px;
  padding: 15px;
  text-align: end;
}

.form-check-input {
  background: rgba(0, 0, 0, 0.1);
  border: 1px solid rgba(255, 255, 255, 0.3);
  border-radius: 4px;
}

.form-check-input:checked {
  background-color: var(--gradient-end);
  border-color: var(--gradient-end);
}

.form-check-label {
  color: white;
  font-weight: normal;
}

.form-group label strong {
  color: white;
  font-size: 1.1rem;
}

.btn-primary {
  background: linear-gradient(135deg, var(--gradient-start), var(--gradient-end));
  border: none;
  border-radius: 25px;
  padding: 10px 20px;
  color: white;
  font-weight: bold;
  transition: all 0.3s ease;
}

.btn-primary:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 16px rgba(0, 0, 0, 0.3);
}

.alert {
  background: rgba(0, 0, 0, 0.2);
  backdrop-filter: blur(10px);
  border: 1px solid rgba(255, 255, 255, 0.2);
  border-radius: 10px;
  color: white;
}

.alert-danger {
  background: rgba(231, 76, 60, 0.8);
}

.alert-success {
  background: rgba(40, 167, 69, 0.8);
}

.btn-close {
  filter: invert(1);
}

.breadcrumb {
  background: rgba(0, 0, 0, 0.1);
  border-radius: 10px;
  padding: 10px;
}

.breadcrumb-item a {
  color: rgba(255, 255, 255, 0.8);
}

.breadcrumb-item.active {
  color: white;
}

@media (max-width: 768px) {
  .app-main {
    margin: 10px;
    padding: 10px;
  }

  .card-body {
    padding: 10px;
  }

  .form-check {
    margin-bottom: 10px;
  }
}
</style>
<main class="app-main">
    <!--begin::App Content Header-->
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6"><h3 class="mb-0">Admin Manage</h3></div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page"> {{$title}}</li>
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
     {{-- @foreach ($errors->all() as $error)
        <div class="alert alert-danger alert-dismissible fade show m-3" role="alert">
            <strong>Error!</strong> {!! $error !!}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        
    @endforeach --}}
   
    <!--begin::App Content-->
    <div class="app-content">
        <div class="container-fluid">
            <div class="row g-4">
                <div class="col-md-8">
                    <div class="card card-primary card-outline mb-4">
                        <div class="card-header">
                            <div class="card-title"> {{$title}}</div>
                        </div>
                        <form name="subadminForm" id="subadminForm" action="{{url('/admin/update-role/request/')}}" method="POST">
                            @csrf
                            <input type="hidden" name="subadmin_id" value="{{ trim($id) }}">
                            
                            @foreach ($modules as $module)
                                @php
                                    $viewAccess = ""; $editAccess = ""; $fullAccess = "";
                                    foreach ($subadminRoles as $role) {
                                        if($role['module'] == $module) {
                                            $viewAccess = $role['view_access'] == 1 ? 'checked' : "";
                                            $editAccess = $role['edit_access'] == 1 ? 'checked' : "";
                                            $fullAccess = $role['full_access'] == 1 ? 'checked' : "";
                                            break;
                                        }
                                    }
                                @endphp

                                <div class="card shadow-sm">
                                    <div class="card-body">
                                        <div class="form-group mb-3">
                                            <label for=""><strong>{{ ucwords(str_replace('_', ' ', $module)) }}:&nbsp;&nbsp;&nbsp;</strong></label>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" name="{{ $module }}[view]" value="1" {{ $viewAccess }}>
                                                <label class="form-check-label" for="{{ $module }}[view]">View Access</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" name="{{ $module }}[edit]" value="1" {{ $editAccess }}>
                                                <label class="form-check-label" for="{{ $module }}[edit]">Edit Access</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" name="{{ $module }}[full]" value="1" {{ $fullAccess }}>
                                                <label class="form-check-label" for="{{ $module }}[full]">Full Access</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach

                            <div class="card-footer text-end">
                                <button type="submit" class="btn btn-primary btn-sm"> <i class="fas fa-save m-1"></i> Save Changes</button>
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



