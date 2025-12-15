@extends('admin.layout.layout')
@section('content')
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.2/css/dataTables.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <main class="app-main">
        <style>
            :root {
                --gradient-start: #0ea5e9;
                --gradient-end: #7c3aed;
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

            .btn-info {
                background: linear-gradient(90deg,#06b6d4,#3b82f6) !important;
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
                        <h3 class="mb-0">Orders Management</h3>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Orders</li>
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
                                <form method="GET" action="{{ route('orders.index') }}" class="row g-3">
                                    <div class="col-md-3">
                                        <label for="status" class="form-label">Status</label>
                                        <select name="status" id="status" class="form-select">
                                            <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>All
                                                Statuses</option>
                                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>
                                                Pending</option>
                                            <option value="confirmed"
                                                {{ request('status') == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                            <option value="processing"
                                                {{ request('status') == 'processing' ? 'selected' : '' }}>Processing
                                            </option>
                                            <option value="shipped" {{ request('status') == 'shipped' ? 'selected' : '' }}>
                                                Shipped</option>
                                            <option value="delivered"
                                                {{ request('status') == 'delivered' ? 'selected' : '' }}>Delivered</option>
                                            <option value="cancelled"
                                                {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                            <option value="refunded"
                                                {{ request('status') == 'refunded' ? 'selected' : '' }}>Refunded</option>
                                        </select>
                                    </div>
                                    <div class="col-md-5">
                                        <label for="search" class="form-label">Search</label>
                                        <input type="text" name="search" id="search" class="form-control"
                                            placeholder="Search by order number, customer name or email..."
                                            value="{{ request('search') }}">
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">&nbsp;</label>
                                        <button type="submit" class="btn btn-primary w-100">
                                            <i class="fas fa-filter"></i> Filter
                                        </button>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">&nbsp;</label>
                                        <a href="{{ route('orders.index') }}" class="btn btn-secondary w-100">
                                            <i class="fas fa-refresh"></i> Reset
                                        </a>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- Statistics Cards -->
                        <div class="row mb-4">
                            <div class="col-xl-2 col-md-4 col-sm-6">
                                <div class="card bg-primary text-white">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <h6 class="card-title">Total Orders</h6>
                                                <h4>{{ $totalOrders }}</h4>
                                            </div>
                                            <div class="align-self-center">
                                                <i class="fas fa-shopping-cart fa-2x"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-2 col-md-4 col-sm-6">
                                <div class="card bg-success text-white">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <h6 class="card-title">Completed</h6>
                                                <h4>{{ $completedOrders }}</h4>
                                            </div>
                                            <div class="align-self-center">
                                                <i class="fas fa-check-circle fa-2x"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-2 col-md-4 col-sm-6">
                                <div class="card bg-warning text-white">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <h6 class="card-title">Pending</h6>
                                                <h4>{{ $pendingOrders }}</h4>
                                            </div>
                                            <div class="align-self-center">
                                                <i class="fas fa-clock fa-2x"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-2 col-md-4 col-sm-6">
                                <div class="card bg-info text-white">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <h6 class="card-title">Processing</h6>
                                                <h4>{{ $processingOrders }}</h4>
                                            </div>
                                            <div class="align-self-center">
                                                <i class="fas fa-cog fa-2x"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-2 col-md-4 col-sm-6">
                                <div class="card bg-danger text-white">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <h6 class="card-title">Cancelled</h6>
                                                <h4>{{ $cancelledOrders }}</h4>
                                            </div>
                                            <div class="align-self-center">
                                                <i class="fas fa-times-circle fa-2x"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-2 col-md-4 col-sm-6">
                                <div class="card bg-secondary text-white">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <h6 class="card-title">Total Revenue</h6>
                                                <h4>${{ number_format($totalRevenue, 2) }}</h4>
                                            </div>
                                            <div class="align-self-center">
                                                <i class="fas fa-dollar-sign fa-2x"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Orders Table Card -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h3 class="card-title">Orders List</h3>
                                <div class="card-tools">
                                    <a href="{{ route('orders.statistics') }}" class="btn btn-info">
                                        <i class="fas fa-chart-bar"></i> View Statistics
                                    </a>
                                </div>
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body">
                                <table id="orders" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>Order #</th>
                                            <th>Customer</th>
                                            <th>Amount</th>
                                            <th>Items</th>
                                            <th>Status</th>
                                            <th>Payment</th>
                                            <th>Payment Method</th>
                                            <th>Date</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($orders as $order)
                                            <tr>
                                                <td>
                                                    <strong>{{ $order->order_number }}</strong>
                                                </td>
                                                <td>
                                                    @if ($order->user)
                                                        <div>
                                                            <strong>{{ $order->user->name }}</strong>
                                                        </div>
                                                        <small class="text-muted">{{ $order->user->email }}</small>
                                                    @else
                                                        <span class="text-danger">User Deleted</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <strong>${{ number_format($order->total, 2) }}</strong>
                                                    @if ($order->wallet_discount > 0)
                                                        <br>
                                                        <small class="text-success">
                                                            -${{ number_format($order->wallet_discount, 2) }} wallet
                                                        </small>
                                                    @endif
                                                </td>
                                                <td>
                                                    <span class="badge bg-primary">{{ $order->orderItems->count() }}
                                                        items</span>
                                                </td>
                                                <td>
                                                    <span class="my-badge badge-status-{{ $order->status }}">
                                                        {{ ucfirst($order->status) }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="my-badge badge-payment-{{ $order->payment_status }}">
                                                        {{ ucfirst($order->payment_status) }}
                                                    </span>
                                                </td>
                                                <td>
                                                    {{ ucfirst($order->payment_method) }}
                                                </td>
                                                <td>
                                                    {{ $order->created_at->format('M d, Y H:i') }}
                                                </td>
                                                <td>
                                                    <div class="btn-group btn-group-sm" role="group">
                                                        <!-- Ver Detalles -->
                                                        <a href="{{ route('orders.show', $order->id) }}"
                                                            class="btn btn-info" title="View Details">
                                                            <i class="fas fa-eye"></i>
                                                        </a>

                                                        <!-- Factura -->
                                                        <a href="{{ route('orders.generate-invoice', $order->id) }}"
                                                            class="btn btn-success" title="View Invoice" target="_blank">
                                                            <i class="fas fa-file-invoice"></i>
                                                        </a>

                                                        <!-- Dropdown Estados -->
                                                        {{-- <div class="btn-group">
                                                            <button type="button" class="btn btn-warning dropdown-toggle"
                                                                data-bs-toggle="dropdown" title="Order Actions">
                                                                <i class="fas fa-cog"></i>
                                                            </button>
                                                            <ul class="dropdown-menu">
                                                                <!-- Status Options -->
                                                                <li>
                                                                    <h6 class="dropdown-header">Order Status</h6>
                                                                </li>
                                                                @foreach (['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled', 'refunded'] as $status)
                                                                    <li>
                                                                        <a class="dropdown-item update-status"
                                                                            href="#"
                                                                            data-order-id="{{ $order->id }}"
                                                                            data-status="{{ $status }}">
                                                                            {{ ucfirst($status) }}
                                                                        </a>
                                                                    </li>
                                                                @endforeach --}}
{{-- 
                                                                <!-- Payment Status Options -->
                                                                <li>
                                                                    <hr class="dropdown-divider">
                                                                </li>
                                                                <li>
                                                                    <h6 class="dropdown-header">Payment Status</h6>
                                                                </li>
                                                                @foreach (['pending', 'paid', 'failed', 'refunded', 'partially_refunded'] as $paymentStatus)
                                                                    <li>
                                                                        <a class="dropdown-item update-payment-status"
                                                                            href="#"
                                                                            data-order-id="{{ $order->id }}"
                                                                            data-payment-status="{{ $paymentStatus }}">
                                                                            {{ ucfirst($paymentStatus) }}
                                                                        </a>
                                                                    </li>
                                                                @endforeach
                                                            </ul>
                                                        </div>

                                                        <!-- Acciones destructivas -->
                                                        @if ($order->status !== 'cancelled' && $order->status !== 'refunded')
                                                            <button type="button" class="btn btn-danger cancel-order-btn"
                                                                data-order-number="{{ $order->order_number }}"
                                                                data-order-amount="${{ number_format($order->total, 2) }}"
                                                                title="Cancel Order">
                                                                <i class="fas fa-times"></i>
                                                            </button>
                                                        @else
                                                            <button type="button"
                                                                class="btn btn-outline-danger delete-order-btn"
                                                                data-order-number="{{ $order->order_number }}"
                                                                title="Delete Order">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        @endif
                                                    </div> --}}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>

                                <!-- Pagination handled by DataTables (removed Laravel pagination) -->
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
@endsection

@section('scripts')
    <script src="https://cdn.datatables.net/2.3.2/js/dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function() {
            // Initialize DataTable
            $('#orders-table').DataTable({
                "paging": false, // We use Laravel pagination
                "searching": false, // We use custom search
                "ordering": true,
                "info": false,
                "autoWidth": false,
                "responsive": true,
                "order": [
                    [7, 'desc']
                ] // Order by date descending
            });

            // Update order status
            $('.update-status').on('click', function(e) {
                e.preventDefault();
                const orderId = $(this).data('order-id');
                const newStatus = $(this).data('status');

                Swal.fire({
                    title: 'Update Order Status?',
                    text: `Are you sure you want to change the status to "${newStatus}"?`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, update it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: `/admin/orders/${orderId}/status`,
                            type: 'PUT',
                            data: {
                                status: newStatus,
                                _token: '{{ csrf_token() }}'
                            },
                            success: function(response) {
                                Swal.fire(
                                    'Updated!',
                                    'Order status has been updated.',
                                    'success'
                                ).then(() => {
                                    location.reload();
                                });
                            },
                            error: function(xhr) {
                                Swal.fire(
                                    'Error!',
                                    'Failed to update order status.',
                                    'error'
                                );
                            }
                        });
                    }
                });
            });

            // Update payment status
            $('.update-payment-status').on('click', function(e) {
                e.preventDefault();
                const orderId = $(this).data('order-id');
                const paymentStatus = $(this).data('payment-status');

                Swal.fire({
                    title: 'Update Payment Status?',
                    text: `Are you sure you want to change the payment status to "${paymentStatus}"?`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, update it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: `/admin/orders/${orderId}/payment-status`,
                            type: 'PUT',
                            data: {
                                payment_status: paymentStatus,
                                _token: '{{ csrf_token() }}'
                            },
                            success: function(response) {
                                Swal.fire(
                                    'Updated!',
                                    'Payment status has been updated.',
                                    'success'
                                ).then(() => {
                                    location.reload();
                                });
                            },
                            error: function(xhr) {
                                Swal.fire(
                                    'Error!',
                                    'Failed to update payment status.',
                                    'error'
                                );
                            }
                        });
                    }
                });
            });



            // Cancel order
            $('.cancel-order-btn').on('click', function(e) {
                e.preventDefault();
                const orderNumber = $(this).data('order-number');
                const orderAmount = $(this).data('order-amount');
                const form = $(this).closest('form');

                Swal.fire({
                    title: 'Cancel Order?',
                    html: `
                        <div class="text-start">
                            <p>You are about to cancel the following order:</p>
                            <ul class="list-unstyled">
                                <li><strong>Order #:</strong> ${orderNumber}</li>
                                <li><strong>Amount:</strong> ${orderAmount}</li>
                            </ul>
                            <p class="text-danger mt-2"><strong>This action will refund any wallet credits used.</strong></p>
                        </div>
                    `,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, cancel order!',
                    cancelButtonText: 'Keep order'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });

            // Delete order
            $('.delete-order-btn').on('click', function(e) {
                e.preventDefault();
                const orderNumber = $(this).data('order-number');
                const orderDate = $(this).data('order-date');
                const form = $(this).closest('form');

                Swal.fire({
                    title: 'Delete Order?',
                    html: `
                        <div class="text-start">
                            <p>You are about to permanently delete the following order:</p>
                            <ul class="list-unstyled">
                                <li><strong>Order #:</strong> ${orderNumber}</li>
                                <li><strong>Date:</strong> ${orderDate}</li>
                            </ul>
                            <p class="text-danger mt-2"><strong>This action cannot be undone!</strong></p>
                        </div>
                    `,
                    icon: 'error',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, delete permanently!',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });

        // Status badge colors
        document.addEventListener('DOMContentLoaded', function() {
            const statusBadges = document.querySelectorAll('[class*="badge-status-"]');
            statusBadges.forEach(badge => {
                const status = badge.className.match(/badge-status-(\w+)/)[1];
                const colorMap = {
                    'pending': 'bg-warning',
                    'confirmed': 'bg-info',
                    'processing': 'bg-primary',
                    'shipped': 'bg-secondary',
                    'delivered': 'bg-success',
                    'cancelled': 'bg-danger',
                    'refunded': 'bg-dark'
                };
                badge.classList.add(colorMap[status] || 'bg-secondary');
            });

            // Payment status badge colors
            const paymentBadges = document.querySelectorAll('[class*="badge-payment-"]');
            paymentBadges.forEach(badge => {
                const status = badge.className.match(/badge-payment-(\w+)/)[1];
                const colorMap = {
                    'pending': 'bg-warning',
                    'paid': 'bg-success',
                    'failed': 'bg-danger',
                    'refunded': 'bg-dark',
                    'partially_refunded': 'bg-info'
                };
                badge.classList.add(colorMap[status] || 'bg-secondary');
            });
        });
    </script>

    <style>
        .my-badge {
            padding: 0.35em 0.65em;
            font-size: 0.75em;
            font-weight: 700;
            color: #fff;
            display: inline-block;
            line-height: 1;
            text-align: center;
            vertical-align: baseline;
            white-space: nowrap;
            border-radius: 0.375rem;
        }

        .my-badge.success {
            background-color: #28a745;
        }

        .my-badge.warning {
            background-color: #ffc107;
        }

        .my-badge.danger {
            background-color: #dc3545;
        }

        .badge {
            font-size: 0.75em;
            font-weight: 500;
        }

        .btn-group .btn {
            margin-right: 2px;
        }

        .card {
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        }

        .card .card-body {
            padding: 1.25rem;
        }

        .badge-status-pending,
        .badge-payment-pending {
            background-color: #ffc107 !important;
            color: #000 !important;
        }

        .badge-status-confirmed,
        .badge-payment-partially_refunded {
            background-color: #0dcaf0 !important;
            color: #fff !important;
        }

        .badge-status-processing {
            background-color: #0d6efd !important;
            color: #fff !important;
        }

        .badge-status-shipped {
            background-color: #6c757d !important;
            color: #fff !important;
        }

        .badge-status-delivered,
        .badge-payment-paid {
            background-color: #198754 !important;
            color: #fff !important;
        }

        .badge-status-cancelled,
        .badge-payment-failed {
            background-color: #dc3545 !important;
            color: #fff !important;
        }

        .badge-status-refunded,
        .badge-payment-refunded {
            background-color: #212529 !important;
            color: #fff !important;
        }

        /* Estilos base para todos los badges */
        .badge {
            font-size: 0.75em;
            font-weight: 500;
            padding: 0.35em 0.65e
        }

        .btn-group-sm .btn {
            padding: 0.25rem 0.5rem;
            font-size: 0.75rem;
            margin: 1px;
        }

        .btn-group .btn-group {
            margin: 0 2px;
        }

        /* Para los dropdowns que se ven cortados */
        .dropdown-menu {
            z-index: 1060;
        }
    </style>
@endsection
