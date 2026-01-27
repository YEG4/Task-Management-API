<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $projects = $user->projects()->get();

        return [
            'projects' => $projects,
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
            'description' => ['nullable', 'min:10'],
        ]);

        $project = Project::create($validated);
        $project->members()->attach($user->id, ['role' => 'admin']);

        return response()->json([
            'project' => $project,
        ], Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, Project $project)
    {
        if (! $project->members()->where('user_id', $request->user()->id)->exists()) {
            return response()->json([
                'message' => 'Resource not found',
            ], Response::HTTP_NOT_FOUND);
        }

        return response()->json([
            'project' => $project,
        ], Response::HTTP_OK);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Project $project)
    {

        $user = $request->user();

        if (! $project->members()->where('user_id', $user->id)->exists()) {
            return response()->json([
                'message' => 'Resource not found',
            ], Response::HTTP_NOT_FOUND);
        }

        $validated = $request->validate([
            'title' => ['sometimes', 'required', 'string', 'min:5'],
            'description' => ['sometimes', 'nullable', 'min:10', 'string'],
        ]);

        if (! empty($validated)) {
            $project->update($validated);
        }

        return response(status: Response::HTTP_OK);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Project $project)
    {
        $user = $request->user();

        if (! $project->members()->where('user_id', $user->id)->exists()) {
            return response()->json([
                'message' => 'Resource not found',
            ], Response::HTTP_NOT_FOUND);
        }

        $project->delete();

        return response(status: Response::HTTP_NO_CONTENT);
    }
}
