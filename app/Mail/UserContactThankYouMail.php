<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class UserContactThankYouMail extends Mailable
{
    use Queueable, SerializesModels;

    public $contact;
    public function __construct($contact) {
        $this->contact = $contact;
    }

    public function build() {
        return $this->subject('Inquiry Received')->view('emails.user_contact_thankyou');
    }
}
