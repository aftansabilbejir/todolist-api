<?php

namespace App\Jobs;

use App\Models\Todo;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendDeadlineReminderJob implements ShouldQueue
{
    use  Dispatchable, Queueable, InteractsWithQueue, SerializesModels;

    public function __construct(protected Todo $todo) {}


    public function handle(): void
    {
        Mail::to($this->todo->user->email)->send(new \App\Mail\TodoReminderMail($this->todo));

        $this->todo->update(['reminder_sent' => true]);
    }
}
