<?php

namespace App\Notifications;

use App\Models\Activity;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use NotificationChannels\WebPush\WebPushChannel;
use NotificationChannels\WebPush\WebPushMessage;

class ActivityReminder extends Notification
{
    use Queueable;

    public function __construct(public Activity $activity) {}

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
            'title' => 'Kegiatan: '.$this->activity->title,
            'message' => $this->activity->starts_at->translatedFormat('l, d M Y H:i')
                .($this->activity->location ? ' di '.$this->activity->location : ''),
            'url' => '/klien/kegiatan',
            'type' => 'activity',
            'activity_id' => $this->activity->id,
        ];
    }

    public function toWebPush(object $notifiable, Notification $notification): WebPushMessage
    {
        return (new WebPushMessage)
            ->title('Pengingat Kegiatan')
            ->body($this->activity->title.' - '.$this->activity->starts_at->format('d M, H:i'))
            ->icon('/icons/icon-192.png')
            ->badge('/icons/badge-72.png')
            ->tag('kegiatan-'.$this->activity->id)
            ->data(['url' => '/klien/kegiatan'])
            ->action('Lihat kegiatan', 'open');
    }
}
