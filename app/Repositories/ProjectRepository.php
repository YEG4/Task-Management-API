<?php

namespace App\Repositories;

use App\Interfaces\ProjectRepositoryInterface;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class ProjectRepository extends BaseRepository implements ProjectRepositoryInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct(Project $model)
    {
        parent::__construct($model);
    }

    public function getUserProjects(User $user): Collection
    {
        $projects = $user->projects()->get();

        return $projects;
    }
}
