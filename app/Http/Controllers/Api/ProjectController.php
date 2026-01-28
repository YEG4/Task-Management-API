<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use App\Models\Project;
use App\Services\ProjectService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class ProjectController extends Controller
{
    public function __construct(protected ProjectService $projectService) {}

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): array
    {

        $projects = $this->projectService->getUserProjects($request->user());

        return [
            'projects' => $projects,
        ];
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProjectRequest $request): JsonResponse
    {
        $user = $request->user();

        $attributes = $request->validated();

        $project = $this->projectService->createAndAddUsersToProject($user, $attributes);

        return response()->json([
            'project' => $project,
        ], Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, Project $project): JsonResponse
    {
        Gate::authorize('view', $project);

        return response()->json([
            'project' => $project,
        ], Response::HTTP_OK);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProjectRequest $request, Project $project): Response
    {

        $attributes = $request->validated();

        if (! empty($attributes)) {
            $this->projectService->updateProject($project, $attributes);
        }

        return response(status: Response::HTTP_OK);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Project $project): Response
    {
        Gate::authorize('delete', $project);

        $this->projectService->deleteProject($project);

        return response(status: Response::HTTP_NO_CONTENT);
    }
}
