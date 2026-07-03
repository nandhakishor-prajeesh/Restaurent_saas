<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Contracts\Queue\ShouldQueue;

class RestaurantOwnerAccountCreated extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public string $restaurantName,
        public string $resetUrl,
    ) {
    }

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("Your restaurant \"{$this->restaurantName}\" has been registered")
            ->greeting("Hello {$notifiable->name},")
            ->line("An account has been created for you as the owner of \"{$this->restaurantName}\".")
            ->line('Click below to set your password and access your dashboard.')
            ->action('Set Your Password', $this->resetUrl)
            ->line('This link will expire based on your standard password reset expiry window.');
    }
}
