<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class UserScheduleRegisterThankYouMail extends Mailable
{
    use Queueable, SerializesModels;

    public $scheduleRegister;
    public function __construct($scheduleRegister) {
        $this->scheduleRegister = $scheduleRegister;
    }

    public function build() {
        return $this->subject('Registration Received')->view('emails.user_scheduleRegister_thankyou');
    }
}
