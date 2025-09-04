<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ResendEmailNotification extends Notification
{
    use Queueable;

    protected string $token;
    protected string $guard;

    /**
     * Create a new notification instance.
     *
     * @param  string  $token
     * @param  string  $guard
     */
    public function __construct(string $token, string $guard)
    {
        $this->token = $token;
        $this->guard = $guard;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Build the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     */
    public function toMail(object $notifiable): MailMessage
    {
        // بناء رابط التحقق مع التوكن وال guard
        $url = url("verify-email/{$this->guard}?token={$this->token}");

        return (new MailMessage)
                    ->subject('التحقق من بريدك الإلكتروني')
                    ->line('اضغط الزر أدناه لتفعيل حسابك:')
                    ->action('تفعيل الحساب', $url)
                    ->line('إذا لم تطلب هذا الإيميل، لا حاجة لفعل شيء.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'token' => $this->token,
            'guard' => $this->guard,
        ];
    }
}
