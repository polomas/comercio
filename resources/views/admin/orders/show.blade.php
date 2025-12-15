@extends('admin.layout.layout')

@section('content')
<style>
:root {
  --gradient-start: #1e3a8a;
  --gradient-end: #3b82f6;
}

body {
  background: linear-gradient(135deg, var(--gradient-start), var(--gradient-end));
  min-height: 100vh;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.app-main {
  background: rgba(0, 0, 0, 0.15);
  backdrop-filter: blur(10px);
  border-radius: 15px;
  margin: 20px;
  padding: 20px;
  box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
}

.app-content-header {
  background: rgba(0, 0, 0, 0.25);
  backdrop-filter: blur(10px);
  border-radius: 10px;
  padding: 15px;
  margin-bottom: 20px;
  box-shadow: 0 4px 16px rgba(0, 0, 0, 0.2);
}

.card {
  background: rgba(0, 0, 0, 0.2);
  backdrop-filter: blur(10px);
  border: 1px solid rgba(255, 255, 255, 0.2);
  border-radius: 15px;
  box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
  color: white;
}

.card-header {
  background: linear-gradient(135deg, var(--gradient-start), var(--gradient-end));
  border-bottom: 1px solid rgba(255, 255, 255, 0.2);
  border-radius: 15px 15px 0 0;
  color: white;
  padding: 15px;
}

.card-title {
  margin: 0;
  font-weight: bold;
}

.card-body {
  padding: 20px;
}

.table {
  background: rgba(0, 0, 0, 0.1);
  backdrop-filter: blur(5px);
  border-radius: 10px;
  overflow: hidden;
  color: white;
}

.table th {
  background: linear-gradient(135deg, var(--gradient-start), var(--gradient-end));
  border: none;
  color: white;
  font-weight: bold;
}

.table td {
  border: 1px solid rgba(255, 255, 255, 0.2);
  color: white;
  background: rgba(0, 0, 0, 0.1);
}

.table-light {
  background: rgba(0, 0, 0, 0.2) !important;
  color: white !important;
}

.bg-light {
  background: rgba(0, 0, 0, 0.2) !important;
  color: white !important;
}

.table-borderless {
  background: rgba(0, 0, 0, 0.1);
}

.table-borderless th, .table-borderless td {
  border: none;
  color: white;
  background: rgba(0, 0, 0, 0.1);
}

.badge {
  border-radius: 20px;
  font-weight: bold;
}

.btn {
  border-radius: 25px;
  padding: 8px 16px;
  font-weight: bold;
  transition: all 0.3s ease;
}

.btn:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 16px rgba(0, 0, 0, 0.3);
}

.btn-primary {
  background: linear-gradient(135deg, var(--gradient-start), var(--gradient-end));
  border: none;
  color: white;
}

.btn-success {
  background: linear-gradient(135deg, #10b981, #34d399);
  border: none;
  color: white;
}

.btn-warning {
  background: linear-gradient(135deg, #f59e0b, #fbbf24);
  border: none;
  color: white;
}

.btn-danger {
  background: linear-gradient(135deg, #ef4444, #f87171);
  border: none;
  color: white;
}

.alert {
  background: rgba(0, 0, 0, 0.2);
  backdrop-filter: blur(10px);
  border: 1px solid rgba(255, 255, 255, 0.2);
  border-radius: 10px;
  color: white;
}

.alert-success {
  background: rgba(40, 167, 69, 0.8);
}

.alert-danger {
  background: rgba(231, 76, 60, 0.8);
}

.breadcrumb {
  background: rgba(0, 0, 0, 0.1);
  border-radius: 10px;
  padding: 10px;
}

.breadcrumb-item a {
  color: rgba(255, 255, 255, 0.8);
}

.breadcrumb-item.active {
  color: white;
}

.img-thumbnail {
  border-radius: 8px;
  border: 2px solid rgba(255, 255, 255, 0.3);
}

.text-muted {
  color: rgba(255, 255, 255, 0.7) !important;
}

@media (max-width: 768px) {
  .app-main {
    margin: 10px;
    padding: 10px;
  }

  .card-body {
    padding: 10px;
  }

  .table {
    font-size: 0.8rem;
  }
}
</style>
    <main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
            <!--begin::Container-->
            <div class="container-fluid">
                <!--begin::Row-->
                <div class="row">
                    <div class="col-sm-6">
                        <h3 class="mb-0">Order Details</h3>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('orders.index') }}">Orders</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Order #{{ $order->order_number }}</li>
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
                    <!-- Columna Izquierda - Información Principal -->
                    <div class="col-md-8">
                        <!-- Order Information -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="card-title">Order Information</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <table class="table table-borderless">
                                            <tr>
                                                <th>Order Number:</th>
                                                <td><strong>{{ $order->order_number }}</strong></td>
                                            </tr>
                                            <tr>
                                                <th>Order Date:</th>
                                                <td>{{ $order->created_at->format('M d, Y H:i') }}</td>
                                            </tr>
                                            <tr>
                                                <th>Order Status:</th>
                                                <td>
                                                    <span class="badge badge-status-{{ $order->status }}">
                                                        {{ ucfirst($order->status) }}
                                                    </span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>Payment Status:</th>
                                                <td>
                                                    <span class="badge badge-payment-{{ $order->payment_status }}">
                                                        {{ ucfirst($order->payment_status) }}
                                                    </span>
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                    <div class="col-md-6">
                                        <table class="table table-borderless">
                                            <tr>
                                                <th>Payment Method:</th>
                                                <td>{{ ucfirst($order->payment_method) }}</td>
                                            </tr>
                                            <tr>
                                                <th>Customer:</th>
                                                <td>
                                                    @if ($order->user)
                                                        <strong>{{ $order->user->name }}</strong><br>
                                                        <small class="text-muted">{{ $order->user->email }}</small>
                                                    @else
                                                        <span class="text-danger">User Deleted</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>Customer Notes:</th>
                                                <td>{{ $order->notes ?: 'No notes' }}</td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Order Items -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="card-title">Order Items ({{ $order->orderItems->count() }})</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Product</th>
                                                <th>Size</th>
                                                <th>Price</th>
                                                <th>Quantity</th>
                                                <th>Total</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($order->orderItems as $item)
                                                <tr>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            @if ($item->product && $item->product->images && $item->product->images->count() > 0)
                                                                <img src="{{ asset($item->product->images->first()->image) }}"
                                                                    alt="{{ $item->product_name }}"
                                                                    class="img-thumbnail me-3"
                                                                    style="width: 60px; height: 60px; object-fit: cover;">
                                                            @else
                                                                <div class="bg-light d-flex align-items-center justify-content-center me-3"
                                                                    style="width: 60px; height: 60px;">
                                                                    <i class="fas fa-image text-muted"></i>
                                                                </div>
                                                            @endif
                                                            <div>
                                                                <strong>{{ $item->product_name }}</strong>
                                                                @if ($item->sku)
                                                                    <br>
                                                                    <small class="text-muted">SKU:
                                                                        {{ $item->sku }}</small>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>{{ $item->size ?: 'N/A' }}</td>
                                                    <td>${{ number_format($item->unit_price, 2) }}</td>
                                                    <td>{{ $item->quantity }}</td>
                                                    <td><strong>${{ number_format($item->total_price, 2) }}</strong></td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Order History & Tracking -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="card-title">Order History & Tracking</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Date & Time</th>
                                                <th>Status</th>
                                                <th>Shipping Partner</th>
                                                <th>Tracking Number</th>
                                                <th>Remarks</th>
                                                <th>Updated By</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($order->orderLogs as $log)
                                                <tr>
                                                    <td>
                                                        <small class="text-muted">
                                                            {{ $log->created_at->format('M d, Y') }}<br>
                                                            {{ $log->created_at->format('H:i') }}
                                                        </small>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            @if ($log->previous_status)
                                                                <span
                                                                    class="badge bg-secondary me-1">{{ ucfirst($log->previous_status) }}</span>
                                                                <i class="fas fa-arrow-right text-muted mx-1 small"></i>
                                                            @endif
                                                            <span
                                                                class="badge 
                                        @if ($log->new_status == 'pending') bg-warning text-dark
                                        @elseif($log->new_status == 'confirmed') bg-info
                                        @elseif($log->new_status == 'processing') bg-primary
                                        @elseif($log->new_status == 'shipped') bg-secondary
                                        @elseif($log->new_status == 'delivered') bg-success
                                        @elseif($log->new_status == 'cancelled') bg-danger
                                        @elseif($log->new_status == 'refunded') bg-dark
                                        @else bg-secondary @endif">
                                                                {{ ucfirst($log->new_status) }}
                                                            </span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        @if ($log->new_status == 'shipped' && $log->shipping_partner)
                                                            <span class="badge bg-info">{{ $log->shipping_partner }}</span>
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if ($log->new_status == 'shipped' && $log->tracking_number)
                                                            <code class="text-primary">{{ $log->tracking_number }}</code>
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if ($log->notes)
                                                            <small>{{ Str::limit($log->notes, 50) }}</small>
                                                            @if (strlen($log->notes) > 50)
                                                                <a href="javascript:void(0)" class="text-primary"
                                                                    data-bs-toggle="tooltip" title="{{ $log->notes }}">
                                                                    <i class="fas fa-eye"></i>
                                                                </a>
                                                            @endif
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if ($log->admin)
                                                            <div class="d-flex align-items-center">
                                                                <div
                                                                    class="avatar-sm bg-primary rounded-circle d-flex align-items-center justify-content-center me-2">
                                                                    <span
                                                                        class="text-white fw-bold">{{ substr($log->admin->name, 0, 1) }}</span>
                                                                </div>
                                                                <span>{{ $log->admin->name }}</span>
                                                            </div>
                                                        @else
                                                            <span class="text-muted">System</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="6" class="text-center text-muted py-4">
                                                        <i class="fas fa-history fa-2x mb-2"></i><br>
                                                        No history available
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Summary Stats -->
                                @if ($order->orderLogs->count() > 0)
                                    <div class="mt-3 p-3 bg-light rounded">
                                        <div class="row text-center">
                                            <div class="col-md-3">
                                                <small class="text-muted">First Update</small>
                                                <div class="fw-bold">
                                                    {{ $order->orderLogs->last()->created_at->format('M d, Y') }}</div>
                                            </div>
                                            <div class="col-md-3">
                                                <small class="text-muted">Last Update</small>
                                                <div class="fw-bold">
                                                    {{ $order->orderLogs->first()->created_at->format('M d, Y') }}</div>
                                            </div>
                                            <div class="col-md-3">
                                                <small class="text-muted">Total Updates</small>
                                                <div class="fw-bold">{{ $order->orderLogs->count() }}</div>
                                            </div>
                                            <div class="col-md-3">
                                                <small class="text-muted">Current Status</small>
                                                <div>
                                                    <span
                                                        class="badge 
                                @if ($order->status == 'pending') bg-warning text-dark
                                @elseif($order->status == 'confirmed') bg-info
                                @elseif($order->status == 'processing') bg-primary
                                @elseif($order->status == 'shipped') bg-secondary
                                @elseif($order->status == 'delivered') bg-success
                                @elseif($order->status == 'cancelled') bg-danger
                                @elseif($order->status == 'refunded') bg-dark
                                @else bg-secondary @endif">
                                                        {{ ucfirst($order->status) }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Columna Derecha - Información Secundaria y Acciones -->
                    <div class="col-md-4">
                        <!-- Order Summary -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="card-title">Order Summary</h5>
                            </div>
                            <div class="card-body">
                                <table class="table table-borderless">
                                    <tr>
                                        <th>Subtotal:</th>
                                        <td class="text-end">${{ number_format($order->subtotal, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <th>Shipping:</th>
                                        <td class="text-end">${{ number_format($order->shipping, 2) }}</td>
                                    </tr>
                                    @if ($order->discount > 0)
                                        <tr>
                                            <th>Discount:</th>
                                            <td class="text-end text-danger">-${{ number_format($order->discount, 2) }}
                                            </td>
                                        </tr>
                                    @endif
                                    @if ($order->wallet_discount > 0)
                                        <tr>
                                            <th>Wallet Credit:</th>
                                            <td class="text-end text-success">
                                                -${{ number_format($order->wallet_discount, 2) }}</td>
                                        </tr>
                                    @endif
                                    @if (($order->tax_amount ?? 0) > 0)
                                        <tr>
                                            <th>IVA ({{ $order->tax_rate ?? 21 }}%):</th>
                                            <td class="text-end text-warning">
                                                +${{ number_format($order->tax_amount, 2) }}</td>
                                        </tr>
                                    @endif
                                    <tr>
                                        <th><strong>Total:</strong></th>
                                        <td class="text-end"><strong>${{ number_format($order->total, 2) }}</strong></td>
                                    </tr>
                                </table>
                            </div>
                        </div>

                        <!-- Shipping Address -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="card-title">Shipping Address</h5>
                            </div>
                            <div class="card-body">
                                @if ($order->address)
                                    <address>
                                        <strong>{{ $order->address->first_name }}
                                            {{ $order->address->last_name }}</strong><br>
                                        {{ $order->address->address }}<br>
                                        @if ($order->address->address2)
                                            {{ $order->address->address2 }}<br>
                                        @endif
                                        {{ $order->address->city }}, {{ $order->address->state }}
                                        {{ $order->address->zip_code }}<br>
                                        {{ $order->address->country }}<br>
                                        <i class="fas fa-phone"></i> {{ $order->address->phone }}
                                    </address>
                                @else
                                    <p class="text-danger">Address not available</p>
                                @endif
                            </div>
                        </div>

                        <!-- Tracking Information (Solo para estado Shipped) -->
                        @if ($order->status === 'shipped' && ($order->tracking_number || $order->shipping_partner))
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h5 class="card-title">Tracking Information</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        @if ($order->tracking_number)
                                            <div class="col-12 mb-2">
                                                <strong>Tracking Number:</strong>
                                                <p class="text-primary mb-0">{{ $order->tracking_number }}</p>
                                            </div>
                                        @endif
                                        @if ($order->shipping_partner)
                                            <div class="col-12">
                                                <strong>Shipping Partner:</strong>
                                                <p class="mb-0">{{ $order->shipping_partner }}</p>
                                            </div>
                                        @endif
                                        @if ($order->tracking_link)
                                            <div class="col-12 mt-2">
                                                <a href="{{ $order->tracking_link }}" class="btn btn-sm btn-primary"
                                                    target="_blank" rel="noopener noreferrer">Track Package</a>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- Order Actions - VERSIÓN FUNCIONAL -->
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title">Order Actions</h5>
                            </div>
                            <div class="card-body">
                                <!-- Update Status Form -->
                                <form action="{{ route('orders.update-status', $order->id) }}" method="POST"
                                    class="mb-3" id="statusForm">
                                    @csrf
                                    @method('PUT')
                                    <div class="mb-3">
                                        <label class="form-label"><strong>Update Status *</strong></label>
                                        <select name="status" class="form-select" required id="statusSelect">
                                            <option value="">Select Status</option>
                                            <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>
                                                Pending</option>
                                            <option value="confirmed"
                                                {{ $order->status == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                            <option value="processing"
                                                {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                                            <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>
                                                Shipped</option>
                                            <option value="delivered"
                                                {{ $order->status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                                            <option value="cancelled"
                                                {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                            <option value="refunded" {{ $order->status == 'refunded' ? 'selected' : '' }}>
                                                Refunded</option>
                                        </select>
                                    </div>

                                    <!-- Campos para shipping -->
                                    <div id="shippingFields"
                                        style="display: {{ $order->status == 'shipped' ? 'block' : 'none' }};">
                                        <div class="mb-3">
                                            <label class="form-label">Tracking Number *</label>
                                            <input type="text" name="tracking_number" class="form-control"
                                                value="{{ $order->tracking_number }}"
                                                placeholder="Enter tracking number">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Shipping Partner</label>
                                            <input type="text" name="shipping_partner" class="form-control"
                                                value="{{ $order->shipping_partner }}"
                                                placeholder="e.g., FedEx, UPS, DHL">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Tracking Link (optional)</label>
                                            <input type="url" name="tracking_link" class="form-control"
                                                value="{{ $order->tracking_link }}"
                                                placeholder="https://carrier.example/track/ABC123" maxlength="1000">
                                            <small class="text-muted">Paste a full tracking URL or leave blank to
                                                auto-generate.</small>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Remarks</label>
                                        <textarea name="notes" class="form-control" rows="2" placeholder="Optional remarks">{{ old('notes') }}</textarea>
                                    </div>

                                    <button type="submit" class="btn btn-primary w-100" id="updateStatusBtn">
                                        Update Status
                                    </button>
                                </form>

                                <!-- Update Payment Status -->
                                <form action="{{ route('orders.update-payment-status', $order->id) }}" method="POST"
                                    class="mb-3" id="paymentForm">
                                    @csrf
                                    @method('PUT')
                                    <div class="mb-3">
                                        <label class="form-label"><strong>Payment Status</strong></label>
                                        <select name="payment_status" class="form-select" id="paymentSelect">
                                            <option value="pending"
                                                {{ $order->payment_status == 'pending' ? 'selected' : '' }}>Pending
                                            </option>
                                            <option value="paid"
                                                {{ $order->payment_status == 'paid' ? 'selected' : '' }}>Paid</option>
                                            <option value="failed"
                                                {{ $order->payment_status == 'failed' ? 'selected' : '' }}>Failed</option>
                                            <option value="refunded"
                                                {{ $order->payment_status == 'refunded' ? 'selected' : '' }}>Refunded
                                            </option>
                                            <option value="partially_refunded"
                                                {{ $order->payment_status == 'partially_refunded' ? 'selected' : '' }}>
                                                Partially Refunded</option>
                                        </select>
                                    </div>
                                    <button type="submit" class="btn btn-secondary w-100">
                                        Update Payment Status
                                    </button>
                                </form>

                                @if ($order->status !== 'cancelled' && $order->status !== 'refunded')
                                    <form action="{{ route('orders.cancel', $order->id) }}" method="POST"
                                        class="mb-3" id="cancelForm">
                                        @csrf
                                        <button type="submit" class="btn btn-danger w-100" id="cancelBtn">
                                            Cancel Order
                                        </button>
                                    </form>
                                @endif

                                @if ($order->status === 'cancelled' || $order->status === 'refunded')
                                    <form action="{{ route('orders.destroy', $order->id) }}" method="POST"
                                        class="mb-3" id="deleteForm">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger w-100" id="deleteBtn">
                                            Delete Order
                                        </button>
                                    </form>
                                @endif

                                <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary w-100">
                                    <i class="fas fa-arrow-left"></i> Back to Orders
                                </a>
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

    <!-- SCRIPT INLINE - GARANTIZADO QUE FUNCIONA -->
    <script>
        console.log('ORDER MANAGEMENT SCRIPT LOADED');

        // Esperar a que el DOM esté completamente cargado
        document.addEventListener('DOMContentLoaded', function() {
            console.log('DOM Content Loaded - Initializing Order Management');

            // Elementos del DOM
            const statusSelect = document.getElementById('statusSelect');
            const shippingFields = document.getElementById('shippingFields');
            const statusForm = document.getElementById('statusForm');
            const paymentForm = document.getElementById('paymentForm');
            const cancelForm = document.getElementById('cancelForm');
            const deleteForm = document.getElementById('deleteForm');

            // Función para mostrar/ocultar campos de shipping
            function toggleShippingFields() {
                if (statusSelect && shippingFields) {
                    if (statusSelect.value === 'shipped') {
                        shippingFields.style.display = 'block';
                        console.log('Showing shipping fields');
                    } else {
                        shippingFields.style.display = 'none';
                        console.log('Hiding shipping fields');
                    }
                }
            }

            // Configurar event listeners
            if (statusSelect) {
                statusSelect.addEventListener('change', toggleShippingFields);
                console.log('Status select event listener attached');

                // Estado inicial
                toggleShippingFields();
            }

            // Validación del formulario de status
            if (statusForm) {
                statusForm.addEventListener('submit', function(e) {
                    const status = statusSelect ? statusSelect.value : '';
                    const trackingInput = document.querySelector('input[name="tracking_number"]');
                    const trackingNumber = trackingInput ? trackingInput.value.trim() : '';

                    console.log('Validating status form:', {
                        status,
                        trackingNumber
                    });

                    // Validar que se seleccione un status
                    if (!status) {
                        e.preventDefault();
                        alert('❌ Please select a status.');
                        return false;
                    }

                    // Validar tracking number para shipped
                    if (status === 'shipped' && !trackingNumber) {
                        e.preventDefault();
                        alert('❌ Tracking number is required for shipped orders.');
                        if (trackingInput) trackingInput.focus();
                        return false;
                    }

                    // Confirmación
                    if (!confirm(`Are you sure you want to update order status to "${status}"?`)) {
                        e.preventDefault();
                        return false;
                    }

                    console.log('Status form validation passed');
                    return true;
                });
            }

            // Confirmación para payment status
            if (paymentForm) {
                paymentForm.addEventListener('submit', function(e) {
                    const paymentStatus = document.getElementById('paymentSelect') ? document
                        .getElementById('paymentSelect').value : '';

                    if (!confirm(`Are you sure you want to update payment status to "${paymentStatus}"?`)) {
                        e.preventDefault();
                        return false;
                    }

                    console.log('Payment form submitted:', paymentStatus);
                    return true;
                });
            }

            // Confirmación para cancelar orden
            if (cancelForm) {
                const cancelBtn = document.getElementById('cancelBtn');
                if (cancelBtn) {
                    cancelBtn.addEventListener('click', function(e) {
                        if (!confirm(
                                'Are you sure you want to cancel this order? This action cannot be undone.'
                            )) {
                            e.preventDefault();
                            return false;
                        }
                        return true;
                    });
                }
            }

            // Confirmación para eliminar orden
            if (deleteForm) {
                const deleteBtn = document.getElementById('deleteBtn');
                if (deleteBtn) {
                    deleteBtn.addEventListener('click', function(e) {
                        if (!confirm(
                                '⚠️ ARE YOU SURE?\n\nThis will permanently delete the order. This action cannot be undone!'
                            )) {
                            e.preventDefault();
                            return false;
                        }
                        return true;
                    });
                }
            }

            // Inicializar tooltips de Bootstrap si están disponibles
            if (typeof bootstrap !== 'undefined') {
                const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
                const tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
                    return new bootstrap.Tooltip(tooltipTriggerEl);
                });
                console.log('Tooltips initialized:', tooltipList.length);
            }

            console.log('Order management JavaScript initialized successfully');
        });

        // Fallback en caso de que DOMContentLoaded ya haya ocurrido
        if (document.readyState === 'loading') {
            console.log('Document still loading, waiting for DOMContentLoaded');
        } else {
            console.log('Document already ready, initializing immediately');
            // Disparar el evento manualmente si el DOM ya está listo
            document.dispatchEvent(new Event('DOMContentLoaded'));
        }
    </script>

    <!-- Estilos adicionales -->
    <style>
        .badge {
            font-size: 0.75em;
            font-weight: 500;
            padding: 0.35em 0.65em;
        }

        .table-borderless td,
        .table-borderless th {
            border: none;
            padding: 0.5rem;
        }

        .table-borderless th {
            width: 40%;
            font-weight: 500;
        }

        .avatar-sm {
            width: 24px;
            height: 24px;
            font-size: 0.75rem;
        }

        #shippingFields {
            transition: all 0.3s ease;
        }

        .btn {
            transition: all 0.2s ease;
        }

        .btn:hover {
            transform: translateY(-1px);
        }
    </style>
@endsection
