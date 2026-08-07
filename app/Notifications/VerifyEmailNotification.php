<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Auth\Notifications\VerifyEmail as VerifyEmailBase;
use Illuminate\Notifications\Messages\MailMessage;

class VerifyEmailNotification extends VerifyEmailBase implements ShouldQueue
{
    use Queueable;

    public function toMail($notifiable)
    {
        $verificationUrl = $this->verificationUrl($notifiable);

        return (new MailMessage)
            ->subject('Verifikasi Alamat Email - Portal Forum Asisten')
            ->greeting('Halo, ' . $notifiable->full_name . '!')
            ->line('Terima kasih telah mendaftar di Portal Rekrutmen Calon Asisten Dosen Universitas Amikom Purwokerto.')
            ->line('Silakan klik tombol di bawah ini untuk memverifikasi alamat email Anda.')
            ->action('Verifikasi Alamat Email', $verificationUrl)
            ->line('Tautan verifikasi ini berlaku untuk alamat email: ' . $notifiable->email)
            ->line('Jika Anda tidak merasa mendaftar akun ini, silakan abaikan email ini.')
            ->salutation("Salam hangat,\nTim Pengelola Forum Asisten");
    }
}
