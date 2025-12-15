<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OrderStatusUpdateMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $order;
    public $customer;
    public $previousStatus;
    public $newStatus;
    public $updateNotes;

    public function __construct(Order $order, $previousStatus, $newStatus, $updateNotes = null)
    {
        $this->order = $order;
        $this->customer = $order->user;
        $this->previousStatus = $previousStatus;
        $this->newStatus = $newStatus;
        $this->updateNotes = $updateNotes;
    }

    public function build(): self
    {
        $subject = "Order #{$this->order->order_number} Status Updated - " . ucfirst($this->newStatus);

        return $this->subject($subject)
            ->view('emails.orders.status-update')
            ->with([
                'order' => $this->order,
                'customer' => $this->customer,
                'previousStatus' => $this->previousStatus,
                'newStatus' => $this->newStatus,
                'updateNotes' => $this->updateNotes,
            ]);
    }
}
