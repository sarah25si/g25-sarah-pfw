<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Notifikasi email selamat datang untuk user yang baru ditambahkan.
 * Dikirim langsung (tanpa queue), jadi tidak perlu menjalankan queue:work.
 */
class WelcomeUser extends Notification
{
    use Queueable;

    /**
     * Saluran pengiriman notifikasi.
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Isi email. $notifiable adalah objek User penerima
     * (user baru yang dikirim lewat $user->notify(...) di UserController).
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Selamat Datang, ' . $notifiable->name . '!')
            ->greeting('Halo, ' . $notifiable->name . '!')
            ->line('Akun Anda berhasil dibuat pada Sistem Management.')
            ->line('Berikut informasi akun Anda:')
            ->line('Nama: ' . $notifiable->name)
            ->line('Email: ' . $notifiable->email)
            ->line('Silakan login menggunakan alamat email tersebut.')
            ->salutation('Salam, Sistem Management');
    }
}