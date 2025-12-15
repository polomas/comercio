<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Order Confirmation</title>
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
            background: #007bff;
            color: white;
            padding: 20px;
            text-align: center;
        }

        .content {
            background: #f9f9f9;
            padding: 20px;
        }

        .order-details {
            background: white;
            padding: 15px;
            margin: 15px 0;
            border-radius: 5px;
        }

        .footer {
            text-align: center;
            padding: 20px;
            font-size: 12px;
            color: #666;
        }

        .status-badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 15px;
            font-weight: bold;
        }

        .status-pending {
            background: #fff3cd;
            color: #856404;
        }

        .status-confirmed {
            background: #d1ecf1;
            color: #0c5460;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>Order Confirmed!</h1>
            <p>Thank you for your purchase</p>
        </div>

        <div class="content">
            <h2>Hello, {{ $customer->name }}!</h2>
            <p>Your order has been successfully placed and is being processed.</p>

            <div class="order-details">
                <h3>Order Details</h3>
                <p><strong>Order Number:</strong> #{{ $order->order_number }}</p>
                <p><strong>Order Date:</strong> {{ $order->created_at->format('F d, Y') }}</p>
                <p><strong>Status:</strong>
                    <span class="status-badge status-{{ $order->status }}">
                        {{ ucfirst($order->status) }}
                    </span>
                </p>
                <p><strong>Total Amount:</strong> ${{ number_format($order->total, 2) }}</p>
            </div>

            <div class="order-details">
                <h3>Order Items</h3>
                <table width="100%" style="border-collapse: collapse;">
                    @foreach ($order->orderItems as $item)
                        <tr>
                            <td style="padding: 8px; border-bottom: 1px solid #ddd;">
                                <strong>{{ $item->product_name }}</strong><br>
                                Size: {{ $item->size ?: 'N/A' }} |
                                Qty: {{ $item->quantity }} |
                                ${{ number_format($item->unit_price, 2) }}
                            </td>
                            <td style="padding: 8px; border-bottom: 1px solid #ddd; text-align: right;">
                                ${{ number_format($item->total_price, 2) }}
                            </td>
                        </tr>
                    @endforeach
                </table>
            </div>

            <div class="order-details">
                <h3>Shipping Address</h3>
                @if ($order->address)
                    <p>
                        {{ $order->address->first_name }} {{ $order->address->last_name }}<br>
                        {{ $order->address->address }}<br>
                        @if ($order->address->address2)
                            {{ $order->address->address2 }}<br>
                        @endif
                        {{ $order->address->city }}, {{ $order->address->state }} {{ $order->address->zip_code }}<br>
                        {{ $order->address->country }}
                    </p>
                @endif
            </div>

            <p>You can track your order status anytime by visiting your account dashboard.</p>

            <div style="text-align: center; margin: 20px 0;">
                <a href="{{ url('/orders/' . $order->id) }}"
                    style="background: #007bff; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; display: inline-block;">
                    View Your Order
                </a>
            </div>
        </div>

        <div class="footer">
            <p>If you have any questions, please contact our support team.</p>
            <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
        </div>
    </div>
</body>

</html>
