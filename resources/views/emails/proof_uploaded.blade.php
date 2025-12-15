<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Proof of Payment Uploaded</title>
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
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h2>Proof of Payment Uploaded</h2>
        </div>

        <div class="content">
            <p>Dear Admin,</p>
            <p>A customer has uploaded proof of payment for their order.</p>

            <div class="order-details">
                <h4>Order Details:</h4>
                <p><strong>Order Number:</strong> {{ $order->order_number }}</p>
                <p><strong>Customer:</strong> {{ $order->user->name }} ({{ $order->user->email }})</p>
                <p><strong>Total Amount:</strong> {!! formatCurrency($order->total) !!}</p>
                <p><strong>Payment Method:</strong> {{ ucfirst($order->payment_method) }}</p>
                <p><strong>Proof File:</strong> <a href="{{ asset('storage/' . $order->proof_of_payment) }}" target="_blank">View Proof</a></p>
            </div>

            <p>Please review the proof and update the order status accordingly.</p>
            <p>You can manage this order in the <a href="{{ url('/admin/orders/' . $order->id) }}">admin panel</a>.</p>
        </div>

        <div class="footer">
            <p>This is an automated message. Please do not reply.</p>
        </div>
    </div>
</body>

</html>