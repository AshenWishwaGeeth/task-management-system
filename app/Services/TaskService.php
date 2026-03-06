<?php

namespace App\Services;

use App\Models\Task;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class TaskService
{
    public function getUserTasks(int $userId, array $filters = []): LengthAwarePaginator
    {
        return Task::query()
            ->where('user_id', $userId)
            ->filter($filters)
            ->latest()
            ->paginate($filters['per_page'] ?? 15);
    }

    public function createTask(array $data): Task
    {
        return Task::create($data);
    }

    public function updateTask(Task $task, array $data): Task
    {
        $task->update($data);
        return $task->fresh();
    }

    public function deleteTask(Task $task): bool
    {
        return $task->delete();
    }

    public function restoreTask(int $taskId): bool
    {
        $task = Task::withTrashed()->findOrFail($taskId);
        return $task->restore();
    }

    public function forceDeleteTask(int $taskId): bool
    {
        $task = Task::withTrashed()->findOrFail($taskId);
        return $task->forceDelete();
    }
}