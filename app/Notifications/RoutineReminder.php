<?php

namespace App\Notifications;

use App\Models\DailyRoutine;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use NotificationChannels\WebPush\WebPushChannel;
use NotificationChannels\WebPush\WebPushMessage;

class RoutineReminder extends Notification
{
    use Queueable;

    public function __construct(public DailyRoutine $routine) {}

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
            'title' => 'Pengingat: '.$this->routine->title,
            'message' => $this->routine->reminder_minutes_before.' menit lagi: '.$this->routine->title.' pukul '.substr($this->routine->start_time, 0, 5).'.',
            'url' => '/klien/jadwal-harian',
            'type' => 'routine',
            'routine_id' => $this->routine->id,
        ];
    }

    public function toWebPush(object $notifiable, Notification $notification): WebPushMessage
    {
        return (new WebPushMessage)
            ->title('Pengingat Kegiatan')
            ->body($this->routine->title.' - '.substr($this->routine->start_time, 0, 5))
            ->icon('/icons/icon-192.png')
            ->badge('/icons/badge-72.png')
            ->tag('rutin-'.$this->routine->id)
            ->data(['url' => '/klien/jadwal-harian'])
            ->action('Lihat jadwal', 'open');
    }
}
