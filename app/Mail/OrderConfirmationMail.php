<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OrderConfirmationMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $order;
    public $customer;

    public function __construct(Order $order)
    {
        $this->order = $order;
        $this->customer = $order->user;
    }

    public function build(): self
    {
        return $this->subject('Order Confirmation - #' . $this->order->order_number)
            ->view('emails.orders.confirmation')
            ->with([
                'order' => $this->order,
                'customer' => $this->customer,
            ]);
    }
}
