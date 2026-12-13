<?php

namespace App\Notifications;

use App\Models\Pesanan;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\DB;

/**
 * Email ke PELANGGAN saat status pesanan berubah menjadi "Selesai".
 * Dikirim dari PesananController::update().
 */
class PesananSelesai extends Notification
{
    use Queueable;

    public function __construct(public Pesanan $pesanan)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $pelanggan = $this->pesanan->pelanggan;

        // Rincian item pesanan (Query Builder)
        $items = DB::table('detail_pesanan as d')
            ->join('donat as o', 'o.donat_id', '=', 'd.donat_id')
            ->where('d.pesanan_id', $this->pesanan->pesanan_id)
            ->select('o.nama_donat', 'd.jumlah', 'd.subtotal')
            ->get();

        $mail = (new MailMessage)
            ->subject('Pesanan #' . $this->pesanan->pesanan_id . ' Anda Sudah Selesai')
            ->greeting('Halo, ' . $pelanggan?->first_name . '!')
            ->line('Pesanan Anda di SaDaBi Donuts sudah selesai.')
            ->line('Nomor pesanan: #' . $this->pesanan->pesanan_id)
            ->line('Tanggal pesan: ' . $this->pesanan->tanggal_pesan->format('d/m/Y'));

        if ($items->isNotEmpty()) {
            $mail->line('Rincian pesanan:');

            foreach ($items as $item) {
                $mail->line('- ' . $item->nama_donat . ' x ' . $item->jumlah
                    . ' (Rp ' . number_format($item->subtotal, 0, ',', '.') . ')');
            }

            $mail->line('Total: Rp ' . number_format($items->sum('subtotal'), 0, ',', '.'));
        }

        return $mail
            ->line('Terima kasih sudah memesan, selamat menikmati donat kami!')
            ->salutation('Salam, SaDaBi Donuts');
    }
}
