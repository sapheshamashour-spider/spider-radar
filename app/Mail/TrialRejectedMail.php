<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

class TrialRejectedMail extends Mailable
{
    public $reject;

    public function __construct($reject)
    {
        $this->reject = $reject;
    }

    public function build()
    {
        return $this->subject('Trial Request Update')
            ->view('emails.trial_rejected');
    }
}
