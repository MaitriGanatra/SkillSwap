<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class PurgeDeletedAccounts extends Command
{
    protected $signature   = 'accounts:purge';
    protected $description = 'Permanently delete accounts that have passed their 15-day recovery window';

    public function handle(): void
    {
        $count = User::withTrashed()
            ->whereNotNull('deleted_at')
            ->whereNotNull('scheduled_delete_at')
            ->where('scheduled_delete_at', '<=', now())
            ->get()
            ->each(function (User $user) {
                // Hard-delete related data first to avoid FK issues
                $user->skills()->forceDelete();
                $user->sentRequests()->forceDelete();
                $user->receivedRequests()->forceDelete();
                $user->forceDelete();
            })
            ->count();

        $this->info("Purged {$count} account(s) permanently.");
    }
}
