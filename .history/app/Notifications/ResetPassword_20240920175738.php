<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ResetPassword extends Notification
{
    use Queueable;

    protected $user;
    /**
     * Create a new notification instance.
     */
    public function __construct($user)
    {
        $this->user = $user;
    }
 /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

  /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */

     public function toMail($notifiable)
    {
        $link = config('app.url') . '/reset-password/' . $this->user['reset_token'];

        return (new MailMessage)
                    ->from('muhammadilyasamran@gmail.com', 'Kapas Spa Beauty Support')
                    ->subject('Reset Password Request')
                    ->greeting('Dear ' . $this->user['name'] . ',')
                    ->line('Here is the link to reset your password.')
                    ->action('Reset Password', url($link))
                    ->line('If you did not make this request, please ignore and delete this email.')
                    ->line('Thank you for choosing Kapas Spa Beauty!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
