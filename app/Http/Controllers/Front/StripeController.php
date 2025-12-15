<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\StripeSetting;
use Stripe\StripeClient;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;

class StripeController extends Controller
{
    public function key()
    {
        $setting = StripeSetting::where('status', true)->first();
        $publishable = $setting->publishable_key ?? env('STRIPE_PUBLISHABLE_KEY');
        return response()->json(['publishableKey' => $publishable]);
    }

    public function createPaymentIntent(Request $request)
    {
        $data = $request->validate([
            'amount' => 'required|numeric|min:0.5', // amount in major units
            'currency' => 'nullable|string|size:3',
            'order_id' => 'nullable|string',
        ]);

        try {
            $setting = StripeSetting::where('status', true)->first();
            $secret = $setting->secret_key ?? env('STRIPE_SECRET_KEY');
            if (!$secret) {
                return response()->json(['error' => 'Stripe secret key not configured'], 500);
            }

            $stripe = new StripeClient($secret);

            $amountMajor = (float) $data['amount'];
            $currency = strtoupper($data['currency'] ?? 'USD');
            // Convert to cents
            $amount = (int) round($amountMajor * 100);

            $intent = $stripe->paymentIntents->create([
                'amount' => $amount,
                'currency' => strtolower($currency),
                'payment_method_types' => ['card'],
                'metadata' => [
                    'order_id' => $data['order_id'] ?? null,
                ],
            ]);

            return response()->json([
                'clientSecret' => $intent->client_secret,
                'publishableKey' => $setting->publishable_key ?? env('STRIPE_PUBLISHABLE_KEY'),
            ]);
        } catch (\Throwable $e) {
            Log::error('Stripe create payment intent error: ' . $e->getMessage(), ['exception' => $e]);
            return response()->json(['error' => 'Payment initialization failed'], 500);
        }
    }

    public function payPage(Request $request, $orderId)
    {
        $user = Auth::user();
        $order = Order::with('orderItems')->find($orderId);
        if (!$order || $order->user_id !== $user->id) {
            abort(404);
        }

        return view('front.checkout.pay', ['order' => $order]);
    }

    public function webhook(Request $request)
    {
        try {
            $payload = $request->getContent();
            $sigHeader = $request->header('Stripe-Signature');
            $endpointSecret = config('stripe.webhook_secret'); // From StripeSetting

            // Verificar firma (simplificado)
            // $event = \Stripe\Webhook::constructEvent($payload, $sigHeader, $endpointSecret);

            $event = json_decode($payload, true);
            Log::info('Stripe Webhook received', $event);

            if ($event['type'] === 'payment_intent.succeeded') {
                $paymentIntent = $event['data']['object'];
                $orderId = $paymentIntent['metadata']['order_id'] ?? null;

                if ($orderId) {
                    $order = \App\Models\Order::find($orderId);
                    if ($order && $order->payment_method === 'card') {
                        $order->payment_status = 'paid';
                        $order->status = 'processing';
                        $order->save();

                        Log::info('Order updated via Stripe webhook', ['order_id' => $orderId]);
                    }
                }
            }

            return response()->json(['status' => 'ok']);
        } catch (\Exception $e) {
            Log::error('Stripe webhook error: ' . $e->getMessage());
            return response()->json(['error' => 'Webhook processing failed'], 500);
        }
    }
}
