<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class CommentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, Task $task)
    {

        $user = $request->user();

        $isMemeber = $user->projects()->where('project_id', $task->project_id)->exists();

        if (! $isMemeber) {
            return response()->json([
                'message' => 'Resource not found',
            ], Response::HTTP_NOT_FOUND);
        }

        $comments = Comment::where('task_id', $task->id)->get();

        return response()->json(['comments' => $comments], Response::HTTP_OK);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Task $task)
    {
        $user = $request->user();

        $isMemeber = $user->projects()->where('project_id', $task->project_id)->exists();

        if (! $isMemeber) {
            return response()->json([
                'message' => 'Resource not found',
            ], Response::HTTP_NOT_FOUND);
        }

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:500'],
        ]);

        $task->comments()->create([
            ...$validated,
            'user_id' => $user->id,
        ]);

        return response()->json([
            'message' => 'Comment created successfully.',

        ], Response::HTTP_CREATED);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Task $task, Comment $comment)
    {
        $user = $request->user();

        $isMemeber = $user->projects()->where('project_id', $task->project_id)->exists();

        if (! $isMemeber) {
            return response()->json([
                'message' => 'Resource not found',
            ], Response::HTTP_NOT_FOUND);
        }

        if (! $user->comments()->where('user_id', $user->id)->exists()) {

            return response()->json([
                'message' => 'Resource not found',
            ], Response::HTTP_NOT_FOUND);
        }

        $validated = $request->validate([
            'body' => ['sometimes', 'string', 'max:500'],
        ]);

        if (! empty($validated)) {
            $comment->update($validated);
        }

        return response()->json(status: Response::HTTP_OK);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Task $task, Comment $comment)
    {
        $user = $request->user();

        $isMemeber = $user->projects()->where('project_id', $task->project_id)->exists();

        if (! $isMemeber) {
            return response()->json([
                'message' => 'Resource not found',
            ], Response::HTTP_NOT_FOUND);
        }

        if (! $user->comments()->where('user_id', $user->id)->exists()) {

            return response()->json([
                'message' => 'Resource not found',
            ], Response::HTTP_NOT_FOUND);
        }

        return response()->json(status: Response::HTTP_NO_CONTENT);
    }
}
