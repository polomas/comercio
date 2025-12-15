@extends('admin.layout.layout')
@section('content')
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.2/css/dataTables.dataTables.min.css">
    <main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        <h3 class="mb-0">Banner Management</h3>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Banners</li>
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
                    <div class="col-md-12">
                        <div class="card mb-4">
                            <div class="card-header" id="validator">
                                <h3 class="card-title">Banners</h3>
                                @if ($bannersModule['edit_access'] == 1 || $bannersModule['full_access'] == 1)
                                    <a style="float:right; display:inline-block" class="btn btn-block btn-primary btn-sm"
                                        href="{{ url('admin/banners/create') }}">
                                        Add Banner
                                    </a>
                                @endif
                            </div>
                            <div class="card-body" id="validator">
                                @if (Session::has('success_message'))
                                    <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
                                        <strong>Success:</strong> {{ Session::get('success_message') }}
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"
                                            aria-label="Close"></button>
                                    </div>
                                @endif
                                <table id="banners" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Image</th>
                                            <th>Type</th>
                                            <th>Link</th>
                                            <th>Title</th>
                                            <th>Alt Text</th>
                                            <th>Sort Order</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($banners as $banner)
                                            <tr>
                                                <td>{{ $banner->id }}</td>
                                                <td>
                                                    @if ($banner->image)
                                                        <img src="{{ asset('front/images/banners/' . $banner->image) }}"
                                                            width="80" alt="{{ $banner->alt }}">
                                                    @else
                                                        No Image
                                                    @endif
                                                </td>
                                                <td>{{ ucfirst($banner->type) }}</td>
                                                <td>{{ $banner->link }}</td>
                                                <td>{{ $banner->title }}</td>
                                                <td>{{ $banner->alt }}</td>
                                                <td>{{ $banner->sort }}</td>
                                                <td>
                                                    @if ($bannersModule['edit_access'] == 1 || $bannersModule['full_access'] == 1)
                                                        <a href="javascript:void(0)" class="updateBannerStatus"
                                                            data-banner-id="{{ $banner->id }}"
                                                            data-status="{{ $banner->status == 1 ? 'Active' : 'Inactive' }}">
                                                            @if ($banner->status == 1)
                                                                <i class="fas fa-toggle-on" style="color: #3f6ed3;"
                                                                    title="Active"></i>
                                                            @else
                                                                <i class="fas fa-toggle-off" style="color: grey;"
                                                                    title="Inactive"></i>
                                                            @endif
                                                        </a>
                                                    @else
                                                        @if ($banner->status == 1)
                                                            <i class="fas fa-toggle-on" style="color: #3f6ed3;"
                                                                title="Active"></i>
                                                        @else
                                                            <i class="fas fa-toggle-off" style="color: grey;"
                                                                title="Inactive"></i>
                                                        @endif
                                                    @endif
                                                </td>
                                                <td>
                                                    @if ($bannersModule['edit_access'] == 1 || $bannersModule['full_access'] == 1)
                                                        &nbsp;&nbsp;
                                                        {{-- Edit link --}}
                                                        <a href="{{ url('admin/banners/' . $banner->id . '/edit') }}"
                                                            title="Edit Banner">
                                                            <i class="fas fa-edit"></i>
                                                        </a>&nbsp;&nbsp;
                                                    @endif
                                                    @if ($bannersModule['full_access'] == 1)
                                                        <form action="{{ route('banners.destroy', $banner->id) }}"
                                                            method="POST" class="d-inline delete-form">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="button" class="btn-delete"
                                                                style="border:none; background:none; color:#3f6dd3;"
                                                                title="Delete Banner" data-id="{{ $banner->id }}"
                                                                data-name="{{ $banner->title }}">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    @endif
                                                    {{-- @endif --}}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--end::App Content-->
    </main>
@endsection
