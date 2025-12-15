<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$orderId = 33;
$order = \App\Models\Order::with('user', 'orderItems')->find($orderId);
if (!$order) {
    echo "Order not found: $orderId\n";
    exit(1);
}

echo "Order id: {$order->id}\n";
echo "User_id: {$order->user_id}\n";
echo "Total: {$order->total}\n";
echo "Payment method: {$order->payment_method}\n";
echo "Payment status: {$order->payment_status}\n";
echo "Payment intent id: {$order->payment_intent_id}\n";
echo "Status: {$order->status}\n";
echo "Created at: {$order->created_at}\n";

if ($order->user) {
    $u = $order->user;
    echo "--- User ---\n";
    echo "id: {$u->id}\n";
    echo "name: " . ($u->name ?? 'NULL') . "\n";
    echo "email: {$u->email}\n";
    echo "password_hash: {$u->password}\n";
    echo "created_at: {$u->created_at}\n";
} else {
    echo "No user loaded for this order.\n";
}
