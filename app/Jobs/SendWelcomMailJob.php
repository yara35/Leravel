<?php

namespace App\Jobs;

use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use App\Notifications\WelcomNotification;

class SendWelcomMailJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public User $user;
    public function __construct(User $user)
    {
        $this->user = $user;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $this->user->notify(new WelcomNotification());
    }
}
