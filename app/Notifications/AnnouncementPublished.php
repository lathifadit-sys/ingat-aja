<?php

namespace App\Notifications;

use App\Models\Announcement;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;
use NotificationChannels\WebPush\WebPushChannel;
use NotificationChannels\WebPush\WebPushMessage;

class AnnouncementPublished extends Notification
{
    use Queueable;

    public function __construct(public Announcement $announcement) {}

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
            'title' => 'Pengumuman: '.$this->announcement->title,
            'message' => Str::limit($this->announcement->body, 160),
            'url' => '/klien/notifikasi',
            'type' => 'announcement',
        ];
    }

    public function toWebPush(object $notifiable, Notification $notification): WebPushMessage
    {
        return (new WebPushMessage)
            ->title('Pengumuman Baru')
            ->body(Str::limit($this->announcement->title, 90))
            ->icon('/icons/icon-192.png')
            ->badge('/icons/badge-72.png')
            ->tag('pengumuman-'.$this->announcement->id)
            ->data(['url' => '/klien/notifikasi'])
            ->action('Lihat', 'open');
    }
}
