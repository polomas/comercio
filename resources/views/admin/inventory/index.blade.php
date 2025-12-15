@extends('admin.layout.layout')
@section('content')
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.2/css/dataTables.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <main class="app-main">
        <style>
            :root {
                --gradient-start: #10b981;
                --gradient-end: #059669;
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

            .table {
                background: transparent;
                color: #e6eef8;
            }

            .table thead th {
                background: rgba(255,255,255,0.02);
                color: #cfe9ff;
            }

            .table tbody tr {
                background: rgba(255,255,255,0.01);
            }

            .table tbody tr:hover {
                background: rgba(255,255,255,0.03);
            }

            td, th {
                vertical-align: middle !important;
            }

            .my-badge {
                color: #fff;
                font-weight: 700;
            }

            .btn-success {
                background: linear-gradient(90deg,#10b981,#059669) !important;
                border: none;
                color: #fff !important;
            }

            .btn-primary {
                background: linear-gradient(90deg,#0ea5e9,#6366f1) !important;
                border: none;
                color: #fff !important;
            }

            .btn-secondary {
                background: rgba(255,255,255,0.04) !important;
                color: #fff !important;
                border: 1px solid rgba(255,255,255,0.04) !important;
            }

            .dropdown-menu {
                background: rgba(0,0,0,0.65) !important;
                color: #fff !important;
                border: 1px solid rgba(255,255,255,0.04) !important;
            }

            /* DataTables small tweaks */
            .dataTables_wrapper .dataTables_filter input {
                background: rgba(255,255,255,0.03) !important;
                color: #fff !important;
                border: 1px solid rgba(255,255,255,0.04) !important;
            }

            /* Make native selects readable on dark backgrounds */
            select.form-select, select.form-select option {
                background: rgba(0,0,0,0.4) !important;
                color: #fff !important;
            }

            /* Modal styling for dark theme */
            .modal-content {
                background: linear-gradient(135deg, rgba(16, 185, 129, 0.1), rgba(5, 150, 105, 0.1));
                backdrop-filter: blur(20px);
                border: 1px solid rgba(255, 255, 255, 0.1);
                color: #e6eef8;
                border-radius: 15px;
                box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
            }

            .modal-header {
                background: linear-gradient(90deg, var(--gradient-start), var(--gradient-end));
                color: #fff;
                border-bottom: 1px solid rgba(255, 255, 255, 0.1);
                border-radius: 15px 15px 0 0;
            }

            .modal-body {
                background: rgba(255, 255, 255, 0.02);
            }

            .modal-footer {
                background: rgba(255, 255, 255, 0.01);
                border-top: 1px solid rgba(255, 255, 255, 0.1);
                border-radius: 0 0 15px 15px;
            }

            .modal-backdrop {
                background-color: rgba(0, 0, 0, 0.8);
            }

            .modal {
                z-index: 1060;
            }

            .modal-backdrop {
                z-index: 1055;
            }

            .modal-dialog {
                display: flex;
                align-items: center;
                min-height: calc(100vh - 1rem);
            }

            .btn-close {
                filter: invert(1);
            }

            .alert {
                background: rgba(255, 255, 255, 0.05);
                border: 1px solid rgba(255, 255, 255, 0.1);
                color: #e6eef8;
            }

            .alert-info {
                background: rgba(14, 165, 233, 0.1);
                border-color: rgba(14, 165, 233, 0.3);
            }

            /* Responsive adjustments */
            @media (max-width: 767px) {
                .app-content-header { padding: 0.75rem; }
                .card .card-body { padding: 0.85rem; }
            }
        </style>
        <!--begin::App Content Header-->
        <div class="app-content-header" id="validator">
            <!--begin::Container-->
            <div class="container-fluid">
                <!--begin::Row-->
                <div class="row">
                    <div class="col-sm-6">
                        <h3 class="mb-0">Inventory Management</h3>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Inventory</li>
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
                        <!-- Filters Card -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="card-title">Filters</h5>
                            </div>
                            <div class="card-body">
                                <form method="GET" action="{{ route('admin.inventory.index') }}" class="row g-3">
                                    <div class="col-md-4">
                                        <label for="search" class="form-label">Search</label>
                                        <input type="text" name="search" id="search" class="form-control"
                                            placeholder="Search by product name or code..."
                                            value="{{ request('search') }}">
                                    </div>
                                    <div class="col-md-3">
                                        <label for="stock_status" class="form-label">Stock Status</label>
                                        <select name="stock_status" id="stock_status" class="form-select">
                                            <option value="">All Statuses</option>
                                            <option value="in_stock" {{ request('stock_status') == 'in_stock' ? 'selected' : '' }}>In Stock</option>
                                            <option value="low_stock" {{ request('stock_status') == 'low_stock' ? 'selected' : '' }}>Low Stock</option>
                                            <option value="out_of_stock" {{ request('stock_status') == 'out_of_stock' ? 'selected' : '' }}>Out of Stock</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">&nbsp;</label>
                                        <button type="submit" class="btn btn-primary w-100">
                                            <i class="fas fa-filter"></i> Filter
                                        </button>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">&nbsp;</label>
                                        <a href="{{ route('admin.inventory.index') }}" class="btn btn-secondary w-100">
                                            <i class="fas fa-refresh"></i> Reset
                                        </a>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- Inventory Table Card -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h3 class="card-title">Products Inventory</h3>
                                <div class="card-tools">
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.inventory.template') }}" class="btn btn-outline-secondary" title="Download Template">
                                            <i class="fas fa-file-excel"></i> Template
                                        </a>
                                        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#importModal">
                                            <i class="fas fa-upload"></i> Import Excel
                                        </button>
                                        <a href="{{ route('admin.inventory.export') }}" class="btn btn-primary">
                                            <i class="fas fa-download"></i> Export Excel
                                        </a>
                                        <button type="button" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#bulkUpdateModal">
                                            <i class="fas fa-edit"></i> Bulk Update
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <table id="inventory" class="table table-bordered table-striped" style="display: none;">
                                    <thead>
                                        <tr>
                                            <th><input type="checkbox" id="selectAll"></th>
                                            <th>Product</th>
                                            <th>Code</th>
                                            <th>Current Stock</th>
                                            <th>Alert Level</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($products as $product)
                                            <tr>
                                                <td><input type="checkbox" class="product-checkbox" value="{{ $product->id }}"></td>
                                                <td>
                                                    <div>
                                                        <strong>{{ $product->product_name }}</strong>
                                                    </div>
                                                    <small class="text-muted">{{ $product->category->name ?? 'N/A' }}</small>
                                                </td>
                                                <td>{{ $product->product_code }}</td>
                                                <td>
                                                    <span class="badge bg-{{ $product->stock > $product->stock_alert ? 'success' : ($product->stock > 0 ? 'warning' : 'danger') }}">
                                                        {{ $product->stock }}
                                                    </span>
                                                </td>
                                                <td>{{ $product->stock_alert }}</td>
                                                <td>
                                                    <span class="badge bg-{{ $product->stock_status == 'in_stock' ? 'success' : ($product->stock_status == 'low_stock' ? 'warning' : 'danger') }}">
                                                        {{ ucfirst(str_replace('_', ' ', $product->stock_status)) }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <a href="{{ route('admin.inventory.edit', $product->id) }}" class="btn btn-sm btn-primary">
                                                        <i class="fas fa-edit"></i> Edit
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>

                                <!-- Pagination -->
                                {{ $products->links() }}
                            </div>
                            <!-- /.card-body -->
                        </div>
                        <!-- /.card -->
                    </div>
                    <!-- /.col -->
                </div>
                <!--end::Row-->
            </div>
            <!--end::Container-->
        </div>
        <!--end::App Content-->
    </main>

    <!-- Bulk Update Modal -->
    <div class="modal fade" id="bulkUpdateModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Bulk Update Inventory</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="bulkUpdateForm" method="POST" action="{{ route('admin.inventory.bulk-update') }}">
                    @csrf
                    <div class="modal-body" id="bulkUpdateBody">
                        <!-- Products will be loaded here -->
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update All</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Import Excel Modal -->
    <div class="modal fade" id="importModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Import Inventory from Excel</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="{{ route('admin.inventory.import') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="excelFile" class="form-label">Select Excel File</label>
                            <input type="file" class="form-control" id="excelFile" name="file" accept=".xlsx,.xls,.csv" required>
                            <div class="form-text">
                                Supported formats: .xlsx, .xls, .csv (Max 10MB)
                            </div>
                        </div>
                        <div class="alert alert-info">
                            <strong>Instructions:</strong>
                            <ul class="mb-0 mt-2">
                                <li><a href="{{ route('admin.inventory.template') }}" target="_blank">Download Template</a> or Export current inventory first</li>
                                <li>Edit only the "Current Stock" and "Stock Alert Level" columns</li>
                                <li>Do not modify the "ID" column</li>
                                <li>Upload the modified file to update inventory</li>
                            </ul>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success">Import & Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection