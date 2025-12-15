<?php

namespace App\Services\Front;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductsAttribute;
use App\Models\WalletCredit;
use App\Models\WalletTransaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Mail\OrderConfirmationMail;
use App\Jobs\SendMailableJob;

class CheckoutService
{

    public function processOrder($userId, $addressId, $paymentMethod, $cart, $paypalOrderId = null)
    {
        DB::beginTransaction();

        try {
            // Calcular totales
            $subtotal = $cart['subtotal_numeric'] ?? 0;
            $discount = $cart['discount'] ?? 0;
            $walletDiscount = $cart['wallet_discount'] ?? 0;
            $shipping = $cart['shipping'] ?? 0;
            $taxRate = $cart['tax_rate'] ?? (float) config('app.iva_rate', 21.0);
            $taxAmount = $cart['tax_amount'] ?? 0;
            $total = $cart['total_numeric'] ?? 0;

            $paymentStatus = $paypalOrderId ? 'paid' : 'pending';
            $paymentIntentId = $paypalOrderId ?: null;

            // Crear la orden
            $order = Order::create([
                'user_id' => $userId,
                'address_id' => $addressId,
                'order_number' => $this->generateOrderNumber(),
                'subtotal' => $subtotal,
                'discount' => $discount,
                'wallet_discount' => $walletDiscount,
                'shipping' => $shipping,
                'tax_rate' => $taxRate,
                'tax_amount' => $taxAmount,
                'total' => $total,
                'payment_method' => $paymentMethod,
                'payment_status' => $paymentStatus,
                'status' => $paypalOrderId ? 'processing' : 'pending',
                'payment_intent_id' => $paymentIntentId,
            ]);

            // **CORRECCIÓN: Obtener todos los atributos de productos de una sola vez**
            $productAttributes = [];
            foreach ($cart['items'] as $item) {
                $productAttributes[] = [
                    'product_id' => $item['product_id'],
                    'size' => $item['size']
                ];
            }

            // Precargar todos los atributos necesarios
            $attributes = ProductsAttribute::where(function ($query) use ($productAttributes) {
                foreach ($productAttributes as $attribute) {
                    $query->orWhere(function ($q) use ($attribute) {
                        $q->where('product_id', $attribute['product_id'])
                            ->where('size', $attribute['size']);
                    });
                }
            })->get()->keyBy(function ($item) {
                return $item['product_id'] . '_' . $item['size'];
            });

            // Crear items de la orden
            foreach ($cart['items'] as $item) {
                // **CORRECCIÓN: Obtener el SKU del atributo específico por tamaño**
                $key = $item['product_id'] . '_' . $item['size'];
                $attribute = $attributes[$key] ?? null;

                $sku = $attribute ? $attribute->sku : 'N/A';

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'product_name' => $item['product_name'],
                    'sku' => $sku, // ← SKU específico por tamaño
                    'size' => $item['size'],
                    'quantity' => $item['qty'],
                    'unit_price' => $item['unit_price'],
                    'total_price' => $item['line_total'],
                ]);

                // Deduct stock from attribute
                if ($attribute) {
                    $attribute->decrement('stock', $item['qty']);
                }
            }

            // Procesar pago del wallet si se aplicó
            if ($walletDiscount > 0) {
                $this->processWalletPayment($userId, $walletDiscount, $order->id);
            }

            DB::commit();

            // Enviar email de confirmación al usuario
            try {
                SendMailableJob::dispatch($order->user->email, new OrderConfirmationMail($order));
            } catch (\Exception $e) {
                Log::error('Failed to send order confirmation email: ' . $e->getMessage());
                // No fallar la orden por error de email
            }

            // Enviar notificación al admin (opcional)
            try {
                $adminEmail = config('app.admin_email', 'admin@tuempresa.com'); // Configurar en .env
                SendMailableJob::dispatch($adminEmail, new OrderConfirmationMail($order));
            } catch (\Exception $e) {
                Log::error('Failed to send admin order notification: ' . $e->getMessage());
            }

            return [
                'status' => true,
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'message' => 'Order placed successfully'
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Order processing failed: ' . $e->getMessage());

            return [
                'status' => false,
                'message' => 'Order processing failed: ' . $e->getMessage()
            ];
        }
    }

    protected function generateOrderNumber()
    {
        return 'ORD-' . date('Ymd') . '-' . strtoupper(uniqid());
    }

    protected function processWalletPayment($userId, $amount, $orderId)
    {
        try {
            // Buscar créditos activos del usuario
            $walletCredits = WalletCredit::where('user_id', $userId)
                ->where('is_active', 1)
                ->where('amount', '>', 0)
                ->orderBy('created_at')
                ->get();

            $remainingAmount = $amount;

            foreach ($walletCredits as $credit) {
                if ($remainingAmount <= 0) break;

                $deductAmount = min($credit->amount, $remainingAmount);

                // Actualizar el crédito
                $credit->decrement('amount', $deductAmount);

                // Registrar la transacción si el modelo existe
                if (class_exists(WalletTransaction::class)) {
                    WalletTransaction::create([
                        'user_id' => $userId,
                        'order_id' => $orderId,
                        'wallet_credit_id' => $credit->id,
                        'amount' => -$deductAmount,
                        'type' => 'purchase',
                        'description' => 'Payment for order #' . $orderId,
                    ]);
                }

                $remainingAmount -= $deductAmount;
            }
        } catch (\Exception $e) {
            Log::error('Wallet payment processing failed: ' . $e->getMessage());
            throw $e;
        }
    }
}
