<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class InovasiApprovedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $inovasi;

    public function __construct($inovasi)
    {
        $this->inovasi = $inovasi;
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Selamat! Inovasi Anda Telah Disetujui')
            ->greeting('Halo, ' . $notifiable->name . '!')
            ->line('Inovasi Anda yang berjudul "' . $this->inovasi->nama_inovasi . '" telah berhasil ditinjau dan disetujui oleh Super Admin.')
            ->action('Lihat Dashboard', url('/dashboard'))
            ->line('Terima kasih telah berpartisipasi dalam Inotekda Kotabaru.');
    }
}