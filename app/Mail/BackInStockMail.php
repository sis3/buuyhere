<?php

namespace App\Mail;

use App\Models\Product;
use App\Models\StockAlert;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/** Email « Le produit que vous attendiez est disponible ». */
class BackInStockMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public StockAlert $alert, public Product $product)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '« ' . $this->product->name . ' » est de nouveau disponible | ' . config('shop.name', 'buyhere'),
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.back-in-stock', with: [
            'alert' => $this->alert,
            'product' => $this->product,
            'productUrl' => route('products.show', $this->product->slug),
            'cancelUrl' => route('stock-alerts.cancel', $this->alert->token),
        ]);
    }
}
