<?php

namespace App\Services;

use App\Interfaces\ProjectRepositoryInterface;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class ProjectService
{
    /**
     * Create a new class instance.
     */
    public function __construct(protected ProjectRepositoryInterface $repository) {}

    public function getUserProjects(User $user): Collection
    {
        return $this->repository->getUserProjects($user);
    }

    /**
     * @param  array<int,mixed>  $attributes
     */
    public function create(array $attributes): Model
    {
        return $this->repository->create($attributes);
    }

    public function createAndAddUsersToProject(User $user, array $attributes, bool $isAdmin = false)
    {
        $project = $this->repository->create($attributes);

        $project->members()->attach($user->id, ['role' => $isAdmin ? 'admin' : 'member']);

        return $project;
    }

    public function updateProject(Project $project, array $attributes): bool
    {
        return $this->repository->update($project, $attributes);
        // return $project->update($attributes);
    }

    public function deleteProject(Project $project): bool
    {
        return $this->repository->delete($project);
    }
}
