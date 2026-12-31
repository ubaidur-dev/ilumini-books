<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderPlacedMail extends Mailable implements \Illuminate\Contracts\Queue\ShouldQueue
{
    use Queueable, SerializesModels;

    


    public function __construct(public Order $order, public string $audience)
    {
    }

    public function envelope(): Envelope
    {
        $subjects = [
            'customer' => "Order Confirmation - {$this->order->order_number}",
            'admin'    => "New Order Received - {$this->order->order_number}",
            'vendor'   => "You Have a New Order - {$this->order->order_number}",
        ];

        return new Envelope(
            subject: $subjects[$this->audience] ?? "Order {$this->order->order_number}",
        );
    }

    public function content(): Content
    {
        $this->order->loadMissing(['items', 'user', 'vendor']);

        return new Content(
            view: 'emails.orders.order-placed',
            with: [
                'order' => $this->order,
                'audience' => $this->audience,
            ],
        );
    }
}
