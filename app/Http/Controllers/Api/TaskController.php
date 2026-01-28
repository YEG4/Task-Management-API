<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Task;
use App\Services\TaskService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class TaskController extends Controller
{
    public function __construct(protected TaskService $taskService) {}

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $tasks = $this->taskService->getUserTasks($user);

        return [
            'tasks' => $tasks,
        ];
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTaskRequest $request)
    {
        $user = $request->user();

        $attributes = $request->validated();

        $task = $this->taskService->createTaskWithTags($request, $user, $attributes);

        return response()->json([
            'task' => $task,
        ], Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, Task $task)
    {
        Gate::authorize('view', $task);

        return response()->json([
            'task' => $task,
        ], Response::HTTP_OK);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTaskRequest $request, Task $task)
    {
        $attributes = $request->validated();

        $this->taskService->updateTaskWithTags($request, $task, $attributes);

        return response()->json(['message' => 'Task updated successfully'], Response::HTTP_OK);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Task $task)
    {
        Gate::authorize('delete', $task);

        $this->taskService->deleteTask($task);

        return response(status: Response::HTTP_NO_CONTENT);
    }
}
