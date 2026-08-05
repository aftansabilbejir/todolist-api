<?php

namespace App\Repositories;

use App\Models\Todo;

interface TodoRepositoryInterface
{
    public function getAllByUser(int $userId);
    public function create(array $data): Todo;
    public function findByIdAndUser(int $id, int $userId): ?Todo;
    public function update(Todo $todo, array $data): Todo;
    public function delete(Todo $todo): bool;
    public function syncCategories(Todo $todo, array $categoryIds): void;
    public function getTodosNeedingReminder(int $daysBefore): mixed;
}