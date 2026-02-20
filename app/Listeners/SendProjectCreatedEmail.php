<?php

namespace App\Listeners;

use App\Events\ProjectCreated;
use App\Mail\ProjectCreatedMail;
use Illuminate\Support\Facades\Mail;

class SendProjectCreatedEmail
{
    public function handle(ProjectCreated $event): void
    {
        Mail::to(config('mail.admin_email', env('ADMIN_EMAIL')))
            ->send(new ProjectCreatedMail($event->project));
    }
}
