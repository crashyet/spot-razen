<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ResetPasswordNotification extends Notification
{
    use Queueable;

    /** Inisialisasi token pengaturan ulang kata sandi. */
    public function __construct(public string $token)
    {
    }

    /** Saluran pengiriman notifikasi. */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /** Membangun representasi pesan email notifikasi pengaturan ulang kata sandi. */
    public function toMail(object $notifiable): MailMessage
    {
        $url = route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ]);

        $isId = app()->getLocale() === 'id';

        if ($isId) {
            return (new MailMessage)
                ->subject('[RazenFlow] Tautan Pengaturan Ulang Kata Sandi')
                ->greeting('Halo ' . $notifiable->name . ',')
                ->line('Kami menerima permintaan untuk mengatur ulang kata sandi akun RazenFlow Anda.')
                ->action('Atur Ulang Kata Sandi', $url)
                ->line('Tautan pengaturan ulang kata sandi ini akan kedaluwarsa dalam 60 menit.')
                ->line('Jika Anda tidak meminta pengaturan ulang kata sandi, abaikan email ini. Akun Anda tetap aman.');
        }

        return (new MailMessage)
            ->subject('[RazenFlow] Password Reset Link')
            ->greeting('Hello ' . $notifiable->name . ',')
            ->line('You are receiving this email because we received a password reset request for your RazenFlow account.')
            ->action('Reset Password', $url)
            ->line('This password reset link will expire in 60 minutes.')
            ->line('If you did not request a password reset, no further action is required. Your account remains secure.');
    }
}
