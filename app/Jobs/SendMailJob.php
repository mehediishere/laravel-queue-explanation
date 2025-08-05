<?php

namespace App\Jobs;

use App\Mail\RegistrationSuccessMail;
use App\Mail\UserReportMail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class SendMailJob implements ShouldQueue
{
    use Queueable;

    public array $newUser;

    /**
     * Create a new job instance.
     */
    public function __construct($data)
    {
        $this->newUser = $data;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Mail::to($this->newUser['email'])->send(new RegistrationSuccessMail($this->newUser));
        Mail::to('admin@laravelqueue.com')->send(new UserReportMail());
    }
}
