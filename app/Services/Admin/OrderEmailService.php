<?php

namespace App\Services\Admin;

use App\Mail\OrderConfirmationMail;
use App\Mail\OrderStatusUpdateMail;
use App\Mail\OrderShippedMail;
use App\Models\Order;
use App\Jobs\SendMailableJob;
use App\Mail\OrderInvoiceMail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class OrderEmailService
{
    /**
     * Send order confirmation email
     */
    public function sendOrderConfirmation(Order $order)
    {
        try {
            if (!$order->user || !$order->user->email) {
                Log::warning('Cannot send order confirmation: Missing customer email', [
                    'order_id' => $order->id,
                    'order_number' => $order->order_number
                ]);
                return false;
            }

            SendMailableJob::dispatch(new OrderConfirmationMail($order), $order->user->email);

            Log::info('Order confirmation email sent', [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'customer_email' => $order->user->email
            ]);

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to send order confirmation email', [
                'order_id' => $order->id,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * Send order status update email
     */
    public function sendStatusUpdate(Order $order, $previousStatus, $newStatus, $notes = null)
    {
        try {
            if (!$order->user || !$order->user->email) {
                Log::warning('Cannot send status update: Missing customer email', [
                    'order_id' => $order->id,
                    'order_number' => $order->order_number
                ]);
                return false;
            }

            // Don't send email if status didn't actually change
            if ($previousStatus === $newStatus) {
                return true;
            }

            SendMailableJob::dispatch(new OrderStatusUpdateMail($order, $previousStatus, $newStatus, $notes), $order->user->email);

            Log::info('Order status update email sent', [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'previous_status' => $previousStatus,
                'new_status' => $newStatus,
                'customer_email' => $order->user->email
            ]);

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to send status update email', [
                'order_id' => $order->id,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * Send order shipped email with tracking info
     */
    public function sendShippedNotification(Order $order, $trackingNumber, $shippingPartner)
    {
        try {
            if (!$order->user || !$order->user->email) {
                Log::warning('Cannot send shipped notification: Missing customer email', [
                    'order_id' => $order->id,
                    'order_number' => $order->order_number
                ]);
                return false;
            }

            SendMailableJob::dispatch(new OrderShippedMail($order, $trackingNumber, $shippingPartner), $order->user->email);

            Log::info('Order shipped notification sent', [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'tracking_number' => $trackingNumber,
                'shipping_partner' => $shippingPartner,
                'customer_email' => $order->user->email
            ]);

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to send shipped notification email', [
                'order_id' => $order->id,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * Send appropriate emails based on status change
     */
    public function handleStatusChange(Order $order, $previousStatus, $newStatus, $notes = null)
    {
        // Always send status update email
        $this->sendStatusUpdate($order, $previousStatus, $newStatus, $notes);

        // Special handling for specific statuses
        switch ($newStatus) {
            case 'shipped':
                if ($order->tracking_number && $order->shipping_partner) {
                    $this->sendShippedNotification(
                        $order,
                        $order->tracking_number,
                        $order->shipping_partner
                    );
                }
                break;

            case 'delivered':
                // You could send a delivery confirmation email here
                Log::info('Order delivered', [
                    'order_id' => $order->id,
                    'order_number' => $order->order_number
                ]);
                break;

            case 'cancelled':
                // You could send a cancellation email with reasons
                Log::info('Order cancelled', [
                    'order_id' => $order->id,
                    'order_number' => $order->order_number
                ]);
                break;
        }
    }
    /**
     * Send invoice email with PDF attachment
     */
    public function sendInvoiceEmail(Order $order, $pdf)
    {
        try {
            if (!$order->user || !$order->user->email) {
                Log::warning('Cannot send invoice: Missing customer email', [
                    'order_id' => $order->id,
                    'order_number' => $order->order_number
                ]);
                return false;
            }

            Mail::to($order->user->email)
                ->send(new OrderInvoiceMail($order, $pdf));

            Log::info('Invoice email sent', [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'customer_email' => $order->user->email
            ]);

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to send invoice email', [
                'order_id' => $order->id,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }
}
