<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Your Order Has Shipped!</title>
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
            background: #28a745;
            color: white;
            padding: 20px;
            text-align: center;
        }

        .content {
            background: #f9f9f9;
            padding: 20px;
        }

        .tracking-info {
            background: white;
            padding: 20px;
            margin: 15px 0;
            border-radius: 5px;
            text-align: center;
        }

        .tracking-number {
            font-size: 24px;
            font-weight: bold;
            color: #28a745;
            margin: 10px 0;
        }

        .footer {
            text-align: center;
            padding: 20px;
            font-size: 12px;
            color: #666;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>🚚 Your Order is on the Way!</h1>
            <p>Order #{{ $order->order_number }} has been shipped</p>
        </div>

        <div class="content">
            <h2>Great news, {{ $customer->name }}!</h2>
            <p>Your order has been shipped and is on its way to you.</p>

            <div class="tracking-info">
                <h3>Tracking Information</h3>
                <div class="tracking-number">{{ $trackingNumber }}</div>
                <p><strong>Shipping Partner:</strong> {{ $shippingPartner }}</p>
                <p><strong>Estimated Delivery:</strong> 3-5 business days</p>

                <div style="margin: 20px 0;">
                    @php
                        $trackUrl = tracking_url($shippingPartner ?? $order->shipping_partner ?? null, $trackingNumber ?? $order->tracking_number ?? null);
                    @endphp
                    @if ($trackUrl)
                        <a href="{{ $trackUrl }}"
                            style="background: #28a745; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; display: inline-block;"
                            target="_blank" rel="noopener noreferrer">Track Package</a>
                    @else
                        <span style="background: #6c757d; color: white; padding: 12px 24px; border-radius: 5px; display: inline-block;">Track Package</span>
                    @endif
                </div>
            </div>

            <div style="background: white; padding: 15px; border-radius: 5px; margin: 15px 0;">
                <h3>Order Summary</h3>
                <p><strong>Order Number:</strong> #{{ $order->order_number }}</p>
                <p><strong>Items:</strong> {{ $order->orderItems->count() }} item(s)</p>
                <p><strong>Shipping Address:</strong></p>
                @if ($order->address)
                    <p>
                        {{ $order->address->first_name }} {{ $order->address->last_name }}<br>
                        {{ $order->address->address }}<br>
                        {{ $order->address->city }}, {{ $order->address->state }} {{ $order->address->zip_code }}
                    </p>
                @endif
            </div>

            <div style="background: #e7f3ff; padding: 15px; border-radius: 5px; margin: 15px 0;">
                <h3>What's Next?</h3>
                <p>• Use the tracking number above to monitor your package</p>
                <p>• Someone should be available to receive the delivery</p>
                <p>• Contact the shipping carrier with any delivery questions</p>
            </div>
        </div>

        <div class="footer">
            <p>Need help? Contact our support team for assistance.</p>
            <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
        </div>
    </div>
</body>

</html>
