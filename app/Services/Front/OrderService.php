<?php

namespace App\Services\Front;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Address;
use App\Models\WalletCredit;
use App\Models\WalletTransaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderService
{
    public function createOrder($data)
    {
        return DB::transaction(function () use ($data) {
            // Generar número de orden único
            $orderNumber = 'ORD-' . strtoupper(Str::random(8)) . '-' . time();

            // Calcular totales
            $subtotal = $data['subtotal'];
            $shipping = $data['shipping'] ?? 0;
            $discount = $data['discount'] ?? 0;
            $walletDiscount = $data['wallet_discount'] ?? 0;

            $total = $subtotal + $shipping - $discount - $walletDiscount;

            // Crear la orden
            $order = Order::create([
                'user_id' => $data['user_id'],
                'address_id' => $data['address_id'],
                'order_number' => $orderNumber,
                'subtotal' => $subtotal,
                'shipping' => $shipping,
                'discount' => $discount,
                'wallet_discount' => $walletDiscount,
                'total' => $total,
                'payment_method' => $data['payment_method'],
                'payment_status' => 'pending',
                'status' => 'pending',
                'notes' => $data['notes'] ?? null,
            ]);

            // Crear items de la orden
            foreach ($data['items'] as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'product_name' => $item['product_name'],
                    'size' => $item['size'] ?? null,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'total_price' => $item['quantity'] * $item['unit_price'],
                ]);
            }

            // Procesar descuento de wallet si aplica
            if ($walletDiscount > 0) {
                $this->processWalletDiscount($order, $walletDiscount);
            }

            return $order;
        });
    }

    private function processWalletDiscount(Order $order, $amount)
    {
        // Obtener créditos disponibles ordenados por expiración
        $availableCredits = WalletCredit::where('user_id', $order->user_id)
            ->where('is_active', true)
            ->where(function ($query) {
                $query->where('expire_at', '>', now())
                    ->orWhereNull('expire_at');
            })
            ->orderBy('expire_at', 'asc')
            ->get();

        $remainingAmount = $amount;

        foreach ($availableCredits as $credit) {
            if ($remainingAmount <= 0) break;

            $usedAmount = min($credit->amount, $remainingAmount);

            // Crear transacción de wallet
            WalletTransaction::create([
                'user_id' => $order->user_id,
                'order_id' => $order->id,
                'wallet_credit_id' => $credit->id,
                'amount' => -$usedAmount, // Negativo porque es un gasto
                'type' => 'purchase',
                'description' => 'Order payment - Order #' . $order->order_number,
                'status' => 'completed',
            ]);

            // Actualizar el crédito
            $credit->decrement('amount', $usedAmount);

            // Si el crédito se agotó, marcarlo como inactivo
            if ($credit->amount <= 0) {
                $credit->update(['is_active' => false]);
            }

            $remainingAmount -= $usedAmount;
        }
    }

    public function updateOrderStatus($orderId, $status)
    {
        $order = Order::findOrFail($orderId);
        $order->update(['status' => $status]);

        return $order;
    }

    public function updatePaymentStatus($orderId, $status)
    {
        $order = Order::findOrFail($orderId);
        $order->update(['payment_status' => $status]);

        return $order;
    }

    public function getUserOrders($userId)
    {
        return Order::with(['address', 'orderItems'])
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->paginate(10);
    }

    public function getOrderDetails($orderId, $userId = null)
    {
        $query = Order::with(['address', 'orderItems.product']);

        if ($userId) {
            $query->where('user_id', $userId);
        }

        return $query->findOrFail($orderId);
    }

    public function cancelOrder($orderId, $userId)
    {
        return DB::transaction(function () use ($orderId, $userId) {
            $order = Order::where('user_id', $userId)->findOrFail($orderId);

            // Solo se puede cancelar órdenes pendientes
            if ($order->status !== 'pending') {
                throw new \Exception('Only pending orders can be cancelled.');
            }

            // Reembolsar créditos de wallet si se usaron
            if ($order->wallet_discount > 0) {
                $this->refundWalletCredits($order);
            }

            $order->update(['status' => 'cancelled']);

            return $order;
        });
    }

    private function refundWalletCredits(Order $order)
    {
        // Obtener transacciones de wallet relacionadas con esta orden
        $transactions = WalletTransaction::where('order_id', $order->id)
            ->where('type', 'purchase')
            ->get();

        foreach ($transactions as $transaction) {
            if ($transaction->wallet_credit_id) {
                // Reactivar y reembolsar el crédito
                $credit = WalletCredit::find($transaction->wallet_credit_id);
                if ($credit) {
                    $credit->increment('amount', abs($transaction->amount));
                    $credit->update(['is_active' => true]);
                }
            }

            // Crear transacción de reembolso
            WalletTransaction::create([
                'user_id' => $order->user_id,
                'order_id' => $order->id,
                'wallet_credit_id' => $transaction->wallet_credit_id,
                'amount' => abs($transaction->amount),
                'type' => 'refund',
                'description' => 'Order cancellation refund - Order #' . $order->order_number,
                'status' => 'completed',
            ]);
        }
    }
}
