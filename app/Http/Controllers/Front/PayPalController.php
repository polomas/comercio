<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;

class PayPalController extends Controller
{
    protected function getBaseUrl()
    {
        $mode = env('PAYPAL_MODE', 'sandbox');
        return $mode === 'live' ? 'https://api-m.paypal.com' : 'https://api-m.sandbox.paypal.com';
    }

    protected function getAccessToken()
    {
        $clientId = env('PAYPAL_CLIENT_ID');
        $secret = env('PAYPAL_SECRET');
        if (!$clientId || !$secret) {
            throw new \Exception('PayPal credentials not configured');
        }

        $tokenUrl = $this->getBaseUrl() . '/v1/oauth2/token';

        $resp = Http::asForm()->withBasicAuth($clientId, $secret)->post($tokenUrl, [
            'grant_type' => 'client_credentials'
        ]);

        if (!$resp->ok()) {
            Log::error('PayPal token error', ['resp' => $resp->body()]);
            throw new \Exception('Failed to obtain PayPal access token');
        }

        $json = $resp->json();
        return $json['access_token'] ?? null;
    }

    public function config()
    {
        return response()->json([
            'clientId' => env('PAYPAL_CLIENT_ID'),
            'mode' => env('PAYPAL_MODE', 'sandbox'),
            'currency' => strtoupper(config('app.currency') ?? 'USD')
        ]);
    }

    /**
     * Create a PayPal order server-side and return the PayPal order id
     */
    public function create(Request $request)
    {
        $data = $request->validate([
            'amount' => 'required|numeric|min:0.5',
            'currency' => 'nullable|string|size:3',
            'order_id' => 'nullable|integer'
        ]);

        Log::info('PayPal create called', $data);

        try {
            $accessToken = $this->getAccessToken();
            Log::info('PayPal token obtained');
            $url = $this->getBaseUrl() . '/v2/checkout/orders';

            $currency = strtoupper($data['currency'] ?? config('app.currency') ?? 'USD');
            $amount = number_format((float) $data['amount'], 2, '.', '');

            $body = [
                'intent' => 'CAPTURE',
                'purchase_units' => [[
                    'reference_id' => $data['order_id'] ?? null,
                    'amount' => [
                        'currency_code' => $currency,
                        'value' => $amount
                    ]
                ]]
            ];

            $resp = Http::withToken($accessToken)->post($url, $body);
            Log::info('PayPal order created', ['status' => $resp->status(), 'body' => $resp->body()]);

            if ($resp->status() !== 201) {
                Log::error('PayPal create order failed', ['status' => $resp->status(), 'resp' => $resp->body()]);
                return response()->json(['error' => 'Failed to create PayPal order'], 500);
            }

            $json = $resp->json();
            Log::info('PayPal order ok', ['id' => $json['id'] ?? null]);

            return response()->json(['id' => $json['id'] ?? null, 'links' => $json['links'] ?? []]);
        } catch (\Exception $e) {
            Log::error('PayPal create exception: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Capture a PayPal order and optionally mark a local order as paid
     */
    public function capture(Request $request)
    {
        $data = $request->validate([
            'paypal_order_id' => 'required|string',
            'order_id' => 'nullable|integer'
        ]);

        try {
            $accessToken = $this->getAccessToken();
            $url = $this->getBaseUrl() . '/v2/checkout/orders/' . $data['paypal_order_id'] . '/capture';

            $resp = Http::withToken($accessToken)->post($url);
            if (!$resp->ok()) {
                Log::error('PayPal capture failed', ['resp' => $resp->body()]);
                return response()->json(['error' => 'Failed to capture PayPal order'], 500);
            }

            $json = $resp->json();

            // If a local order id was provided, validate amounts and mark paid
            if (!empty($data['order_id'])) {
                $localOrder = Order::find($data['order_id']);
                if (!$localOrder) {
                    return response()->json(['error' => 'Local order not found'], 404);
                }

                // Determine captured amount from PayPal response
                $captureAmount = 0;
                if (isset($json['purchase_units'][0]['payments']['captures'][0]['amount']['value'])) {
                    $captureAmount = (float) $json['purchase_units'][0]['payments']['captures'][0]['amount']['value'];
                }

                $expected = round((float) $localOrder->total, 2);
                if (round($captureAmount, 2) !== round($expected, 2)) {
                    return response()->json(['error' => 'Payment amount mismatch', 'expected' => $expected, 'received' => $captureAmount], 400);
                }

                $localOrder->payment_intent_id = $data['paypal_order_id'];
                $localOrder->payment_status = 'paid';
                $localOrder->status = 'processing';
                $localOrder->save();

                return response()->json(['status' => true, 'order_id' => $localOrder->id]);
            }

            return response()->json(['status' => true, 'details' => $json]);
        } catch (\Exception $e) {
            Log::error('PayPal capture exception: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function webhook(Request $request)
    {
        try {
            $payload = $request->all();
            Log::info('PayPal Webhook received', $payload);

            // Verificar el evento (simplificado, en producción verificar firma)
            if (isset($payload['event_type']) && $payload['event_type'] === 'PAYMENT.CAPTURE.COMPLETED') {
                $resource = $payload['resource'] ?? [];
                $orderId = $resource['supplementary_data']['related_ids']['order_id'] ?? null;

                if ($orderId) {
                    $order = \App\Models\Order::find($orderId);
                    if ($order && $order->payment_method === 'paypal') {
                        $order->payment_status = 'paid';
                        $order->status = 'processing';
                        $order->save();

                        Log::info('Order updated via PayPal webhook', ['order_id' => $orderId]);
                    }
                }
            }

            return response()->json(['status' => 'ok']);
        } catch (\Exception $e) {
            Log::error('PayPal webhook error: ' . $e->getMessage());
            return response()->json(['error' => 'Webhook processing failed'], 500);
        }
    }
}
