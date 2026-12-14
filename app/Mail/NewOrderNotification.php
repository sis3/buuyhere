<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

/** Email envoyé à la boutique à chaque nouvelle commande (invité ou client). */
class NewOrderNotification extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Order $order)
    {
    }

    public function build()
    {
        $this->order->loadMissing('items');

        $mail = $this->subject("Nouvelle commande {$this->order->order_number} - {$this->order->customer_display_name}")
            ->view('emails.new-order')
            ->with(['order' => $this->order]);

        if ($this->order->customer_email) {
            $mail->replyTo($this->order->customer_email, $this->order->customer_display_name);
        }

        return $mail;
    }
}
