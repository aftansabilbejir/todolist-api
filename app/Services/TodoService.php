<?php

namespace App\Services;

use App\Repositories\TodoRepositoryInterface;
use App\Models\Todo;
use App\Events\TodoCreated;
use App\Events\TodoUpdated;
use App\Events\TodoDeleted;

class TodoService
{
    public function __construct(protected TodoRepositoryInterface $repository) {}

    public function getTodosForUser(int $userId, ?int $categoryId = null)
    {
        $todos = $this->repository->getAllByUser($userId, $categoryId);

        return $todos->map(function ($todo) {
            $todo_is_overdue = $todo->deadline
                && now()->greaterThan($todo->deadline)
                && !$todo->done;
            return $todo;
        });
    }

    public function createTodo(array $data, int $userId): Todo
    {
        $data['user_id'] = $userId;
        $categoryIds = $data['category_ids'] ?? [];
        unset($data['category_ids']);

        $todo = $this->repository->create($data);

        if (!empty($categoryIds)) {
            $this->repository->syncCategories($todo, $categoryIds);
        }

        event(new TodoCreated($todo));

        return $todo->load('categories');
    }

    public function getTodoForUser(int $id, int $userId): ?Todo
    {
        return $this->repository->findByIdAndUser($id, $userId);
    }

    public function updateTodo(int $id, array $data, int $userId): ?Todo
    {
        $todo = $this->repository->findByIdAndUser($id, $userId);
        if (!$todo) return null;

        $categoryIds = $data['category_ids'] ?? null;
        unset($data['category_ids']);

        $todo = $this->repository->update($todo, $data);

        if ($categoryIds !== null) {
            $this->repository->syncCategories($todo, $categoryIds);
        }

        event(new TodoUpdated($todo));

        return $todo->load('categories');
    }

    public function deleteTodo(int $id, int $userId): bool
    {
        $todo = $this->repository->findByIdAndUser($id, $userId);
        if (!$todo) return false;

        $todoId = $todo->id;
        $todoTitle = $todo->title;

        $deleted = $this->repository->delete($todo);

        if ($deleted) {
            event(new TodoDeleted($todoId, $todoTitle, $userId));
        }

        return $deleted;
    }
}