<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ContactFormSubmitted extends Mailable
{
    use Queueable, SerializesModels;

    public array $data;
    public bool $isCustomerCopy;

    public function __construct(array $data, bool $isCustomerCopy = false)
    {
        $this->data = $data;
        $this->isCustomerCopy = $isCustomerCopy;
    }

    public function build()
    {
        $subject = $this->isCustomerCopy
            ? 'Confirmation de votre message | buyhere'
            : 'Nouveau message de contact - ' . $this->data['name'];

        $mail = $this->subject($subject)
            ->view('client.contact.emails.contact-form')
            ->with(['data' => $this->data, 'isCustomerCopy' => $this->isCustomerCopy]);

        // Le message reçu par la boutique répond directement au visiteur
        if (! $this->isCustomerCopy && ! empty($this->data['email'])) {
            $mail->replyTo($this->data['email'], $this->data['name'] ?? null);
        }

        return $mail;
    }
}
