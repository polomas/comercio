@extends('admin.layout.layout')

@section('content')
    <main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
            <!--begin::Container-->
            <div class="container-fluid">
                <!--begin::Row-->
                <div class="row">
                    <div class="col-sm-6">
                        <h3 class="mb-0">Invoice #{{ $invoice_number }}</h3>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('orders.index') }}">Orders</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('orders.show', $order->id) }}">Order
                                    #{{ $order->order_number }}</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Invoice</li>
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
                <!-- Action Buttons -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="btn-group">
                            <button onclick="window.print()" class="btn btn-primary">
                                <i class="fas fa-print"></i> Print Invoice
                            </button>
                            <a href="{{ route('orders.generate-invoice', $order->id) }}?download=1" class="btn btn-success">
                                <i class="fas fa-download"></i> Download PDF
                            </a>
                            <a href="{{ route('orders.show', $order->id) }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Back to Order
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Invoice Content -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <!-- Invoice Header -->
                                <div class="row mb-4">
                                    <div class="col-sm-6">
                                        <h2 class="text-primary">{{ config('app.name', 'Your Company') }}</h2>
                                        <address>
                                            <strong>{{ $company['name'] }}</strong><br>
                                            {{ $company['address'] }}<br>
                                            Phone: {{ $company['phone'] }}<br>
                                            Email: {{ $company['email'] }}<br>
                                            @if (isset($company['tax_id']))
                                                Tax ID: {{ $company['tax_id'] }}
                                            @endif
                                        </address>
                                    </div>
                                    <div class="col-sm-6 text-sm-end">
                                        <h2 class="mb-1">INVOICE</h2>
                                        <div class="mb-2">
                                            <strong>Invoice #:</strong> {{ $invoice_number }}
                                        </div>
                                        <div class="mb-2">
                                            <strong>Date:</strong> {{ $invoice_date }}
                                        </div>
                                        <div class="mb-2">
                                            <strong>Due Date:</strong> {{ $due_date ?? 'Upon receipt' }}
                                        </div>
                                        <div class="mb-2">
                                            <strong>Order #:</strong> {{ $order->order_number }}
                                        </div>

                                        <!-- Código de Barras - VERSIÓN MEJORADA -->
                                        @if (isset($barcode))
                                            <div class="mt-3 barcode-container">
                                                <div class="barcode-wrapper">
                                                    <img src="data:image/png;base64,{{ $barcode }}"
                                                        alt="Código de Barras" class="barcode-image">
                                                </div>
                                                <div class="text-center mt-1">
                                                    <small class="barcode-number">{{ $invoice_number }}</small>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <!-- Order Status Information -->
                                <div class="row mb-4">
                                    <div class="col-12">
                                        <div class="card bg-light">
                                            <div class="card-body py-2">
                                                <div class="row">
                                                    <div class="col-md-3">
                                                        <strong>Order Status:</strong><br>
                                                        <span
                                                            class="badge bg-{{ $order->status == 'pending' ? 'warning' : ($order->status == 'confirmed' ? 'info' : ($order->status == 'processing' ? 'primary' : ($order->status == 'shipped' ? 'secondary' : ($order->status == 'delivered' ? 'success' : ($order->status == 'cancelled' ? 'danger' : 'dark'))))) }} fs-6">
                                                            {{ ucfirst($order->status) }}
                                                        </span>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <strong>Payment Status:</strong><br>
                                                        <span
                                                            class="badge bg-{{ $order->payment_status == 'pending' ? 'warning' : ($order->payment_status == 'paid' ? 'success' : ($order->payment_status == 'failed' ? 'danger' : ($order->payment_status == 'refunded' ? 'dark' : 'info'))) }} fs-6">
                                                            {{ ucfirst($order->payment_status) }}
                                                        </span>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <strong>Payment Method:</strong><br>
                                                        {{ ucfirst($order->payment_method) }}
                                                    </div>
                                                    <div class="col-md-3">
                                                        <strong>Order Date:</strong><br>
                                                        {{ $order->created_at->format('M d, Y') }}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Billing & Shipping Info -->
                                <div class="row mb-4">
                                    <div class="col-md-6">
                                        <div class="card">
                                            <div class="card-header bg-light">
                                                <h5 class="card-title mb-0">Bill To</h5>
                                            </div>
                                            <div class="card-body">
                                                @if ($order->user)
                                                    <strong>{{ $order->user->name }}</strong><br>
                                                    {{ $order->user->email }}
                                                @else
                                                    <span class="text-muted">Customer information not available</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="card">
                                            <div class="card-header bg-light">
                                                <h5 class="card-title mb-0">Ship To</h5>
                                            </div>
                                            <div class="card-body">
                                                @if ($order->address)
                                                    <strong>{{ $order->address->first_name }}
                                                        {{ $order->address->last_name }}</strong><br>
                                                    {{ $order->address->address }}<br>
                                                    @if ($order->address->address2)
                                                        {{ $order->address->address2 }}<br>
                                                    @endif
                                                    {{ $order->address->city }}, {{ $order->address->state }}
                                                    {{ $order->address->zip_code }}<br>
                                                    {{ $order->address->country }}<br>
                                                    Phone: {{ $order->address->phone }}
                                                @else
                                                    <span class="text-muted">Shipping address not available</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Order Items -->
                                <div class="table-responsive mb-4">
                                    <table class="table table-bordered">
                                        <thead class="table-dark">
                                            <tr>
                                                <th width="5%">#</th>
                                                <th width="45%">Product Description</th>
                                                <th width="10%">Size</th>
                                                <th width="10%">Unit Price</th>
                                                <th width="10%">Quantity</th>
                                                <th width="20%" class="text-end">Total</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($order->orderItems as $index => $item)
                                                <tr>
                                                    <td>{{ $index + 1 }}</td>
                                                    <td>
                                                        <strong>{{ $item->product_name }}</strong>
                                                        @if ($item->sku)
                                                            <br><small class="text-muted">SKU: {{ $item->sku }}</small>
                                                        @endif
                                                    </td>
                                                    <td>{{ $item->size ?: 'N/A' }}</td>
                                                    <td>${{ number_format($item->unit_price, 2) }}</td>
                                                    <td>{{ $item->quantity }}</td>
                                                    <td class="text-end">${{ number_format($item->total_price, 2) }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Totals -->
                                <div class="row">
                                    <div class="col-lg-4 ms-auto">
                                        <table class="table table-bordered">
                                            <tr>
                                                <td class="text-start"><strong>Subtotal:</strong></td>
                                                <td class="text-end">${{ number_format($order->subtotal, 2) }}</td>
                                            </tr>
                                            <tr>
                                                <td class="text-start"><strong>Shipping:</strong></td>
                                                <td class="text-end">${{ number_format($order->shipping, 2) }}</td>
                                            </tr>
                                            @if ($order->discount > 0)
                                                <tr>
                                                    <td class="text-start"><strong>Discount:</strong></td>
                                                    <td class="text-end text-danger">
                                                        -${{ number_format($order->discount, 2) }}</td>
                                                </tr>
                                            @endif
                                            @if ($order->tax > 0)
                                                <tr>
                                                    <td class="text-start"><strong>Tax:</strong></td>
                                                    <td class="text-end">${{ number_format($order->tax, 2) }}</td>
                                                </tr>
                                            @endif
                                            @if ($order->wallet_discount > 0)
                                                <tr>
                                                    <td class="text-start"><strong>Wallet Credit:</strong></td>
                                                    <td class="text-end text-success">
                                                        -${{ number_format($order->wallet_discount, 2) }}</td>
                                                </tr>
                                            @endif
                                            @if (($order->tax_amount ?? 0) > 0)
                                                <tr>
                                                    <td class="text-start"><strong>IVA ({{ $order->tax_rate ?? 21 }}%):</strong></td>
                                                    <td class="text-end text-warning">
                                                        +${{ number_format($order->tax_amount, 2) }}</td>
                                                </tr>
                                            @endif
                                            <tr class="table-active">
                                                <td class="text-start"><strong>GRAND TOTAL:</strong></td>
                                                <td class="text-end">
                                                    <strong>${{ number_format($order->total, 2) }}</strong>
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>

                                <!-- Notes -->
                                @if ($order->notes)
                                    <div class="row mt-4">
                                        <div class="col-12">
                                            <div class="card">
                                                <div class="card-header bg-light">
                                                    <h5 class="card-title mb-0">Order Notes</h5>
                                                </div>
                                                <div class="card-body">
                                                    {{ $order->notes }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <!-- Footer -->
                                <div class="row mt-5">
                                    <div class="col-12 text-center">
                                        <p class="text-muted">
                                            Thank you for your business!<br>
                                            If you have any questions about this invoice, please contact
                                            {{ $company['email'] }}<br>
                                            <strong>{{ $company['name'] }}</strong> |
                                            {{ $company['website'] ?? config('app.url') }}
                                        </p>
                                        <small class="text-muted">
                                            Invoice generated on: {{ now()->format('F d, Y \a\t h:i A') }}
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--end::Container-->
        </div>
        <!--end::App Content-->
    </main>

    <!-- Print Styles -->
    <style>
        @media print {

            .app-content-header,
            .btn-group,
            .breadcrumb {
                display: none !important;
            }

            .card {
                border: none !important;
                box-shadow: none !important;
            }

            .table-dark {
                background: #343a40 !important;
                color: white !important;
            }

            body {
                background: white !important;
                font-size: 12pt;
            }

            .badge {
                border: 1px solid #000 !important;
                color: #000 !important;
                background: transparent !important;
            }
        }

        .badge {
            font-size: 0.75em;
            font-weight: 600;
            padding: 0.5em 0.75em;
        }

        /* Estilos para el código de barras */
        .barcode-container {
            display: inline-block;
            padding: 10px;
            background: white;
            border: 1px solid #e0e0e0;
            border-radius: 5px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .barcode-wrapper {
            overflow: visible;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 70px;
            padding: 5px;
        }

        .barcode-image {
            max-width: 100%;
            height: auto;
            display: block;
            margin: 0 auto;
        }

        .barcode-number {
            font-family: 'Courier New', monospace;
            font-weight: bold;
            letter-spacing: 1px;
            color: #333;
            background: #f8f9fa;
            padding: 2px 8px;
            border-radius: 3px;
            display: inline-block;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .barcode-container {
                padding: 8px;
            }

            .barcode-wrapper {
                min-height: 60px;
            }

            .barcode-number {
                font-size: 0.8rem;
            }
        }

        @media (max-width: 576px) {
            .text-sm-end {
                text-align: center !important;
            }

            .barcode-container {
                margin: 10px auto;
                display: block;
                max-width: 300px;
            }
        }
    </style>
@endsection
