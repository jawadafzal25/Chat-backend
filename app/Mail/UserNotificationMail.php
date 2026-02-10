<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class UserNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;       
    public $messageType;


    public function __construct($user, $messageType)
    {
        $this->user = $user;
        $this->messageType = $messageType;
    }


    public function build()
    {
        return $this->subject('Chat App Notification')
                    ->markdown('emails.user_notification')
                    ->with([
                        'user' => $this->user,
                        'messageType' => $this->messageType,
                    ]);
    }
}
