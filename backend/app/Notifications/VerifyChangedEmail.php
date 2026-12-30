<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\URL;

class VerifyChangedEmail extends Notification
{
    use Queueable;

    public function __construct(
        private readonly int $userId,
        private readonly string $email,
    )
    {
    }

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $url = URL::temporarySignedRoute(
            'email.change.verify',
            now()->addMinutes(60),
            [
                'user' => $this->userId,
                'hash' => sha1($this->email),
            ],
        );

        return (new MailMessage())
            ->subject('Verify your new email address')
            ->line('You requested to change the email address on your account.')
            ->action('Verify new email address', $url)
            ->line('This link expires in 60 minutes. If you did not request this change, you can ignore this email.');
    }
}
