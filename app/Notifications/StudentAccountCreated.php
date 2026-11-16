<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Emails a new student the login details the admin chose.
 * Not queued on purpose: a queued notification would store the password in the jobs table.
 */
class StudentAccountCreated extends Notification
{
    public function __construct(private readonly string $password) {}

    /**
     * @return list<string>
     */
    public function via(User $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(User $notifiable): MailMessage
    {
        // Plain text, not Laravel's Markdown mail: Markdown would turn "_" or "*" in a password into formatting.
        return (new MailMessage)
            ->subject('Your '.config('app.name').' account')
            ->text('mail.student-account', [
                'name' => $notifiable->name,
                'email' => $notifiable->email,
                'password' => $this->password,
                'url' => route('login'),
            ]);
    }
}
