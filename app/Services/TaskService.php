<?php

namespace App\Services;

use App\Interfaces\TaskRepositoryInterface;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class TaskService
{
    /**
     * Create a new class instance.
     */
    public function __construct(protected TaskRepositoryInterface $repository) {}

    public function getUserTasks(User $user): Collection
    {
        return $this->repository->getUserTasks($user);
    }

    public function createTaskWithTags(Request $request, User $user, array $attributes): Model
    {
        return $this->repository->createTaskWithTags($request, $user, $attributes);
    }

    public function updateTaskWithTags(Request $request, Task $task, array $attributes)
    {
        return $this->repository->updateTaskWithTags($request, $task, $attributes);
    }

    public function deleteTask(Task $task)
    {
        $this->repository->delete($task);
    }
}
