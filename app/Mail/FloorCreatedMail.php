<?php

namespace App\Mail;

use App\Models\Floor;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class FloorCreatedMail extends Mailable
{
    use Queueable, SerializesModels;

    public Floor $floor;

    public function __construct(Floor $floor)
    {
        $this->floor = $floor;
    }

    public function build()
    {
        return $this
            ->subject('New Floor Created')
            ->view('emails.floor-created');
    }
}
