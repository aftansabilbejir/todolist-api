<?php

namespace App\Console\Commands;

use App\Jobs\SendDeadlineReminderJob;
use App\Repositories\TodoRepositoryInterface;
use Illuminate\Console\Command;


class CheckDeadlineReminders extends Command
{
    protected $signature = 'todos:check-reminders {--days=1 : H- berapa hari sebelum deadline}';
    protected $description = 'cek todo yang deadline-nya mendekati dan kirim reminder';


    public function handle(TodoRepositoryInterface $repository)
    {
        $daysBefore = (int) $this->option('days' );
        $todos = $repository->getTodosNeedingReminder($daysBefore);

        $this->info("Ditemukan {$todos->count()} todo yang perlu di ingatkan (H-{$daysBefore}).");

        foreach ($todos as $todo) {
            SendDeadlineReminderJob::dispatch($todo);
            $this->line(" Reminder di-queue untuk: {$todo->title}");
        }
    }
}
 