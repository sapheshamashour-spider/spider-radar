<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Carbon\Carbon;

class DeleteUnverifiedUsers extends Command
{
    protected $signature = 'users:delete-unverified';
    protected $description = 'Delete users who did not verify their email within 24 hours';

    public function handle()
    {

        $count = User::whereNull('email_verified_at')
            ->whereNull('google_id')
            ->where('account_type', 'User')
            ->where('created_at', '<=', Carbon::now()->subDay())
            ->delete();

        $this->info("Deleted {$count} unverified users.");
    }
}
