<?php

namespace App\Notifications;

use App\Models\Task;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use NotificationChannels\WebPush\WebPushChannel;
use NotificationChannels\WebPush\WebPushMessage;

class TaskReminder extends Notification
{
    use Queueable;

    public function __construct(public Task $task) {}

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
            'title' => 'Pengingat tugas: '.$this->task->title,
            'message' => 'Tenggat '.$this->task->due_at->translatedFormat('l, d M Y H:i').'. Jangan lupa dikerjakan, ya!',
            'url' => '/klien/tugas',
            'type' => 'task',
            'task_id' => $this->task->id,
        ];
    }

    public function toWebPush(object $notifiable, Notification $notification): WebPushMessage
    {
        return (new WebPushMessage)
            ->title('Pengingat Tugas')
            ->body($this->task->title.' - tenggat '.$this->task->due_at->format('d M, H:i'))
            ->icon('/icons/icon-192.png')
            ->badge('/icons/badge-72.png')
            ->tag('tugas-'.$this->task->id)
            ->data(['url' => '/klien/tugas'])
            ->action('Buka tugas', 'open');
    }
}
