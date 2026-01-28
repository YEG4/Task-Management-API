<?php

namespace App\Interfaces;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

interface TaskRepositoryInterface extends BaseRepositoryInterface
{
    public function getUserTasks(User $user, array $filters = []): Collection;

    public function createTaskWithTags(Request $request, User $user, array $attributes): Model;

    public function updateTaskWithTags(Request $request, Task $task, array $attributes);
}
