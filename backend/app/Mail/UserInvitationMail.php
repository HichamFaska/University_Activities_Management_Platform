<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class UserInvitationMail extends Mailable implements ShouldQueue {

    use Queueable, SerializesModels;

    public function __construct(
        public User $user,
        public string $token,
    ) {}

    public function envelope(): Envelope {
        return new Envelope(
            subject: 'Activation de votre compte N7 Activities',
        );
    }

    public function content(): Content {
        return new Content(
            markdown: 'emails.user-invitation',
            with: [
                'invitationUrl' => $this->invitationUrl(),
            ],
        );
    }

    public function invitationUrl(): string {
        return url('/invitation/'.$this->token);
    }
}
