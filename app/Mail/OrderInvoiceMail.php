<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OrderInvoiceMail extends Mailable
{
    use Queueable, SerializesModels;

    public $order;
    public $customer;
    public $pdf;

    public function __construct(Order $order, $pdf)
    {
        $this->order = $order;
        $this->customer = $order->user;
        $this->pdf = $pdf;
    }

    public function build()
    {
        $filename = 'invoice-' . $this->order->order_number . '.pdf';

        return $this->subject('Invoice for Order #' . $this->order->order_number)
            ->view('emails.orders.invoice')
            ->attachData($this->pdf->output(), $filename, [
                'mime' => 'application/pdf',
            ])
            ->with([
                'order' => $this->order,
                'customer' => $this->customer,
            ]);
    }
}
