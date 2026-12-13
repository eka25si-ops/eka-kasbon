<?php

namespace App\Notifications;

use App\Models\Utang;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class KasbonBaruNotification extends Notification
{
    use Queueable;

    protected $utang;

    public function __construct(Utang $utang)
    {
        $this->utang = $utang;
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $namaPelanggan = $this->utang->pelanggan->nama ?? 'Pelanggan';
        $jumlahFormat  = 'Rp ' . number_format($this->utang->jumlah, 0, ',', '.');

        return (new MailMessage)
            ->subject('Pencatatan Kasbon Baru - ' . $namaPelanggan)
            ->greeting('Halo, ' . $namaPelanggan . '!')
            ->line('Terdapat pencatatan kasbon baru pada Sistem E-Kasbon dengan rincian berikut:')
            ->line('Keterangan: ' . $this->utang->keterangan)
            ->line('Jumlah Kasbon: ' . $jumlahFormat)
            ->line('Jatuh Tempo: ' . $this->utang->jatuh_tempo)
            ->line('Status: ' . ucfirst($this->utang->status))
            ->line('Harap melakukan pembayaran sebelum tanggal jatuh tempo.')
            ->salutation('Salam, Admin Sistem E-Kasbon');
    }
}
