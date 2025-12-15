@extends('admin.layout.layout')
@section('content')
    <style>
        :root {
            --primary: #7209b7;
            --primary-dark: #560bad;
            --secondary: #b5179e;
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
            margin-bottom: 30px;
        }

        .card-header {
            background: linear-gradient(135deg, #7209b7 0%, #b5179e 100%);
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
            background: linear-gradient(135deg, #7209b7, #b5179e);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(114, 9, 183, 0.4);
            background: linear-gradient(135deg, #560bad, #9d0d7a);
            color: white;
        }

        .btn-sm {
            padding: 8px 12px;
            font-size: 0.85rem;
        }

        .btn-warning {
            background: linear-gradient(135deg, #ffd166, #ffba33);
            color: #1a1a1a;
        }

        .btn-warning:hover {
            background: linear-gradient(135deg, #ffba33, #ff9f1c);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(255, 209, 102, 0.4);
            color: #1a1a1a;
        }

        .btn-danger {
            background: linear-gradient(135deg, #ef476f, #ff5a7f);
            color: white;
        }

        .btn-danger:hover {
            background: linear-gradient(135deg, #ff5a7f, #ff708d);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(239, 71, 111, 0.4);
            color: white;
        }

        .table {
            color: white;
            margin-bottom: 0;
            background: transparent;
        }

        .table thead th {
            border-bottom: 2px solid rgba(114, 9, 183, 0.3);
            background: rgba(114, 9, 183, 0.15) !important;
            color: white;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
            border: none;
        }

        .table tbody {
            background: transparent;
        }

        .table tbody tr {
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            transition: var(--transition);
            background: transparent !important;
        }

        .table tbody tr:hover {
            background: rgba(114, 9, 183, 0.15) !important;
        }

        .table td {
            padding: 15px;
            vertical-align: middle;
            color: rgba(255, 255, 255, 0.9);
            background: transparent !important;
            border-color: rgba(255, 255, 255, 0.1);
        }

        .table th {
            background: transparent !important;
            border-color: rgba(255, 255, 255, 0.1);
        }

        .badge {
            padding: 8px 12px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.85rem;
        }

        .badge.bg-success {
            background: linear-gradient(135deg, #06d6a0, #04a87a) !important;
        }

        .badge.bg-danger {
            background: linear-gradient(135deg, #ef476f, #ff5a7f) !important;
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

        /* DataTables styling */
        .dataTables_info,
        .dataTables_length,
        .dataTables_paginate {
            color: rgba(255, 255, 255, 0.7) !important;
        }

        .dataTables_paginate .paginate_button {
            color: rgba(255, 255, 255, 0.7) !important;
            border: 1px solid rgba(114, 9, 183, 0.3) !important;
            background: rgba(114, 9, 183, 0.1) !important;
            border-radius: 6px !important;
            margin: 0 4px !important;
        }

        .dataTables_paginate .paginate_button:hover,
        .dataTables_paginate .paginate_button.current {
            background: linear-gradient(135deg, #7209b7, #b5179e) !important;
            color: white !important;
            border-color: #7209b7 !important;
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
                        <h3>
                            <i class="fas fa-list me-2"></i>Manage Values - <strong>{{ $filter->filter_name }}</strong>
                        </h3>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="{{ route('filters.index') }}">Filters</a></li>
                            <li class="breadcrumb-item active text-white" aria-current="page">Filter Values</li>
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
                        <div class="card">
                            <div class="card-header d-flex align-items-center">
                                <h3 class="card-title mb-0">
                                    <i class="fas fa-plus-circle me-2"></i>Filter Values
                                </h3>
                                {{-- only show add button if full_access --}}
                                @if ($filterValuesModule['full_access'] ?? false)
                                    <a href="{{ route('filter-values.create', $filter->id) }}"
                                        class="btn btn-primary ms-auto">
                                        <i class="fas fa-plus me-2"></i>Add Value
                                    </a>
                                @endif
                            </div>
                            <div class="card-body">
                                @if (Session::has('success_message'))
                                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                                        <i class="fas fa-check-circle me-2"></i>
                                        <strong>Success!</strong> {{ Session::get('success_message') }}
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"
                                            aria-label="Close"></button>
                                    </div>
                                @endif
                                <table class="table table-bordered table-striped" id="filter_values">
                                    <thead>
                                        <tr>
                                            <th>
                                                <i class="fas fa-hashtag me-2"></i>ID
                                            </th>
                                            <th>
                                                <i class="fas fa-tag me-2"></i>Value
                                            </th>
                                            <th>
                                                <i class="fas fa-sort me-2"></i>Sort
                                            </th>
                                            <th>
                                                <i class="fas fa-toggle-on me-2"></i>Status
                                            </th>
                                            @if (($filterValuesModule['edit_access'] ?? false) || ($filterValuesModule['full_access'] ?? false))
                                                <th>
                                                    <i class="fas fa-cog me-2"></i>Actions
                                                </th>
                                            @endif
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($filterValues as $value)
                                            <tr>
                                                <td>{{ $value->id }}</td>
                                                <td><strong>{{ ucfirst($value->value) }}</strong></td>
                                                <td>
                                                    <span class="badge" style="background: rgba(114, 9, 183, 0.3); color: white;">
                                                        {{ $value->sort }}
                                                    </span>
                                                </td>
                                                <td>
                                                    @if ($value->status == 1)
                                                        <span class="badge bg-success">
                                                            <i class="fas fa-check-circle me-1"></i>Active
                                                        </span>
                                                    @else
                                                        <span class="badge bg-danger">
                                                            <i class="fas fa-times-circle me-1"></i>Inactive
                                                        </span>
                                                    @endif
                                                </td>
                                                @if (($filterValuesModule['edit_access'] ?? false) || ($filterValuesModule['full_access'] ?? false))
                                                    <td>
                                                        <div style="display: flex; gap: 8px;">
                                                            {{-- edit --}}
                                                            @if (($filterValuesModule['edit_access'] ?? false) || ($filterValuesModule['full_access'] ?? false))
                                                                <a href="{{ route('filter-values.edit', [$filter->id, $value->id]) }}"
                                                                    class="btn btn-sm btn-warning"
                                                                    title="Edit Value">
                                                                    <i class="fas fa-edit"></i>
                                                                </a>
                                                            @endif
                                                            @if ($filterValuesModule['full_access'] ?? false)
                                                                <form action="{{ route('filter-values.destroy', [$filter->id, $value->id]) }}"
                                                                    method="POST" style="display: inline-block">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit" class="btn btn-sm btn-danger confirmDelete" name="Filter Value"
                                                                        title="Delete Value">
                                                                        <i class="fas fa-trash"></i>
                                                                    </button>
                                                                </form>
                                                            @endif
                                                        </div>
                                                    </td>
                                                @endif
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
    </main>
@endsection

