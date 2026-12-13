<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Email berisi LINK RESET PASSWORD.
 * Dipakai di dua tempat:
 *  1. Saat REGISTRASI ($akunBaru = true)  -> AuthController::register()
 *  2. Saat LUPA PASSWORD ($akunBaru = false) -> lewat User::sendPasswordResetNotification()
 */
class ResetPasswordLink extends Notification
{
    use Queueable;

    public function __construct(
        public string $token,
        public bool $akunBaru = false,
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        // Link ke halaman form password baru (membawa token dan email)
        $url = route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ]);

        $menit = config('auth.passwords.' . config('auth.defaults.passwords') . '.expire');

        $mail = (new MailMessage)
            ->subject($this->akunBaru
                ? 'Selamat Datang di SaDaBi Donuts - Atur Password Anda'
                : 'Reset Password SaDaBi Donuts')
            ->greeting('Halo, ' . $notifiable->name . '!');

        if ($this->akunBaru) {
            $mail->line('Terima kasih sudah mendaftar di SaDaBi Donuts.')
                ->line('Klik tombol di bawah ini untuk mengatur ulang password akun Anda.');
        } else {
            $mail->line('Kami menerima permintaan untuk mereset password akun Anda.')
                ->line('Klik tombol di bawah ini untuk membuat password baru.');
        }

        return $mail
            ->action('Reset Password', $url)
            ->line('Link ini berlaku selama ' . $menit . ' menit.')
            ->line('Jika Anda tidak merasa melakukan hal ini, abaikan email ini.')
            ->salutation('Salam, SaDaBi Donuts');
    }
}
