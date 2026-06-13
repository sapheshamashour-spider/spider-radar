<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Carbon\Carbon;

class ExpireTrials extends Command
{
    protected $signature = 'trials:expire';
    protected $description = 'Expire finished trials';

    public function handle()
    {
        User::where('status', 'active')
            ->whereDate('trial_end', '<', Carbon::today())
            ->update([
                'status' => 'expired'
            ]);

        $this->info('Expired trials updated.');
    }
}
