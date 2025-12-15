@extends('front.layout.layout')

@section('title', 'Order Details - ' . $order->order_number)

@section('content')

    <style>
        .confirmation-card {
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            border: none;
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 2rem;
        }

        .confirmation-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 1.5rem 1rem;
            text-align: center;
        }

        .confirmation-icon {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
            display: block;
        }

        .order-number {
            background: rgba(255, 255, 255, 0.2);
            padding: 0.4rem 1rem;
            border-radius: 20px;
            display: inline-block;
            margin: 0.5rem 0;
            font-size: 0.9rem;
        }

        .info-card {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 1rem;
            border-left: 3px solid #667eea;
        }

        .info-card.shipping {
            border-left-color: #28a745;
        }

        .info-card.payment {
            border-left-color: #ffc107;
        }

        .product-table {
            font-size: 0.85rem;
            margin-bottom: 1rem;
            font-size: 1rem;
        }

        .product-table thead th {
            background: #667eea;
            color: white;
            border: none;
            padding: 0.75rem;
            font-size: 1rem;
        }

        .product-table tbody td {
            font-size: 1rem;
            padding: 0.75rem;
            border-color: #f1f3f4;
        }

        /* Evitar que badges se vean cortados por el border-radius del card */
        .confirmation-card .product-table tbody td {
            padding-right: 1rem;
            /* espacio adicional a la derecha */
            padding-left: 0.75rem;
        }

        .confirmation-card .product-table tbody td .badge {
            position: relative;
            /* para z-index */
            z-index: 5;
            /* encima de otros elementos */
        }

        .status-badge {
            padding: 0.3rem 0.8rem;
            border-radius: 15px;
            font-size: 0.75rem;
        }

        .action-buttons .btn {
            border-radius: 20px;
            padding: 0.5rem 1.5rem;
            font-size: 0.85rem;
            margin: 0.25rem;
        }

        .compact-row {
            margin: -0.25rem;
        }

        .compact-row .col-md-6 {
            padding: 0.25rem;
        }

        .section-title {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #495057;

        }

        .section-title::before {
            display: none !important;
        }


        .detail-item {
            font-size: 1rem;
            margin-bottom: 0.3rem;
        }

        .status-tracker {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 1.5rem;
            margin-bottom: 1rem;
        }

        .tracker-step {
            text-align: center;
            position: relative;
        }

        .tracker-step.active .tracker-icon {
            color: #28a745;
        }

        .tracker-step.completed .tracker-icon {
            color: #28a745;
        }

        .tracker-step.pending .tracker-icon {
            color: #6c757d;
        }

        .tracker-icon {
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
        }

        .tracker-line {
            position: absolute;
            top: 0.75rem;
            left: 50%;
            width: 100%;
            height: 2px;
            background: #dee2e6;
            z-index: 1;
        }

        .tracker-step:first-child .tracker-line {
            left: 50%;
        }

        .tracker-step:last-child .tracker-line {
            width: 50%;
        }
    </style>

    <!-- Compact Header -->
    <div class="container-fluid bg-light mb-3 py-3">
        <div class="d-flex flex-column align-items-center justify-content-center">
            <h2 class="font-weight-bold text-primary mb-1">Order Details</h2>
            <div class="d-inline-flex">
                <p class="m-0 small"><a href="{{ url('/') }}" class="text-muted">Home</a></p>
                <p class="m-0 px-1 text-muted small">-</p>
                <p class="m-0 small"><a href="{{ route('user.orders.index') }}" class="text-muted">My Orders</a></p>
                <p class="m-0 px-1 text-muted small">-</p>
                <p class="m-0 text-muted small">Order #{{ $order->order_number }}</p>
            </div>
        </div>
    </div>

    <!-- Compact Order Details Section -->
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-md-12">
                <!-- Main Order Card -->
                <div class="card confirmation-card">
                    <div class="confirmation-header text-white">
                        <i data-ph-icon="package" class="confirmation-icon"></i>
                        <h4 class="font-weight-bold mb-1">Order Details</h4>
                        <div class="order-number">
                            <strong>Order #{{ $order->order_number }}</strong>
                        </div>
                    </div>

                    <div class="card-body p-3">
                        <!-- Order Status Tracker -->
                        <div class="status-tracker mb-4">
                            <div class="row">
                                <div
                                    class="col-3 tracker-step {{ $order->status == 'pending' || $order->status == 'processing' || $order->status == 'shipped' || $order->status == 'delivered' ? 'completed' : 'pending' }}">
                                    <div class="tracker"></div>
                                    <i data-ph-icon="clock" class="tracker-icon"></i>
                                    <small class="d-block" style="font-size: 1rem;">Pending</small>
                                </div>
                                <div
                                    class="col-3 tracker-step {{ $order->status == 'processing' || $order->status == 'shipped' || $order->status == 'delivered' ? 'completed' : 'pending' }}">
                                    <div class="tracker"></div>
                                    <i data-ph-icon="gear" class="tracker-icon"></i>
                                    <small class="d-block" style="font-size: 1rem;">Processing</small>
                                </div>
                                <div
                                    class="col-3 tracker-step {{ $order->status == 'shipped' || $order->status == 'delivered' ? 'completed' : 'pending' }}">
                                    <div class="tracker"></div>
                                    <i data-ph-icon="truck" class="tracker-icon"></i>
                                    <small class="d-block" style="font-size: 1rem;">Shipped</small>
                                </div>
                                <div
                                    class="col-3 tracker-step {{ $order->status == 'delivered' ? 'completed' : 'pending' }}">
                                    <div class="tracker"></div>
                                    <i data-ph-icon="check-square" class="tracker-icon"></i>
                                    <small class="d-block" style="font-size: 1rem;">Delivered</small>
                                </div>
                            </div>
                        </div>

                        <!-- Order & Shipping Info -->
                        <div class="row compact-row mb-3">
                            <div class="col-md-4">
                                <div class="info-card">
                                    <h6 class="section-title" style="text-decoration: none;">📦 Order Details</h6>
                                    <p class="detail-item mb-1"><strong>Date:</strong>
                                        {{ $order->created_at->format('M d, Y') }}</p>
                                    <p class="detail-item mb-1"><strong>Total:</strong> {!! formatCurrency($order->total) !!}</p>
                                    <p class="detail-item mb-1"><strong>Payment:</strong>
                                        {{ ucfirst($order->payment_method) }}</p>
                                    <p class="detail-item mb-0">
                                        <strong>Status:</strong>
                                        <span class="status-badge badge-{{ getStatusColor($order->status) }}">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </p>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="info-card shipping">
                                    <h6 class="section-title" style="text-decoration: none; border-bottom: none;">🚚
                                        Shipping Info</h6>
                                    @if ($order->address)
                                        <div class="shipping-details">
                                            <p class="detail-item mb-1"><strong>{{ $order->address->full_name }}</strong>
                                            </p>
                                            <p class="detail-item mb-1 small">{{ $order->address->address_line_1 }}</p>
                                            @if ($order->address->address_line_2)
                                                <p class="detail-item mb-1 small">{{ $order->address->address_line_2 }}</p>
                                            @endif
                                            <p class="detail-item mb-1 small">{{ $order->address->city }},
                                                {{ $order->address->state }}</p>
                                            <p class="detail-item mb-0 small">{{ $order->address->country }}</p>
                                        </div>
                                    @endif
                                    @if ($order->status === 'shipped' && ($order->tracking_number || $order->shipping_partner))
                                        <div class="mt-3">
                                            <p class="mb-1"><strong>Tracking Number:</strong>
                                                <span class="text-primary">{{ $order->tracking_number }}</span>
                                            </p>
                                            @if ($order->tracking_link)
                                                <p><a href="{{ $order->tracking_link }}" class="btn btn-sm btn-primary"
                                                        target="_blank" rel="noopener noreferrer">Track Package</a></p>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="info-card payment">
                                    <h6 class="section-title" style="text-decoration: none; border-bottom: none;">💳 Payment
                                        Info</h6>
                                    <p class="detail-item mb-1"><strong>Method:</strong>
                                        {{ ucfirst($order->payment_method) }}</p>
                                    <p class="detail-item mb-1">
                                        <strong>Status:</strong>
                                        <span
                                            class="status-badge badge-{{ getPaymentStatusColor($order->payment_status) }}">
                                            {{ ucfirst($order->payment_status) }}
                                        </span>
                                    </p>
                                    <p class="detail-item mb-0"><strong>Subtotal:</strong> {!! formatCurrency($order->subtotal) !!}</p>
                                    <p class="detail-item mb-0"><strong>Shipping:</strong> {!! formatCurrency($order->shipping) !!}</p>
                                    @if ($order->discount > 0)
                                        <p class="detail-item mb-0"><strong>Discount:</strong> -{!! formatCurrency($order->discount) !!}</p>
                                    @endif
                                    @if ($order->wallet_discount > 0)
                                        <p class="detail-item mb-0"><strong>Wallet Credit:</strong> -{!! formatCurrency($order->wallet_discount) !!}
                                        </p>
                                    @endif
                                    @if (($order->tax_amount ?? 0) > 0)
                                        <p class="detail-item mb-0"><strong>IVA ({{ $order->tax_rate ?? 21 }}%):</strong> +{!! formatCurrency($order->tax_amount) !!}
                                        </p>
                                    @endif
                                </div>

                                @if($order->payment_method === 'banktransfer' && $order->payment_status === 'pending')
                                <div class="mt-3">
                                    <h6 class="section-title">📎 Upload Proof of Payment</h6>
                                    <form action="{{ route('user.orders.upload.proof', $order) }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <div class="form-group">
                                            <label for="proof">Select file (JPG, PNG, PDF - Max 2MB):</label>
                                            <input type="file" class="form-control" name="proof" id="proof" accept=".jpg,.jpeg,.png,.pdf" required>
                                        </div>
                                        <button type="submit" class="btn btn-primary mt-2">Upload Proof</button>
                                    </form>
                                    @if($order->proof_of_payment)
                                        <p class="mt-2 text-success">Proof uploaded: <a href="{{ asset('storage/' . $order->proof_of_payment) }}" target="_blank">View</a></p>
                                    @endif
                                </div>
                                @endif
                            </div>
                        </div>

                        <!-- Order Items -->
                        <div class="mb-3">
                            <h6 class="section-title" style="text-decoration: none;">🛍️ Order Items
                                ({{ count($order->orderItems) }})</h6>
                            <div class="table-responsive">
                                <table class="table table-sm product-table mb-2">
                                    <thead>
                                        <tr>
                                            <th>Product</th>
                                            <th class="text-center">Size</th>
                                            <th class="text-center">Qty</th>
                                            <th class="text-center">Unit Price</th>
                                            <th class="text-right">Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($order->orderItems as $item)
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="me-3">
                                                            @if ($item->product && $item->product->images && $item->product->images->isNotEmpty())
                                                                <img src="{{ asset('storage/' . $item->product->images->first()->image_path) }}"
                                                                    alt="{{ $item->product_name }}"
                                                                    style="width: 40px; height: 40px; object-fit: cover; border-radius: 4px;">
                                                            @else
                                                                <div
                                                                    style="width: 40px; height: 40px; background: #f8f9fa; display: flex; align-items: center; justify-content: center; border-radius: 4px;">
                                                                    <i class="fas fa-image text-muted"></i>
                                                                </div>
                                                            @endif
                                                        </div>
                                                        <div>
                                                            <strong
                                                                class="small">{{ Str::limit($item->product_name, 30) }}</strong>
                                                            @if ($item->product && $item->product->sku)
                                                                <br><small class="text-muted">SKU:
                                                                    {{ $item->product->sku }}</small>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="text-center small">{{ $item->size ?? '-' }}</td>
                                                <td class="text-center">
                                                    <span
                                                        class="badge badge-primary badge-pill">{{ $item->quantity }}</span>
                                                </td>
                                                <td class="text-center font-weight-bold text-success small">
                                                    {!! formatCurrency($item->unit_price) !!}
                                                </td>
                                                <td class="text-right font-weight-bold text-success small">
                                                    {!! formatCurrency($item->total_price) !!}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot class="bg-light">
                                        <tr>
                                            <td colspan="3"></td>
                                            <td class="text-center font-weight-bold">Subtotal:</td>
                                            <td class="text-right font-weight-bold">{!! formatCurrency($order->subtotal) !!}</td>
                                        </tr>
                                        @if ($order->discount > 0)
                                            <tr>
                                                <td colspan="3"></td>
                                                <td class="text-center font-weight-bold text-danger">Discount:</td>
                                                <td class="text-right font-weight-bold text-danger">
                                                    -{!! formatCurrency($order->discount) !!}</td>
                                            </tr>
                                        @endif
                                        @if ($order->wallet_discount > 0)
                                            <tr>
                                                <td colspan="3"></td>
                                                <td class="text-center font-weight-bold text-danger">Wallet Credit:</td>
                                                <td class="text-right font-weight-bold text-danger">
                                                    -{!! formatCurrency($order->wallet_discount) !!}</td>
                                            </tr>
                                        @endif
                                        @if (($order->tax_amount ?? 0) > 0)
                                            <tr>
                                                <td colspan="3"></td>
                                                <td class="text-center font-weight-bold text-warning">IVA ({{ $order->tax_rate ?? 21 }}%):</td>
                                                <td class="text-right font-weight-bold text-warning">
                                                    +{!! formatCurrency($order->tax_amount) !!}</td>
                                            </tr>
                                        @endif
                                        <tr>
                                            <td colspan="3"></td>
                                            <td class="text-center font-weight-bold">Shipping:</td>
                                            <td class="text-right font-weight-bold">{!! formatCurrency($order->shipping) !!}</td>
                                        </tr>
                                        <tr>
                                            <td colspan="3"></td>
                                            <td class="text-center font-weight-bold">Total:</td>
                                            <td class="text-right font-weight-bold text-success">
                                                {!! formatCurrency($order->total) !!}
                                            </td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="action-buttons text-center">
                            <a href="{{ url('/') }}" class="btn btn-success">
                                <i data-ph-icon="house" class="mr-1"></i>Continue Shopping
                            </a>
                            <a href="{{ route('user.orders.index') }}" class="btn btn-outline-primary">
                                <i data-ph-icon="list" class="mr-1"></i>My Orders
                            </a>
                            @if ($order->status === 'pending')
                                <form action="{{ route('user.orders.cancel', $order->id) }}" method="POST"
                                    class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger"
                                        onclick="return confirm('Are you sure you want to cancel this order?')">
                                        <i data-ph-icon="x-circle" class="mr-1"></i>Cancel Order
                                    </button>
                                </form>
                            @endif
                        </div>

                        <!-- Quick Support -->
                        <div class="text-center mt-3 pt-3 border-top">
                            <p class="text-muted small mb-0">
                                Need help with your order? <a href="#" class="text-primary">Contact Support</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@php
    function getStatusColor($status)
    {
        switch ($status) {
            case 'pending':
                return 'warning';
            case 'processing':
                return 'info';
            case 'shipped':
                return 'primary';
            case 'delivered':
                return 'success';
            case 'cancelled':
                return 'danger';
            default:
                return 'secondary';
        }
    }

    function getPaymentStatusColor($status)
    {
        switch ($status) {
            case 'pending':
                return 'warning';
            case 'paid':
                return 'success';
            case 'failed':
                return 'danger';
            case 'refunded':
                return 'info';
            default:
                return 'secondary';
        }
    }
@endphp
