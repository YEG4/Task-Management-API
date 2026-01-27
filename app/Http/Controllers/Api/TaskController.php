<?php

namespace App\Http\Controllers\Api;

use App\Enums\TaskStatus;
use App\Http\Controllers\Controller;
use App\Models\Tag;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $query = Task::query()->whereIn('project_id', $user->projects()->select('projects.id'));

        if ($request->boolean('assigned_only', false)) {
            $query->where('assignee_id', $user->id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $tasks = $query->with(['project:id,title', 'comments:id,body', 'tags:id,name'])->get();

        return [
            'tasks' => $tasks,
        ];
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'title' => ['required', 'min:5'],
            'description' => ['required', 'string', 'min:10'],
            'status' => ['sometimes', 'string', 'in:done,archived,in_progress,draft'],
            'assignee_id' => ['sometimes', 'exists:users,id'],
            'project_id' => ['required', 'integer', Rule::exists('project_user', 'project_id')->where(function ($query) use ($user) {
                // Must be the one who created it
                return $query->where('user_id', $user->id)
                    ->where('role', 'admin');
            })],
        ]);

        $task = $user->tasks()->create($validated);

        if ($request->has('tags')) {
            $tagIds = [];
            foreach ($request->input('tags') as $tagName) {
                $tag = Tag::firstOrCreate(['name' => strtolower($tagName)]);
                $tagIds[] = $tag->id;
            }
            $task->tags()->attach($tagIds);
        }

        $task->load(['comments', 'tags']);

        return response()->json([
            'task' => $task,
        ], Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, Task $task)
    {
        $user = $request->user();

        $isMemeber = $user->projects()->where('project_id', $task->project_id)->exists();

        if (! $isMemeber) {
            return response()->json([
                'message' => 'Resource not found',
            ], Response::HTTP_NOT_FOUND);
        }

        return response()->json([
            'task' => $task,
        ], Response::HTTP_OK);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Task $task)
    {

        $user = $request->user();

        if ($task->author_id !== $user->id && $task->assignee_id !== $user->id) {
            return response()->json([
                'message' => 'Resource not found',
            ], Response::HTTP_NOT_FOUND);
        }

        if ($task->status === TaskStatus::ARCHIVED) {
            if ($request->input('status') !== 'in_progress') {
                return response()->json([
                    'message' => 'Archived tasks cannot be edited.',
                ], Response::HTTP_UNPROCESSABLE_ENTITY);
            }
        }

        if ($request->input('status') === 'done') {
            if (! $task->comments()->exists()) {
                return response()->json(['message' => 'Cannot mark the task done without any comments.']);
            }
        }

        $validated = $request->validate([
            'title' => ['sometimes', 'required', 'string', 'min:5'],
            'description' => ['sometimes', 'nullable', 'min:10', 'string'],
            'status' => ['sometimes', 'string', 'in:done,archived,in_progress,draft'],
        ]);

        if ($request->has('tags')) {
            $tagIds = [];
            foreach ($request->input('tags') as $tagName) {
                $tag = Tag::firstOrCreate(['name' => $tagName]);
                $tagIds[] = $tag;
            }
            $task->tags()->sync($tagIds);
        }

        if (! empty($validated)) {
            $task->update($validated);
        }

        return response()->json(['message' => 'Task updated successfully'], Response::HTTP_OK);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Task $task)
    {
        $user = $request->user();

        if ($task->author_id != $user->id) {
            return response()->json([
                'message' => 'Resource not found',
            ], Response::HTTP_NOT_FOUND);
        }

        $task->delete();

        return response(status: Response::HTTP_NO_CONTENT);
    }
}
