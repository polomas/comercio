@extends('admin.layout.layout')
@section('content')
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.2/css/dataTables.dataTables.min.css">
    <main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
            <!--begin::Container-->
            <div class="container-fluid">
                <!--begin::Row-->
                <div class="row">
                    <div class="col-sm-6">
                        <h3 class="mb-0">Brands Management</h3>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Brand</li>
                        </ol>
                    </div>
                </div>
                <!--end::Row-->
            </div>
            <!--end::Container-->
        </div>
        <!--end::App Content Header-->
        <!--begin::App Content-->
        <div class="app-content">
            <!--begin::Container-->
            <div class="container-fluid">
                <!--begin::Row-->
                <div class="row">
                    <div class="col-md-12">
                        <div class="card mb-4">
                            <div class="card-header" id="validator">
                                <h3 class="card-title">Brands</h3>
                                @if ($brandsModule['edit_access'] == 1 || $brandsModule['full_access'] == 1)
                                    <a style="float:right; display-inile-block" class="btn btn-block btn-primary btn-sm"
                                        href="{{ url('admin/brands/create') }}">
                                        Add Brand
                                    </a>
                                @endif
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body" id="validator">
                                @if (Session::has('success_message'))
                                    <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
                                        <strong>Success</strong>{{ Session::get('success_message') }}</strong>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"
                                            aria-label="Close"></button>
                                    </div>
                                @endif
                                <!-- filepath: resources/views/your_view.blade.php -->
                                <table id="brands" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Nombre</th>
                                            <th>URL</th>
                                            <th>Created On</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($brands as $brand)
                                            <tr>
                                                <td>{{ $brand->id }}</td>
                                                <td>{{ $brand->name }}</td>
                                                <td>{{ $brand->url }}</td>
                                                <td>{{ $brand->created_at->format('F j, Y, g:i a') }}</td>
                                                <td>
                                                    {{-- Toggle status --}}
                                                    @if ($brandsModule['edit_access'] == 1 || $brandsModule['full_access'] == 1)
                                                        @if ($brand->status == 1)
                                                            <a href="javascript:void(0)" class="updateBrandStatus"
                                                                data-brand-id="{{ $brand->id }}" style="color:#3f6ed3">
                                                                <i class="fas fa-toggle-on" data-status="1"></i>
                                                            </a>
                                                        @else
                                                            <a href="javascript:void(0)" class="updateBrandStatus"
                                                                data-brand-id="{{ $brand->id }}" style="color:grey">
                                                                <i class="fas fa-toggle-off" data-status="0"></i>
                                                            </a>
                                                        @endif
                                                        @if ($brandsModule['edit_access'] == 1 || $brandsModule['full_access'] == 1)
                                                            &nbsp;&nbsp;
                                                            {{-- Edit link --}}
                                                            <a href="{{ url('admin/brands/' . $brand->id . '/edit') }}">
                                                                <i class="fas fa-edit"></i></a>&nbsp;&nbsp;
                                                        @endif
                                                        @if ($brandsModule['full_access'] == 1)
                                                            <form action="{{ route('brands.destroy', $brand->id) }}"
                                                                method="POST" class="delete-brand-form"
                                                                style="display:inline">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="button" class="delete-brand-btn"
                                                                    style="border:none; background:none; color:#3f6dd3;"
                                                                    title="Delete Brand"
                                                                    data-brand-id="{{ $brand->id }}"
                                                                    data-brand-name="{{ $brand->name }}">
                                                                    <i class="fas fa-trash"></i>
                                                                </button>
                                                            </form>
                                                        @endif
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>

                            </div>
                            <!-- /.card-body -->

                        </div>
                        <!-- /.card -->

                        <!-- /.card -->
                    </div>
                    <!-- /.col -->

                    <!-- /.col -->
                </div>
                <!--end::Row-->
            </div>
            <!--end::Container-->
        </div>
        <!--end::App Content-->
    </main>
@endsection
