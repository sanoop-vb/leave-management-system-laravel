<?php

namespace App\Jobs;

use App\Mail\LeaveRejectedMail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class SendEmailJob implements ShouldQueue
{
    use Queueable;
    public $email;
    public $leave;

    /**
     * Create a new job instance.
     */
    public function __construct($leave)
    {
        //
        $this->email = $leave->user->email;
        $this->leave = $leave;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        //
        Mail::to($this->email)->send(new LeaveRejectedMail($this->leave));
    }
}
