@extends('front.layout.layout')

@section('title', 'My Orders')

@section('content')
    <div class="container py-4">
        <div class="row">
            <div class="col-12">
                <h2 class="mb-4">My Orders</h2>

                @if ($orders->count() > 0)
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Order #</th>
                                            <th>Date</th>
                                            <th>Items</th>
                                            <th>Total</th>
                                            <th>Status</th>
                                            <th>Payment</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($orders as $order)
                                            <tr>
                                                <td>{{ $order->order_number }}</td>
                                                <td>{{ $order->created_at->format('M d, Y') }}</td>
                                                <td>{{ $order->orderItems->count() }} items</td>
                                                <td>{!! formatCurrency($order->total) !!}</td>
                                                <td>
                                                    <span
                                                        style="display: inline-block; padding: 0.35em 0.65em; font-size: 0.75em; font-weight: 700; line-height: 1; text-align: center; white-space: nowrap; vertical-align: baseline; border-radius: 0.375rem; color: white; background-color: 
        @if ($order->status == 'pending') #ffc107
        @elseif($order->status == 'processing') #0dcaf0
        @elseif($order->status == 'shipped') #0d6efd
        @elseif($order->status == 'delivered') #198754
        @else #6c757d @endif;">
                                                        {{ ucfirst($order->status) }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <span
                                                        style="display: inline-block; padding: 0.35em 0.65em; font-size: 0.75em; font-weight: 700; line-height: 1; text-align: center; white-space: nowrap; vertical-align: baseline; border-radius: 0.375rem; color: white; background-color: 
        @if ($order->payment_status == 'pending') #ffc107
        @elseif($order->payment_status == 'paid') #198754
        @elseif($order->payment_status == 'failed') #dc3545
        @else #6c757d @endif;">
                                                        {{ ucfirst($order->payment_status) }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <a href="{{ route('user.orders.show', $order->id) }}"
                                                        class="btn btn-sm btn-outline-primary">
                                                        View Details
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <!-- Pagination -->
                            <div class="d-flex justify-content-center">
                                {{ $orders->links() }}
                            </div>
                        </div>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-shopping-bag fa-3x text-muted mb-3"></i>
                        <h4>No orders yet</h4>
                        <p class="text-muted">You haven't placed any orders yet.</p>
                        <a href="{{ url('/') }}" class="btn btn-primary">Start Shopping</a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <style>
        /* Estilos forzados para los badges */
        .status-badge {
            display: inline-block !important;
            padding: 0.35em 0.65em !important;
            font-size: 0.75em !important;
            font-weight: 700 !important;
            line-height: 1 !important;
            text-align: center !important;
            white-space: nowrap !important;
            vertical-align: baseline !important;
            border-radius: 0.375rem !important;
            color: white !important;
        }

        /* Colores para status */
        .status-pending {
            background-color: #ffc107 !important;
        }

        .status-processing {
            background-color: #0dcaf0 !important;
        }

        .status-shipped {
            background-color: #0d6efd !important;
        }

        .status-delivered {
            background-color: #198754 !important;
        }

        .status-cancelled {
            background-color: #dc3545 !important;
        }

        /* Colores para payment */
        .payment-pending {
            background-color: #ffc107 !important;
        }

        .payment-paid {
            background-color: #198754 !important;
        }

        .payment-failed {
            background-color: #dc3545 !important;
        }

        .payment-refunded {
            background-color: #0dcaf0 !important;
        }

        .table td {
            vertical-align: middle !important;
        }
    </style>
@endsection
