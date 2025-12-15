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

        .breadcrumb-item.active a {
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
            background: linear-gradient(135deg, #06d6a0 0%, #118ab2 100%);
            color: white;
            border-radius: var(--border-radius) var(--border-radius) 0 0 !important;
            padding: 20px 25px;
            border: none;
            display: flex;
            justify-content: space-between;
            align-items: center;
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
            overflow-x: auto;
        }

        .btn {
            border-radius: 10px;
            padding: 12px 20px;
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

        .btn-sm {
            padding: 8px 12px;
            font-size: 0.85rem;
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

        .table {
            color: white;
            margin-bottom: 0;
        }

        .table thead th {
            border-bottom: 2px solid rgba(6, 214, 160, 0.3);
            background: rgba(6, 214, 160, 0.1);
            color: white;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
        }

        .table tbody tr {
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            transition: var(--transition);
        }

        .table tbody tr:hover {
            background: rgba(6, 214, 160, 0.1);
        }

        .table td {
            padding: 15px;
            vertical-align: middle;
            color: rgba(255, 255, 255, 0.9);
        }

        .alert {
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(15px);
            padding: 15px 20px;
            margin-bottom: 20px;
            color: white;
        }

        .alert-success {
            background: rgba(6, 214, 160, 0.15);
            border-color: rgba(6, 214, 160, 0.3);
        }

        .btn-close {
            background: rgba(255, 255, 255, 0.3);
            filter: brightness(0) invert(1);
        }

        .btn-close:hover {
            background: rgba(255, 255, 255, 0.5);
        }

        /* Status toggle styles */
        .updateFilterStatus {
            font-size: 1.4rem;
            cursor: pointer;
            transition: var(--transition);
        }

        .updateFilterStatus:hover {
            transform: scale(1.2);
            filter: drop-shadow(0 0 8px rgba(6, 214, 160, 0.6));
        }

        /* Actions column */
        a[href*="edit"],
        .btn-delete-filter {
            color: #06d6a0;
            text-decoration: none;
            transition: var(--transition);
            font-size: 1.1rem;
            margin-right: 10px;
        }

        a[href*="edit"]:hover {
            color: #118ab2;
            transform: scale(1.2);
        }

        .btn-delete-filter {
            cursor: pointer;
            color: #ef476f !important;
        }

        .btn-delete-filter:hover {
            color: #ff5a7f !important;
            transform: scale(1.2);
        }

        /* DataTables styling */
        .dataTables_info,
        .dataTables_length,
        .dataTables_paginate {
            color: rgba(255, 255, 255, 0.7) !important;
        }

        .dataTables_paginate .paginate_button {
            color: rgba(255, 255, 255, 0.7) !important;
            border: 1px solid rgba(6, 214, 160, 0.3) !important;
            background: rgba(6, 214, 160, 0.1) !important;
            border-radius: 6px !important;
            margin: 0 4px !important;
        }

        .dataTables_paginate .paginate_button:hover,
        .dataTables_paginate .paginate_button.current {
            background: linear-gradient(135deg, #06d6a0, #118ab2) !important;
            color: white !important;
            border-color: #06d6a0 !important;
        }

        /* DataTables search input styling */
        .dataTables_wrapper .dataTables_filter input {
            background: rgba(255,255,255,0.03) !important;
            color: #fff !important;
            border: 1px solid rgba(255,255,255,0.04) !important;
            padding: 6px 12px !important;
            border-radius: 6px !important;
        }

        .dataTables_filter label {
            color: #fff !important;
        }
    </style>

    <main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        <h3 class="mb-0">
                            <i class="fas fa-filter me-2"></i>{{ $title }}
                        </h3>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item active"><a href="#">{{ $title }}</a></li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <!--end::App Content Header-->

        <!--begin::App Content-->
        <div class="app-content">
            <div class="container-fluid">
                @if (Session::has('success_message'))
                    <div class="alert alert-success alert-dismissable fade show">
                        <i class="fas fa-check-circle me-2"></i>
                        <strong>Success!</strong> {{ Session::get('success_message') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title mb-0">
                            <i class="fas fa-list me-2"></i>All Filters
                        </h3>
                        @if ($filtersModule['edit_access'] == 1 || $filtersModule['full_access'] == 1)
                            <a href="{{ route('filters.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i>Add Filter
                            </a>
                        @endif
                    </div>

                    <div class="card-body">
                        <table class="table table-bordered table-striped" id="filters">
                            <thead>
                                <tr>
                                    <th>
                                        <i class="fas fa-hashtag me-2"></i>ID
                                    </th>
                                    <th>
                                        <i class="fas fa-tag me-2"></i>Filter Name
                                    </th>
                                    <th>
                                        <i class="fas fa-sitemap me-2"></i>Categories
                                    </th>
                                    <th>
                                        <i class="fas fa-toggle-on me-2"></i>Status
                                    </th>
                                    <th>
                                        <i class="fas fa-cog me-2"></i>Actions
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($filters as $filter)
                                    <tr>
                                        <td>{{ $filter->id }}</td>
                                        <td><strong>{{ $filter->filter_name }}</strong></td>
                                        <td>
                                            @if ($filter->categories->count())
                                                <span class="badge bg-info">{{ $filter->categories->count() }} selected</span>
                                                <br>
                                                <small style="color: rgba(255, 255, 255, 0.6);">
                                                    {{ $filter->categories->pluck('name')->join(', ') }}
                                                </small>
                                            @else
                                                <span style="color: rgba(255, 255, 255, 0.4);">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($filtersModule['edit_access'] == 1 || $filtersModule['full_access'] == 1)
                                                <a href="javascript:void(0);" class="updateFilterStatus"
                                                    data-filter-id="{{ $filter->id }}"
                                                    title="{{ $filter->status == 1 ? 'Click to deactivate' : 'Click to activate' }}">
                                                    <i
                                                        class="{{ $filter->status == 1 ? 'fas fa-toggle-on' : 'fas fa-toggle-off' }}"
                                                        style="color: {{ $filter->status == 1 ? '#06d6a0' : 'rgba(255, 255, 255, 0.4)' }}"></i>
                                                </a>
                                            @else
                                                <span style="color: {{ $filter->status == 1 ? '#06d6a0' : '#ef476f' }}">
                                                    <i class="{{ $filter->status == 1 ? 'fas fa-check-circle' : 'fas fa-times-circle' }}"></i>
                                                    {{ $filter->status == 1 ? 'Active' : 'Inactive' }}
                                                </span>
                                            @endif
                                        </td>

                                        <td>
                                            <div style="display: flex; gap: 8px; align-items: center;">
                                                @if ($filtersModule['edit_access'] == 1 || $filtersModule['full_access'] == 1)
                                                    <a href="{{ route('filters.edit', $filter->id) }}"
                                                        title="Edit Filter">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                @endif

                                                @if ($filtersModule['full_access'] == 1)
                                                    <form action="{{ route('filters.destroy', $filter->id) }}" method="POST"
                                                        style="display:inline-block">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="button" class="btn-delete-filter" data-module="filter"
                                                            data-id="{{ $filter->id }}"
                                                            title="Delete Filter">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                @endif

                                                @if ($filtersModule['view_access'] == 1 || $filtersModule['edit_access'] == 1 || $filtersModule['full_access'] == 1)
                                                    <a href="{{ route('filter-values.index', $filter->id) }}"
                                                        class="btn btn-sm btn-secondary"
                                                        title="Manage Filter Values">
                                                        <i class="fas fa-list me-1"></i>Manage
                                                    </a>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </main>
@endsection

