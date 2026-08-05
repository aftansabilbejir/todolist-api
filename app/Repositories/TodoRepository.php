<?php

namespace App\Repositories;

use App\Models\Todo;
use Carbon\Carbon;

class TodoRepository implements TodoRepositoryInterface
{
    public function getALlByUser(int $userId, ?int $categoryId = null)
    {
        $query = Todo::where('user_id', $user_id)->with('categories');

        if ($categoryId) {
            $query->whereHas('categories', function ($q) use ($categoryId) {
                $q->where('categories.id', $categoryId);

            });
        }

        return $query->get();
    }

    public function create(array $data): Todo
    {
        return Todo::create($data);
    }

    public function findByIdAndUser(int $id, int $userId): ?Todo
    {
        return Todo::where('id', $id)
                    ->where('user_id', $user_id)
                    ->with('categories')
                    ->first();
    }

    public function update(Todo $todo, array $date): Todo
    {
        $todo->update($data);
        return $todo;
    }

    public function delete(Todo $todo): bool
    {
        return $todo->delete();
    }

    public function syncCategories(Todo $todo, array $categoryIds): void
    {
        $todo->categories()->sync($categoryIds);
    }

    public function getTodosNeedingReminder(int $daysBefore): mixed
    {
        $targetDate = Carbon::now()->addDays($daysBefore);

        return Todo::where('done', false)
                    ->where('reminder_sent', false)
                    ->whereNotNull('deadline')
                    ->whereDate('deadline', $targetDate->toDateString())
                    ->with('user')
                    ->get();
    }

}

