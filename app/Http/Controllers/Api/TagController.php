<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Tag;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class TagController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json([
            'tags' => Tag::all(),
        ], Response::HTTP_OK);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Task $task, Tag $tag)
    {
        $user = $request->user();

        $isMemeber = $user->projects()->where('project_id', $task->project_id)->exists();

        if (! $isMemeber) {
            return response()->json([
                'message' => 'Resource not found',
            ], Response::HTTP_NOT_FOUND);
        }

        $task->tags()->detach($tag);

        return response()->json(status: Response::HTTP_NO_CONTENT);
    }
}
