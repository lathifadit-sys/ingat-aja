<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use NotificationChannels\WebPush\WebPushChannel;
use NotificationChannels\WebPush\WebPushMessage;

class TestPushNotification extends Notification
{
    use Queueable;

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database', WebPushChannel::class];
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Notifikasi uji coba',
            'message' => 'Notifikasi HP sudah aktif. Kamu akan menerima pengingat tugas, jadwal harian, dan pengumuman di sini.',
            'url' => '/klien',
            'type' => 'test',
        ];
    }

    public function toWebPush(object $notifiable, Notification $notification): WebPushMessage
    {
        return (new WebPushMessage)
            ->title('Notifikasi Aktif')
            ->body('IngatAja siap mengingatkan tugas, kegiatan, dan jadwal harianmu.')
            ->icon('/icons/icon-192.png')
            ->badge('/icons/badge-72.png')
            ->tag('uji-coba')
            ->data(['url' => '/klien'])
            ->action('Buka aplikasi', 'open');
    }
}
