<?php

namespace App\Observers;

use App\Models\Floor;
use App\Mail\FloorCreatedMail;
use Illuminate\Support\Facades\Mail;

class FloorObserver
{
    /**
     * Handle the Floor "created" event.
     */
    public function created(Floor $floor): void
    {
        // Load relationships needed in email
        $floor->load('project');
 
        // ✅ Only send email if status is 'complete' (optional)
        if ($floor->status === 'complete') {
            // Use admin email from config
            $adminEmail = config('mail.admin_email', 'admin@example.com');

            // Send email (queued for performance)
            Mail::to($adminEmail)->send(new FloorCreatedMail($floor));
        }
    }

    /**
     * Handle the Floor "updated" event.
     */
    public function updated(Floor $floor): void
    {
        // Optional: you can add logic to notify on updates
    }
  
    /**
     * Handle the Floor "deleted" event.    
     */
    public function deleted(Floor $floor): void
    {
        // Optional: logic for delete event
    }

    public function logged(Floor $floor): void
    {
        dd($floor->log());
        // Optional: logic for restore event
    }
}
