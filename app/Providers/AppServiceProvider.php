<?php

namespace App\Providers;


use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Event;
use App\Repositories\TodoRepositoryInterface;
use App\Repositories\TodoRepository;
use App\Events\TodoCreated;
use App\Events\TodoUpdated;
use App\Events\TodoDeleted;
use App\Listeners\LogTodoActivityListener;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(TodoRepositoryInterface::class, TodoRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Event::listen(TodoCreated::class, [LogTodoActivityListener::class, 'handleCreated']);
        Event::listen(TodoUpdated::class, [LogTodoActivityListener::class , 'handleUpdated']);
        Event::listen(TodoDeleted::class, [LogTodoActivityListener::class, 'handleDeleted']);
    }
}
