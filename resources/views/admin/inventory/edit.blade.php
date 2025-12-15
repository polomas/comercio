@extends('admin.layout.layout')
@section('content')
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

            .btn-success {
                background: linear-gradient(90deg,#10b981,#059669) !important;
                border: none;
                color: #fff !important;
            }

            .btn-warning {
                background: linear-gradient(90deg,#f59e0b,#d97706) !important;
                border: none;
                color: #fff !important;
            }

            .btn-info {
                background: linear-gradient(90deg,#06b6d4,#0891b2) !important;
                border: none;
                color: #fff !important;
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
                        <h3 class="mb-0">Edit Inventory - {{ $product->product_name }}</h3>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="{{ route('admin.inventory.index') }}">Inventory</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Edit</li>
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
                    <div class="col-md-8">
                        <!-- Edit Form Card -->
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title">Update Stock Information</h5>
                            </div>
                            <div class="card-body">
                                <form method="POST" action="{{ route('admin.inventory.update', $product->id) }}">
                                    @csrf
                                    @method('PUT')

                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label for="stock" class="form-label">Current Stock</label>
                                            <input type="number" name="stock" id="stock" class="form-control"
                                                   value="{{ $product->stock }}" min="0" required>
                                            <div class="form-text">Enter the current quantity in stock.</div>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="stock_alert" class="form-label">Stock Alert Level</label>
                                            <input type="number" name="stock_alert" id="stock_alert" class="form-control"
                                                   value="{{ $product->stock_alert }}" min="0" required>
                                            <div class="form-text">Alert when stock falls below this level.</div>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label">Current Status</label>
                                            <p class="form-control-plaintext">
                                                <span class="badge bg-{{ $product->stock_status == 'in_stock' ? 'success' : ($product->stock_status == 'low_stock' ? 'warning' : 'danger') }}">
                                                    {{ ucfirst(str_replace('_', ' ', $product->stock_status)) }}
                                                </span>
                                            </p>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Product Code</label>
                                            <p class="form-control-plaintext">{{ $product->product_code }}</p>
                                        </div>
                                    </div>

                                    <div class="d-flex gap-2">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save"></i> Update Inventory
                                        </button>
                                        <a href="{{ route('admin.inventory.index') }}" class="btn btn-secondary">
                                            <i class="fas fa-arrow-left"></i> Back to Inventory
                                        </a>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <!-- Product Info Card -->
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title">Product Information</h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <strong>Name:</strong><br>
                                    {{ $product->product_name }}
                                </div>
                                <div class="mb-3">
                                    <strong>Category:</strong><br>
                                    {{ $product->category->name ?? 'N/A' }}
                                </div>
                                <div class="mb-3">
                                    <strong>Brand:</strong><br>
                                    {{ $product->brand->name ?? 'N/A' }}
                                </div>
                                <div class="mb-3">
                                    <strong>Price:</strong><br>
                                    ${{ number_format($product->final_price, 2) }}
                                </div>
                                @if($product->main_image)
                                    <div class="mb-3">
                                        <strong>Image:</strong><br>
                                        <img src="{{ asset('images/product_images/' . $product->main_image) }}" alt="{{ $product->product_name }}" class="img-fluid" style="max-width: 100px;">
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Quick Actions Card -->
                        <div class="card mt-3">
                            <div class="card-header">
                                <h5 class="card-title">Quick Actions</h5>
                            </div>
                            <div class="card-body">
                                <button type="button" class="btn btn-success btn-sm w-100 mb-2" onclick="adjustStock(1)">
                                    <i class="fas fa-plus"></i> +1 Stock
                                </button>
                                <button type="button" class="btn btn-warning btn-sm w-100 mb-2" onclick="adjustStock(-1)">
                                    <i class="fas fa-minus"></i> -1 Stock
                                </button>
                                <button type="button" class="btn btn-info btn-sm w-100" onclick="setToZero()">
                                    <i class="fas fa-ban"></i> Set to Zero
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <!--end::Row-->
            </div>
            <!--end::Container-->
        </div>
        <!--end::App Content-->
    </main>
@endsection

@section('scripts')
    <script>
        function adjustStock(amount) {
            const currentStock = parseInt(document.getElementById('stock').value) || 0;
            const newStock = Math.max(0, currentStock + amount);
            document.getElementById('stock').value = newStock;
        }

        function setToZero() {
            document.getElementById('stock').value = 0;
        }
    </script>
@endsection