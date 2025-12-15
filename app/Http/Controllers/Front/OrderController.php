<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Mail\ProofUploadedMail;
use App\Jobs\SendMailableJob;
use App\Services\Front\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    protected $orderService;

    public function __construct(OrderService $orderService)
    {
        $this->orderService = $orderService;
    }

    public function index()
    {
        $user = Auth::user();
        $orders = $this->orderService->getUserOrders($user->id);

        return view('front.orders.index', compact('orders'));
    }

    public function show($orderId)
    {
        $user = Auth::user();
        $order = $this->orderService->getOrderDetails($orderId, $user->id);

        return view('front.orders.show', compact('order'));
    }

    public function cancel(Request $request, $orderId)
    {
        try {
            $user = Auth::user();
            $order = $this->orderService->cancelOrder($orderId, $user->id);

            return redirect()->back()->with('success', 'Order cancelled successfully.');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Mark an existing order as paid after receiving a PaymentIntent id from the client
     */
    public function pay(Request $request, $orderId)
    {
        $request->validate([
            'payment_intent_id' => 'nullable|string',
            'paypal_order_id' => 'nullable|string'
        ]);

        $user = Auth::user();
        $order = $this->orderService->getOrderDetails($orderId, $user->id);
        if (!$order) {
            return response()->json(['error' => 'Order not found'], 404);
        }

        $paymentIntentId = $request->input('payment_intent_id');
        $paypalOrderId = $request->input('paypal_order_id');

        try {
            if ($paymentIntentId) {
                // Stripe flow (unchanged)
                $settings = \App\Models\StripeSetting::first();
                if (!$settings || !$settings->secret_key) {
                    return response()->json(['error' => 'Stripe not configured on server'], 500);
                }

                $stripe = new \Stripe\StripeClient($settings->secret_key);
                $intent = $stripe->paymentIntents->retrieve($paymentIntentId, []);
                if (!isset($intent->status) || $intent->status !== 'succeeded') {
                    return response()->json(['error' => 'Payment not completed', 'intent_status' => $intent->status ?? null], 400);
                }

                $expectedAmount = (int) round($order->total * 100);
                $intentAmount = (int) ($intent->amount ?? 0);
                if ($intentAmount !== $expectedAmount) {
                    return response()->json(['error' => 'Payment amount mismatch', 'expected' => $expectedAmount, 'received' => $intentAmount], 400);
                }

                $order->payment_intent_id = $paymentIntentId;
                $order->payment_status = 'paid';
                $order->status = 'processing';
                $order->save();

                return response()->json(['status' => true, 'order_id' => $order->id]);
            }

            if ($paypalOrderId) {
                // PayPal flow: validate order via PayPal API
                $clientId = env('PAYPAL_CLIENT_ID');
                $secret = env('PAYPAL_SECRET');
                if (!$clientId || !$secret) {
                    return response()->json(['error' => 'PayPal not configured on server'], 500);
                }

                // Obtain token
                $mode = env('PAYPAL_MODE', 'sandbox');
                $base = $mode === 'live' ? 'https://api-m.paypal.com' : 'https://api-m.sandbox.paypal.com';
                $tokenResp = \Illuminate\Support\Facades\Http::asForm()->withBasicAuth($clientId, $secret)->post($base . '/v1/oauth2/token', ['grant_type' => 'client_credentials']);
                if (!$tokenResp->ok()) {
                    return response()->json(['error' => 'Failed to obtain PayPal token'], 500);
                }
                $token = $tokenResp->json()['access_token'] ?? null;
                if (!$token) return response()->json(['error' => 'PayPal token missing'], 500);

                // Get order details
                $orderResp = \Illuminate\Support\Facades\Http::withToken($token)->get($base . '/v2/checkout/orders/' . $paypalOrderId);
                if (!$orderResp->ok()) {
                    return response()->json(['error' => 'Failed to retrieve PayPal order'], 500);
                }
                $payJson = $orderResp->json();
                $status = $payJson['status'] ?? null;
                if ($status !== 'COMPLETED' && $status !== 'APPROVED') {
                    return response()->json(['error' => 'PayPal payment not completed', 'status' => $status], 400);
                }

                // Determine amount captured
                $captureAmount = 0;
                if (isset($payJson['purchase_units'][0]['payments']['captures'][0]['amount']['value'])) {
                    $captureAmount = (float) $payJson['purchase_units'][0]['payments']['captures'][0]['amount']['value'];
                }

                $expected = round((float) $order->total, 2);
                if (round($captureAmount, 2) !== round($expected, 2)) {
                    return response()->json(['error' => 'Payment amount mismatch', 'expected' => $expected, 'received' => $captureAmount], 400);
                }

                $order->payment_intent_id = $paypalOrderId;
                $order->payment_status = 'paid';
                $order->status = 'processing';
                $order->save();

                return response()->json(['status' => true, 'order_id' => $order->id]);
            }

            return response()->json(['error' => 'No payment identifier provided'], 400);
        } catch (\Stripe\Exception\ApiErrorException $e) {
            return response()->json(['error' => 'Stripe API error: ' . $e->getMessage()], 500);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function uploadProof(Request $request, $orderId)
    {
        $request->validate([
            'proof' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048', // 2MB max
        ]);

        try {
            $user = Auth::user();
            $order = \App\Models\Order::where('id', $orderId)->where('user_id', $user->id)->firstOrFail();

            if ($order->payment_method !== 'banktransfer') {
                return redirect()->back()->with('error', 'This feature is only for bank transfer orders.');
            }

            if ($request->hasFile('proof')) {
                $file = $request->file('proof');
                $filename = 'proof_' . $order->id . '_' . time() . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('proofs', $filename, 'public');

                $order->proof_of_payment = $path;
                $order->save();

                // Enviar notificación al admin
                try {
                    $adminEmail = config('app.admin_email', 'admin@tuempresa.com');
                    SendMailableJob::dispatch($adminEmail, new ProofUploadedMail($order));
                } catch (\Exception $e) {
                    Log::error('Failed to send proof uploaded notification: ' . $e->getMessage());
                }

                return redirect()->back()->with('success', 'Proof of payment uploaded successfully. We will review it shortly.');
            }

            return redirect()->back()->with('error', 'No file uploaded.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error uploading proof: ' . $e->getMessage());
        }
    }
}