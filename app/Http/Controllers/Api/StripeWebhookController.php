<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\StripeSetting;
use Stripe\Webhook;

class StripeWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $payload = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');

        $setting = StripeSetting::where('status', true)->first();
        $endpointSecret = $setting->webhook_secret ?? env('STRIPE_WEBHOOK_SECRET');

        try {
            if ($endpointSecret) {
                $event = Webhook::constructEvent($payload, $sigHeader, $endpointSecret);
            } else {
                // If no secret, try to decode without verification (not recommended in production)
                $event = json_decode($payload);
            }

            Log::info('Stripe webhook received', ['type' => $event->type ?? ($event['type'] ?? 'unknown')]);

            // Handle the event types you care about
            $type = $event->type ?? ($event['type'] ?? null);
            if ($type === 'payment_intent.succeeded') {
                $pi = $event->data->object ?? $event['data']['object'];
                // TODO: mark order as paid using metadata.order_id or store pi id
                Log::info('PaymentIntent succeeded', ['id' => $pi->id ?? ($pi['id'] ?? null)]);
            }

            if ($type === 'payment_intent.payment_failed') {
                $pi = $event->data->object ?? $event['data']['object'];
                Log::warning('PaymentIntent failed', ['id' => $pi->id ?? ($pi['id'] ?? null)]);
            }

            return response()->json(['received' => true]);
        } catch (\UnexpectedValueException $e) {
            Log::error('Webhook payload invalid: ' . $e->getMessage());
            return response()->json(['error' => 'Invalid payload'], 400);
        } catch (\Stripe\Exception\SignatureVerificationException $e) {
            Log::error('Webhook signature verification failed: ' . $e->getMessage());
            return response()->json(['error' => 'Invalid signature'], 400);
        } catch (\Throwable $e) {
            Log::error('Webhook handling error: ' . $e->getMessage());
            return response()->json(['error' => 'Webhook handler error'], 500);
        }
    }
}
