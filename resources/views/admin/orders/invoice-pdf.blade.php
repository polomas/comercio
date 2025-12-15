<!DOCTYPE html>
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Invoice #{{ $invoice_number }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', 'Helvetica', Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
            margin: 0;
            padding: 20px;
        }

        .barcode-container {
            border: 1px solid #ddd;
            padding: 10px;
            display: inline-block;
            background: white;
            border-radius: 5px;
        }

        .barcode-number {
            font-family: 'Courier New', monospace;
            letter-spacing: 2px;
            font-size: 12px;
            text-align: center;
            margin-top: 5px;
        }

        .invoice-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
        }

        .header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #e74c3c;
        }

        .company-info h1 {
            color: #e74c3c;
            margin: 0;
            font-size: 24px;
        }

        .invoice-info {
            text-align: right;
        }

        .invoice-info h2 {
            color: #2c3e50;
            margin: 0 0 10px 0;
            font-size: 20px;
        }

        .status-section {
            background: #f8f9fa;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
            border-left: 4px solid #007bff;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 4px;
            font-weight: bold;
            font-size: 11px;
            margin: 2px;
        }

        .status-pending {
            background: #fff3cd;
            color: #856404;
        }

        .status-confirmed {
            background: #d1ecf1;
            color: #0c5460;
        }

        .status-processing {
            background: #cce7ff;
            color: #004085;
        }

        .status-shipped {
            background: #e2e3e5;
            color: #383d41;
        }

        .status-delivered {
            background: #d4edda;
            color: #155724;
        }

        .status-cancelled {
            background: #f8d7da;
            color: #721c24;
        }

        .status-refunded {
            background: #343a40;
            color: white;
        }

        .payment-paid {
            background: #d4edda;
            color: #155724;
        }

        .payment-pending {
            background: #fff3cd;
            color: #856404;
        }

        .payment-failed {
            background: #f8d7da;
            color: #721c24;
        }

        .payment-refunded {
            background: #343a40;
            color: white;
        }

        .billing-section {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
        }

        .bill-to,
        .ship-to {
            flex: 1;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 5px;
            margin: 0 10px;
        }

        .bill-to h3,
        .ship-to h3 {
            margin: 0 0 10px 0;
            font-size: 14px;
            color: #2c3e50;
            border-bottom: 1px solid #ddd;
            padding-bottom: 5px;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }

        .items-table th {
            background: #34495e;
            color: white;
            padding: 12px 8px;
            text-align: left;
            font-weight: bold;
            border: 1px solid #2c3e50;
        }

        .items-table td {
            padding: 10px 8px;
            border: 1px solid #ddd;
        }

        .items-table tr:nth-child(even) {
            background: #f8f9fa;
        }

        .totals {
            width: 300px;
            margin-left: auto;
            border-collapse: collapse;
        }

        .totals td {
            padding: 8px 12px;
            border: 1px solid #ddd;
        }

        .totals tr:last-child td {
            font-weight: bold;
            font-size: 14px;
            background: #ecf0f1;
            border-bottom: 2px solid #bdc3c7;
        }

        .footer {
            margin-top: 50px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            text-align: center;
            color: #7f8c8d;
            font-size: 11px;
        }

        .text-end {
            text-align: right;
        }

        .text-start {
            text-align: left;
        }

        .text-danger {
            color: #e74c3c;
        }

        .text-success {
            color: #27ae60;
        }

        .mb-1 {
            margin-bottom: 0.5rem;
        }

        .mb-2 {
            margin-bottom: 1rem;
        }

        .mb-3 {
            margin-bottom: 1.5rem;
        }

        .mb-4 {
            margin-bottom: 2rem;
        }

        .mt-4 {
            margin-top: 2rem;
        }

        .mt-5 {
            margin-top: 3rem;
        }
    </style>
</head>

<body>
    <div class="invoice-container">
        <!-- Header -->
        <div class="header">
            <div class="company-info">
                <h1 style="color: #e74c3c; margin: 0; font-size: 24px;">{{ $company['name'] }}</h1>
                <p>{{ $company['address'] }}</p>
                <p>Phone: {{ $company['phone'] }}</p>
                <p>Email: {{ $company['email'] }}</p>
                @if (isset($company['tax_id']))
                    <p>Tax ID: {{ $company['tax_id'] }}</p>
                @endif
            </div>
            <div class="invoice-info" style="text-align: right;">
                <h2 style="color: #2c3e50; margin: 0 0 10px 0; font-size: 20px;">INVOICE</h2>
                <p><strong>Invoice #:</strong> {{ $invoice_number }}</p>
                <p><strong>Date:</strong> {{ $invoice_date }}</p>
                <p><strong>Due Date:</strong> {{ $due_date ?? 'Upon receipt' }}</p>
                <p><strong>Order #:</strong> {{ $order->order_number }}</p>

                <!-- Código de Barras para PDF - MEJORADO -->
                @if (isset($barcode))
                    <div
                        style="margin-top: 15px; text-align: center; border: 1px solid #ddd; padding: 8px; display: inline-block; background: white;">
                        <img src="data:image/png;base64,{{ $barcode }}" alt="Código de Barras"
                            style="height: 50px; width: auto; display: block;">
                        <div
                            style="font-size: 9px; margin-top: 3px; font-family: 'Courier New', monospace; font-weight: bold;">
                            {{ $invoice_number }}
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Order Status Information -->
        <div class="status-section">
            <table width="100%">
                <tr>
                    <td width="25%">
                        <strong>Order Status:</strong><br>
                        <span class="status-badge status-{{ $order->status }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </td>
                    <td width="25%">
                        <strong>Payment Status:</strong><br>
                        <span class="status-badge payment-{{ $order->payment_status }}">
                            {{ ucfirst($order->payment_status) }}
                        </span>
                    </td>
                    <td width="25%">
                        <strong>Payment Method:</strong><br>
                        {{ ucfirst($order->payment_method) }}
                    </td>
                    <td width="25%">
                        <strong>Order Date:</strong><br>
                        {{ $order->created_at->format('M d, Y') }}
                    </td>
                </tr>
            </table>
        </div>

        <!-- Billing & Shipping Information -->
        <div class="billing-section">
            <div class="bill-to">
                <h3>Bill To</h3>
                @if ($order->user)
                    <p><strong>{{ $order->user->name }}</strong></p>
                    <p>{{ $order->user->email }}</p>
                @else
                    <p class="text-muted">Customer information not available</p>
                @endif
            </div>
            <div class="ship-to">
                <h3>Ship To</h3>
                @if ($order->address)
                    <p><strong>{{ $order->address->first_name }} {{ $order->address->last_name }}</strong></p>
                    <p>{{ $order->address->address }}</p>
                    @if ($order->address->address2)
                        <p>{{ $order->address->address2 }}</p>
                    @endif
                    <p>{{ $order->address->city }}, {{ $order->address->state }} {{ $order->address->zip_code }}</p>
                    <p>{{ $order->address->country }}</p>
                    <p>Phone: {{ $order->address->phone }}</p>
                @else
                    <p class="text-muted">Shipping address not available</p>
                @endif
            </div>
        </div>

        <!-- Order Items -->
        <table class="items-table">
            <thead>
                <tr>
                    <th width="5%">#</th>
                    <th width="45%">Product Description</th>
                    <th width="10%">Size</th>
                    <th width="10%">Price</th>
                    <th width="10%">Qty</th>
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
                                <br><small>SKU: {{ $item->sku }}</small>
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

        <!-- Totals -->
        <table class="totals">
            <tr>
                <td class="text-start">Subtotal:</td>
                <td class="text-end">${{ number_format($order->subtotal, 2) }}</td>
            </tr>
            <tr>
                <td class="text-start">Shipping:</td>
                <td class="text-end">${{ number_format($order->shipping, 2) }}</td>
            </tr>
            @if ($order->discount > 0)
                <tr>
                    <td class="text-start">Discount:</td>
                    <td class="text-end text-danger">-${{ number_format($order->discount, 2) }}</td>
                </tr>
            @endif
            @if ($order->tax > 0)
                <tr>
                    <td class="text-start">Tax:</td>
                    <td class="text-end">${{ number_format($order->tax, 2) }}</td>
                </tr>
            @endif
            @if ($order->wallet_discount > 0)
                <tr>
                    <td class="text-start">Wallet Credit:</td>
                    <td class="text-end text-success">-${{ number_format($order->wallet_discount, 2) }}</td>
                </tr>
            @endif
            @if (($order->tax_amount ?? 0) > 0)
                <tr>
                    <td class="text-start">IVA ({{ $order->tax_rate ?? 21 }}%):</td>
                    <td class="text-end">+${{ number_format($order->tax_amount, 2) }}</td>
                </tr>
            @endif
            <tr>
                <td class="text-start"><strong>Grand Total:</strong></td>
                <td class="text-end"><strong>${{ number_format($order->total, 2) }}</strong></td>
            </tr>
        </table>

        <!-- Notes -->
        @if ($order->notes)
            <div class="mt-4">
                <h4>Order Notes:</h4>
                <p>{{ $order->notes }}</p>
            </div>
        @endif

        <!-- Footer -->
        <div class="footer">
            <p>Thank you for your business!</p>
            <p>If you have any questions about this invoice, please contact {{ $company['email'] }}</p>
            <p>{{ $company['name'] }} | {{ $company['website'] ?? config('app.url') }}</p>
            <p>Invoice generated on: {{ now()->format('F d, Y \a\t h:i A') }}</p>
        </div>
    </div>
</body>

</html>
