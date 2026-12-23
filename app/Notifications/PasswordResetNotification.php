<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PasswordResetNotification extends Notification
{
    use Queueable;

    public $resetUrl;
    public $userEmail;

    /**
     * Create a new notification instance.
     */
    public function __construct($resetUrl, $userEmail)
    {
        $this->resetUrl = $resetUrl;
        $this->userEmail = $userEmail;
    }

    /**
     * Get the notification's delivery channels.
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject(__('message.reset_password_notification', ['app' => config('app.name')]))
            ->greeting(__('message.hello'))
            ->line(__('message.password_reset_request'))
            ->line(__('message.reset_link_expires', ['minutes' => 60]))
            ->action(__('message.reset_password'), $this->resetUrl)
            ->line(__('message.no_action_required'));
    }

    /**
     * Get the array representation of the notification.
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
