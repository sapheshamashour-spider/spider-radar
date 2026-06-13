<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Verified;

class ActivateUserAfterVerification
{
    public function handle(Verified $event): void
    {
        $user = $event->user;

        $user->status = 'inactive';

        $user->save();
    }
}