<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Order Status Update</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            background: #17a2b8;
            color: white;
            padding: 20px;
            text-align: center;
        }

        .content {
            background: #f9f9f9;
            padding: 20px;
        }

        .status-update {
            background: white;
            padding: 15px;
            margin: 15px 0;
            border-radius: 5px;
            text-align: center;
        }

        .status-badge {
            display: inline-block;
            padding: 10px 20px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 16px;
        }

        .status-shipped {
            background: #d4edda;
            color: #155724;
        }

        .status-delivered {
            background: #cce5ff;
            color: #004085;
        }

        .status-cancelled {
            background: #f8d7da;
            color: #721c24;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>Order Status Updated</h1>
            <p>Order #{{ $order->order_number }}</p>
        </div>

        <div class="content">
            <h2>Hello, {{ $customer->name }}!</h2>
            <p>The status of your order has been updated.</p>

            <div class="status-update">
                <p><strong>Previous Status:</strong> {{ ucfirst($previousStatus) }}</p>
                <p>⬇️</p>
                <p><strong>New Status:</strong></p>
                <span class="status-badge status-{{ $newStatus }}">
                    {{ ucfirst($newStatus) }}
                </span>

                @if ($updateNotes)
                    <div style="margin-top: 15px; padding: 10px; background: #f8f9fa; border-radius: 5px;">
                        <strong>Update Notes:</strong><br>
                        {{ $updateNotes }}
                    </div>
                @endif
            </div>

            <div style="background: white; padding: 15px; border-radius: 5px; margin: 15px 0;">
                <h3>Order Summary</h3>
                <p><strong>Order Number:</strong> #{{ $order->order_number }}</p>
                <p><strong>Order Date:</strong> {{ $order->created_at->format('F d, Y') }}</p>
                <p><strong>Total Amount:</strong> ${{ number_format($order->total, 2) }}</p>
            </div>

            @if ($newStatus === 'shipped' && $order->tracking_number)
                <div style="background: #e7f3ff; padding: 15px; border-radius: 5px; margin: 15px 0;">
                    <h3>📦 Shipping Information</h3>
                    <p><strong>Tracking Number:</strong> {{ $order->tracking_number }}</p>
                    @if ($order->shipping_partner)
                        <p><strong>Shipping Partner:</strong> {{ $order->shipping_partner }}</p>
                    @endif
                </div>
            @endif

            @if ($newStatus === 'delivered')
                <div style="background: #d4edda; padding: 15px; border-radius: 5px; margin: 15px 0;">
                    <h3>🎉 Your Order Has Been Delivered!</h3>
                    <p>We hope you love your purchase! If you have any issues, please contact our support team.</p>
                </div>
            @endif

            <div style="text-align: center; margin: 20px 0;">
                @php $trackUrl = $order->tracking_link ?? null; @endphp
                @if ($newStatus === 'shipped' && $trackUrl)
                    <a href="{{ $trackUrl }}"
                        style="background: #17a2b8; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; display: inline-block;"
                        target="_blank" rel="noopener noreferrer">Track Your Order</a>
                @else
                    <a href="{{ url('/orders/' . $order->id) }}"
                        style="background: #17a2b8; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; display: inline-block;">
                        View Order Details
                    </a>
                @endif
            </div>
        </div>

        <div class="footer">
            <p>If you have any questions about your order, please contact our support team.</p>
            <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
        </div>
    </div>
</body>

</html>
