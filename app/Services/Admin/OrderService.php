<?php

namespace App\Services\Admin;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderLog;
use App\Models\WalletTransaction;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class OrderService
{
    // En App\Services\Admin\OrderService
    public function getAllOrders($status = null, $search = null)
    {
        $query = Order::with(['user', 'address', 'orderItems.product'])
            ->orderBy('created_at', 'desc');

        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        return $query->paginate(15);
    }

    // En App\Services\Admin\OrderService
    public function getOrderWithDetails($orderId)
    {
        return Order::with([
            'user',
            'address',
            'orderItems.product.images' // Esto ahora funcionará
        ])->findOrFail($orderId);
    }

    // En App\Services\Admin\OrderService
    public function updateOrderStatus($orderId, $status, $trackingData = null, $adminId = null)
    {
        return DB::transaction(function () use ($orderId, $status, $trackingData, $adminId) {
            $order = Order::findOrFail($orderId);

            $previousStatus = $order->status;

            // Actualizar orden
            $updateData = ['status' => $status];

            // Solo agregar tracking si el estado es "shipped"
            if ($status === 'shipped' && $trackingData) {
                $updateData['tracking_number'] = $trackingData['tracking_number'];
                $updateData['shipping_partner'] = $trackingData['shipping_partner'];
            }

            $order->update($updateData);

            // Preparar datos para el log
            $logData = [
                'order_id' => $order->id,
                'admin_id' => $adminId ?? auth('admin')->id(),
                'previous_status' => $previousStatus,
                'new_status' => $status,
                'notes' => $trackingData['notes'] ?? null,
            ];

            // Agregar información de tracking si está disponible y el estado es shipped
            if ($status === 'shipped' && $trackingData) {
                $logData['tracking_number'] = $trackingData['tracking_number'];
                $logData['shipping_partner'] = $trackingData['shipping_partner'];
            }

            // Crear el registro en order_logs
            OrderLog::create($logData);

            // Reembolsar créditos si se cancela
            if ($status === 'cancelled' && $previousStatus !== 'cancelled' && $order->wallet_discount > 0) {
                $this->refundWalletCredits($order);
            }

            return $order;
        });
    }

    public function updatePaymentStatus($orderId, $paymentStatus)
    {
        $order = Order::findOrFail($orderId);
        $order->update(['payment_status' => $paymentStatus]);

        return $order;
    }

    public function cancelOrder($orderId)
    {
        return DB::transaction(function () use ($orderId) {
            $order = Order::findOrFail($orderId);

            // Reembolsar créditos de wallet si se usaron
            if ($order->wallet_discount > 0) {
                $this->refundWalletCredits($order);
            }

            $order->update([
                'status' => 'cancelled',
                'payment_status' => $order->payment_status === 'paid' ? 'refunded' : 'failed'
            ]);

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
                $credit = \App\Models\WalletCredit::find($transaction->wallet_credit_id);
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
                'description' => 'Order cancellation refund (Admin) - Order #' . $order->order_number,
                'status' => 'completed',
            ]);
        }
    }

    public function deleteOrder($orderId)
    {
        return DB::transaction(function () use ($orderId) {
            $order = Order::findOrFail($orderId);

            // Solo permitir eliminar órdenes canceladas o con más de 30 días
            if (
                !in_array($order->status, ['cancelled', 'refunded']) &&
                $order->created_at->gt(now()->subDays(30))
            ) {
                throw new \Exception('Only cancelled/refunded orders or orders older than 30 days can be deleted.');
            }

            // Eliminar items de la orden
            $order->orderItems()->delete();

            // Eliminar transacciones de wallet relacionadas
            WalletTransaction::where('order_id', $order->id)->delete();

            // Eliminar la orden
            $order->delete();

            return true;
        });
    }

    public function getOrderStatistics($period = 'month')
    {
        $startDate = match ($period) {
            'week' => now()->subWeek(),
            'month' => now()->subMonth(),
            'year' => now()->subYear(),
            'all' => null,
            default => now()->subMonth(),
        };

        $query = Order::query();
        if ($startDate) {
            $query->where('created_at', '>=', $startDate);
        }

        $totalOrders = $query->count();
        $totalRevenue = $query->where('payment_status', 'paid')->sum('total');

        // Reset query for status counts
        $statusQuery = Order::query();
        if ($startDate) {
            $statusQuery->where('created_at', '>=', $startDate);
        }

        return [
            'total_orders' => $totalOrders,
            'total_revenue' => $totalRevenue,
            'pending_orders' => (clone $statusQuery)->where('status', 'pending')->count(),
            'processing_orders' => (clone $statusQuery)->where('status', 'processing')->count(),
            'shipped_orders' => (clone $statusQuery)->where('status', 'shipped')->count(),
            'completed_orders' => (clone $statusQuery)->where('status', 'delivered')->count(),
            'cancelled_orders' => (clone $statusQuery)->where('status', 'cancelled')->count(),
            'average_order_value' => $totalOrders > 0 ? $totalRevenue / $totalOrders : 0,
        ];
    }

    public function getRecentOrders($limit = 5)
    {
        return Order::with(['user'])
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    public function getOrdersByStatus($status)
    {
        return Order::with(['user', 'address'])
            ->where('status', $status)
            ->orderBy('created_at', 'desc')
            ->paginate(15);
    }
}
