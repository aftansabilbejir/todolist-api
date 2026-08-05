<?php

namespace App\Listeners;

use App\Events\TodoCreated;
use App\Events\TodoUpdated;
use App\Events\TodoDeleted;
use App\Models\ActivityLog;

class LogTodoActivityListener
{
    public function handleCreated(TodoCreated $event): void
    {
        ActivityLog::create([
            'user_id' => $event->todo->user_id,
            'action' => 'created',
            'description' => "Kegiatan dibuat: {$event->todo->title}",
        ]);
    }

    public function handleUpdated(TodoUpdated $event): void
    {
        ActivityLog::create([
            'user_id' => $event->todo->user_id,
            'action'=> 'updated',
            'description' => "Kegiatan diubah: {$event->todo->title}",
        ]);
    }

    public function handleDeleted(TodoDeleted $event): void
    {
        ActivityLog::create([
            'user_id' => $event->todo->user_id,
            'action' => 'deleted',
            'description' => "Kegiatan dihapus: {$event->todoTitle}",
        ]);
    }
}
