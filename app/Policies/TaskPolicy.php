<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class TaskPolicy
{
    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Task $task): Response
    {
        return $user->projects()->where('project_id', $task->project_id)->exists() ?
            Response::allow() : Response::denyAsNotFound('Resource not found.');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Task $task): bool
    {
        return $task->author_id !== $user->id && $task->assignee_id !== $user->id ? Response::allow() : Response::denyAsNotFound('Resource not found.');

    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Task $task): bool
    {
        return $task->author_id === $user->id ? Response::allow() : Response::denyAsNotFound('Resource not found.');

    }
}
