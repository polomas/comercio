@extends('front.layout.layout')
@section('title', 'Order Confirmation')
@section('content')

    <style>
        .section-title::before {
            display: none !important;
        }

        .product-table .badge {
            position: static !important;
            /* Anula el absolute */
            transform: none !important;
            /* Elimina posibles desplazamientos */
            margin: 0 auto;
            /* Asegura el centrado */
        }

        .confirmation-card {
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            border: none;
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 2rem;
        }

        .confirmation-header {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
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
            border-left: 3px solid #28a745;
        }

        .info-card.shipping {
            border-left-color: #667eea;
        }

        .product-table {
            font-size: 0.85rem;
            margin-bottom: 1rem;
            font-size: 1rem;
        }

        .product-table thead th {
            background: #28a745;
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
            font-size: 2rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #495057;
        }

        .detail-item {
            font-size: 1rem;
            margin-bottom: 0.3rem;
        }
    </style>

    <!-- Compact Header -->
    <div class="container-fluid bg-light mb-3 py-3">
        <div class="d-flex flex-column align-items-center justify-content-center">
            <h2 class="font-weight-bold text-success mb-1">Order Confirmed!</h2>
            <div class="d-inline-flex">
                <p class="m-0 small"><a href="{{ url('/') }}" class="text-muted">Home</a></p>
                <p class="m-0 px-1 text-muted small">-</p>
                <p class="m-0 text-muted small">Order Confirmation</p>
            </div>
        </div>
    </div>

    <!-- Compact Confirmation Section -->
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10">
                <!-- Main Confirmation Card -->
                <div class="card confirmation-card">
                    <div class="confirmation-header text-white">
                        <i data-ph-icon="check-circle" class="confirmation-icon"></i>
                        <h4 class="font-weight-bold mb-1">Thank You!</h4>
                        <div class="order-number">
                            <strong>Order #{{ $order->order_number }}</strong>
                        </div>
                    </div>

                    <div class="card-body p-3">
                        <!-- Order & Shipping Info -->
                        <div class="row compact-row mb-2">
                            <div class="col-md-6">
                                <div class="info-card">
                                    <h6 class="section-title">📦 Order Details</h6>
                                    <p class="detail-item mb-1"><strong>Date:</strong>
                                        {{ $order->created_at->format('M d, Y') }}</p>
                                    <p class="detail-item mb-1"><strong>Total:</strong> {!! formatCurrency($order->total) !!}</p>
                                    <p class="detail-item mb-1"><strong>Payment:</strong>
                                        {{ ucfirst($order->payment_method) }}</p>
                                    <p class="detail-item mb-0">
                                        <strong>Status:</strong>
                                        <span
                                            class="status-badge badge-{{ $order->status == 'pending' ? 'warning' : 'success' }}">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </p>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="info-card shipping">
                                    <h6 class="section-title">🚚 Shipping To</h6>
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
                                </div>
                            </div>
                        </div>

                        <!-- Order Items -->
                        <div class="mb-3">
                            <h6 class="section-title">🛍️ Order Items ({{ count($order->orderItems) }})</h6>
                            <div class="table-responsive">
                                <table class="table table-sm product-table mb-2">
                                    <thead>
                                        <tr>
                                            <th>Product</th>
                                            <th class="text-center">Size</th>
                                            <th class="text-center">Qty</th>
                                            <th class="text-right">Price</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($order->orderItems as $item)
                                            <tr>
                                                <td class="small">{{ Str::limit($item->product_name, 25) }}</td>
                                                <td class="text-center small">{{ $item->size ?? '-' }}</td>
                                                <td class="text-center">
                                                    <span
                                                        class="badge badge-primary badge-pill">{{ $item->quantity }}</span>
                                                </td>
                                                <td class="text-right font-weight-bold text-success small">
                                                    {!! formatCurrency($item->total_price) !!}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot class="bg-light">
                                        {{-- Subtotal --}}
                                        <tr>
                                            <td colspan="3" class="text-right small">Subtotal:</td>
                                            <td class="text-right small">
                                                {!! formatCurrency($order->subtotal) !!}
                                            </td>
                                        </tr>

                                        {{-- Descuento de Cupón (Opcional, si lo usas) --}}
                                        @if ($order->discount > 0)
                                            <tr>
                                                <td colspan="3" class="text-right small text-danger">Discount:</td>
                                                <td class="text-right small text-danger">
                                                    -{!! formatCurrency($order->discount) !!}
                                                </td>
                                            </tr>
                                        @endif

                                        {{-- Envío --}}
                                        @if ($order->shipping > 0)
                                            <tr>
                                                <td colspan="3" class="text-right small">Shipping:</td>
                                                <td class="text-right small">
                                                    +{!! formatCurrency($order->shipping) !!}
                                                </td>
                                            </tr>
                                        @endif

                                        {{-- Wallet Credit (Lo que te faltaba) --}}
                                        @if ($order->wallet_discount > 0)
                                            <tr>
                                                <td colspan="3" class="text-right small text-danger">Wallet Credit:</td>
                                                <td class="text-right small text-danger">
                                                    -{!! formatCurrency($order->wallet_discount) !!}
                                                </td>
                                            </tr>
                                        @endif

                                        {{-- IVA/TAX --}}
                                        @if (($order->tax_amount ?? 0) > 0)
                                            <tr>
                                                <td colspan="3" class="text-right small text-warning">IVA ({{ $order->tax_rate ?? 21 }}%):</td>
                                                <td class="text-right small text-warning">
                                                    +{!! formatCurrency($order->tax_amount) !!}
                                                </td>
                                            </tr>
                                        @endif

                                        {{-- Gran Total --}}
                                        <tr class="border-top">
                                            <td colspan="3" class="text-right font-weight-bold text-dark">Total:</td>
                                            <td class="text-right font-weight-bold text-success" style="font-size: 1.1rem;">
                                                {!! formatCurrency($order->total) !!}
                                            </td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>

                        <!-- Quick Status -->
                        <div class="alert alert-light border text-center py-2 mb-3">
                            <div class="d-flex justify-content-around align-items-center">
                                <div class="text-center">
                                    <i data-ph-icon="package" class="text-success d-block mb-1"></i>
                                    <small class="text-muted">Confirmed</small>
                                </div>
                                <div class="text-center">
                                    <i data-ph-icon="gear" class="text-muted d-block mb-1"></i>
                                    <small class="text-muted">Processing</small>
                                </div>
                                <div class="text-center">
                                    <i data-ph-icon="truck" class="text-muted d-block mb-1"></i>
                                    <small class="text-muted">Shipping</small>
                                </div>
                                <div class="text-center">
                                    <i data-ph-icon="check-square" class="text-muted d-block mb-1"></i>
                                    <small class="text-muted">Delivered</small>
                                </div>
                            </div>
                        </div>

                        <!-- Bank Transfer Instructions -->
                        @if($order->payment_method === 'banktransfer')
                        <div class="alert alert-info mt-3">
                            <h6 class="alert-heading"><i class="fas fa-university"></i> Bank Transfer Instructions</h6>
                            <p class="mb-2">Please transfer the total amount to the following bank account:</p>
                            <div class="bank-details">
                                <p><strong>Bank Name:</strong> Your Bank Name</p>
                                <p><strong>Account Name:</strong> Your Company Name</p>
                                <p><strong>Account Number:</strong> 1234567890</p>
                                <p><strong>IBAN:</strong> GB29 NWBK 6016 1331 9268 19</p>
                                <p><strong>SWIFT/BIC:</strong> NWBKGB2L</p>
                                <p><strong>Reference:</strong> Order #{{ $order->order_number }}</p>
                            </div>
                            <p class="mb-0 mt-2">Once the payment is received, your order will be processed. Please send the proof of payment to <a href="mailto:support@yourcompany.com">support@yourcompany.com</a>.</p>
                        </div>
                        @endif

                        <!-- Action Buttons -->
                        <div class="action-buttons text-center">
                            @if($order->payment_method === 'card' && $order->payment_status === 'pending')
                                <a href="{{ route('user.orders.pay.page', ['order' => $order->id]) }}" class="btn btn-primary">
                                    <i data-ph-icon="credit-card" class="mr-1"></i>Pay Now
                                </a>
                            @elseif($order->payment_method === 'paypal' && $order->payment_status === 'pending')
                                <div id="paypal-button-container" class="d-inline-block"></div>
                                <div id="paypal-errors" class="text-danger mt-2" role="alert"></div>
                            @endif

                            <a href="{{ url('/') }}" class="btn btn-success">
                                <i data-ph-icon="house" class="mr-1"></i>Continue Shopping
                            </a>

                            <a href="{{ route('user.orders.index') }}" class="btn btn-outline-primary">
                                <i data-ph-icon="list" class="mr-1"></i>My Orders
                            </a>
                        </div>

                        <!-- Quick Support -->
                        <div class="text-center mt-2 pt-2 border-top">
                            <p class="text-muted small mb-0">
                                Questions? <a href="#" class="text-primary">Contact Support</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
@if($order->payment_method === 'paypal' && $order->payment_status === 'pending')
<script>
console.log('PayPal condition met: method={{ $order->payment_method }}, status={{ $order->payment_status }}');

let paypalConfig = null;

fetch('{{ route("paypal.config") }}')
.then(resp => {
    console.log('PayPal config fetch response:', resp);
    return resp.json();
})
.then(config => {
    console.log('PayPal config loaded:', config);
    paypalConfig = config;
    const script = document.createElement('script');
    script.src = `https://www.paypal.com/sdk/js?client-id=${config.clientId}&currency=${config.currency}&components=buttons`;
    document.head.appendChild(script);
    script.onload = () => {
        console.log('PayPal SDK loaded');
        // Render PayPal buttons
        window.paypal.Buttons({
            createOrder: async () => {
                console.log('Creating PayPal order for amount: {{ $order->total }}');
                const resp = await fetch('{{ route("paypal.create") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ amount: {{ $order->total }}, currency: paypalConfig.currency, order_id: {{ $order->id }} })
                });
                const data = await resp.json();
                console.log('PayPal create response:', data);
                if (!resp.ok) throw new Error(data.error || 'Failed to create PayPal order');
                return data.id;
            },
            onApprove: async (data) => {
                console.log('PayPal approved, capturing:', data);
                const resp = await fetch('{{ route("paypal.capture") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ paypal_order_id: data.orderID, order_id: {{ $order->id }} })
                });
                const captureData = await resp.json();
                console.log('PayPal capture response:', captureData);
                if (!resp.ok) throw new Error(captureData.error || 'Capture failed');

                // Success, redirect to confirmation
                window.location.reload();
            },
            onError: (err) => {
                console.error('PayPal error:', err);
                document.getElementById('paypal-errors').textContent = 'PayPal payment failed';
            }
        }).render('#paypal-button-container');
    };
})
.catch(err => {
    console.error('Failed to load PayPal config:', err);
    document.getElementById('paypal-errors').textContent = 'Failed to load PayPal configuration';
});
</script>
@else
<script>
console.log('PayPal condition NOT met: method={{ $order->payment_method }}, status={{ $order->payment_status }}');
</script>
@endif
@endpush
