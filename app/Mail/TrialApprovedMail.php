<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

class TrialApprovedMail extends Mailable
{
    public $approve;

    public function __construct($approve)
    {
        $this->approve = $approve;
    }

    public function build()
    {
        return $this->subject('Trial Request Update')
            ->view('emails.trial_approved');
    }
}
