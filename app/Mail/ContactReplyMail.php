<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

class ContactReplyMail extends Mailable
{
    public function build()
    {
        return $this->subject('We received your message')
                    ->view('emails.contact-reply');
    }
}