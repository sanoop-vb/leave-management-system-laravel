<?php

namespace App\Jobs;

use App\Mail\SetPasswordEmail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class SendSetPasswordEmailJob implements ShouldQueue
{
    use Queueable;
    protected $email;
    protected $user;

    /**
     * Create a new job instance.
     */
    public function __construct($user)
    {
        //
        $this->user = $user;
        $this->email = $user->email;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        //
        Mail::to($this->email)->send(new SetPasswordEmail($this->user));
    }
}
