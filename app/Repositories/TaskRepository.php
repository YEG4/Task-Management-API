<?php

namespace App\Repositories;

use App\Interfaces\TaskRepositoryInterface;
use App\Models\Tag;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class TaskRepository extends BaseRepository implements TaskRepositoryInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct(Task $model)
    {
        parent::__construct($model);
    }

    public function paginate(int $perPage = 10, ?string $search = null)
    {
        return Task::query()->when($search, function ($query, $search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'ilike', "%{$search}%")
                    ->orWhere('description', 'ilike', "%{$search}%");
            });
        })->latest()->paginate($perPage);
    }

    public function getUserTasks(User $user, array $filters = []): Collection
    {
        $query = Task::query()->whereIn('project_id', $user->projects()->select('projects.id'));

        $query->assignedOnly($filters['assigned_only'] ?? false, $user)->status($filters['status'] ?? null);

        return $tasks = $query->with(['project:id,title', 'comments:id,body', 'tags:id,name'])->get();
    }

    public function createTaskWithTags(Request $request, User $user, array $attributes): Model
    {
        $task = $user->tasks()->create($attributes);

        if ($request->has('tags')) {
            $tagIds = [];
            foreach ($request->input('tags') as $tagName) {
                $tag = Tag::firstOrCreate(['name' => strtolower($tagName)]);
                $tagIds[] = $tag->id;
            }
            $task->tags()->attach($tagIds);
        }

        return $task->load(['comments', 'tags']);
    }

    public function updateTaskWithTags(Request $request, Task $task, array $attributes)
    {

        if ($request->has('tags')) {
            $tagIds = [];
            foreach ($request->input('tags') as $tagName) {
                $tag = Tag::firstOrCreate(['name' => $tagName]);
                $tagIds[] = $tag;
            }
            $task->tags()->sync($tagIds);
        }

        if (! empty($attributes)) {
            return $task->update($attributes);
        }
    }
}
