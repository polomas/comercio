<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OrderShippedMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $order;
    public $customer;
    public $trackingNumber;
    public $shippingPartner;

    public function __construct(Order $order, $trackingNumber, $shippingPartner)
    {
        $this->order = $order;
        $this->customer = $order->user;
        $this->trackingNumber = $trackingNumber;
        $this->shippingPartner = $shippingPartner;
    }

    public function build(): self
    {
        return $this->subject('Your Order Has Been Shipped! - #' . $this->order->order_number)
            ->view('emails.orders.shipped')
            ->with([
                'order' => $this->order,
                'customer' => $this->customer,
                'trackingNumber' => $this->trackingNumber,
                'shippingPartner' => $this->shippingPartner,
            ]);
    }
}
