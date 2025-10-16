<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\DatabaseMessage;
use Illuminate\Support\Facades\Log;

class TaskUpdateNotification extends Notification
{
    use Queueable;

    private $task;
    private $message;

    public function __construct($task, $message)
    {
        $this->task = $task;
        $this->message = $message;
    }

    public function via($notifiable)
    {
        return ['database']; // You could add 'mail' or 'broadcast' here too
    }

    public function toDatabase($notifiable)
    {
        Log::info('TaskUpdateNotification triggered for user: ' . $notifiable->id);

        return [
            'task_id' => $this->task->id,
            'title' => $this->task->title,
            'message' => $this->message,
            'updated_by' => auth()->user()->name ?? 'System',
            'timestamp' => now()->toDateTimeString()
        ];
    }
}
