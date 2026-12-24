<?php

namespace App\Listeners;

use App\Events\UserInvited;
use App\Mail\UserInvitationMail;
use Illuminate\Support\Facades\Mail;

class SendUserInvitationEmail {

    public function handle(UserInvited $event): void {
        Mail::to($event->user->email)
            ->send(new UserInvitationMail($event->user, $event->token));
    }
}
