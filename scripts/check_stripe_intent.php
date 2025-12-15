<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$orderId = 33;
$order = \App\Models\Order::find($orderId);
if (!$order) {
    echo "Order not found: $orderId\n";
    exit(1);
}

print_r(['order_id' => $order->id, 'total' => $order->total, 'payment_intent_id' => $order->payment_intent_id]);

$s = \App\Models\StripeSetting::first();
if (!$s || !$s->secret_key) {
    echo "NO_STRIPE_SETTINGS or secret_key missing\n";
    exit(2);
}

$stripe = new \Stripe\StripeClient($s->secret_key);
try {
    $pi = $stripe->paymentIntents->retrieve($order->payment_intent_id, []);
    print_r(['pi_status' => $pi->status, 'pi_amount' => $pi->amount, 'pi_currency' => $pi->currency]);
} catch (Exception $e) {
    echo 'ERR: ' . $e->getMessage() . "\n";
    exit(3);
}

echo "Done\n";
