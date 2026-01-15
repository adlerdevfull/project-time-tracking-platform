<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProjectResource;
use Application\Project\Commands\ProjectCommandHandler;
use Application\Project\Queries\ProjectReportHandler;
use Domain\Project\Enums\ProjectStatus;
use Domain\Project\Repositories\ProjectRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function __construct(
        private readonly ProjectCommandHandler $handler,
        private readonly ProjectReportHandler $reports,
        private readonly ProjectRepositoryInterface $projects,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $page = (int) $request->get('page', 1);
        $perPage = (int) $request->get('per_page', 15);
        $filters = $request->only(['status', 'client', 'sort', 'direction']);
        $items = $this->projects->paginate($page, $perPage, $filters);
        $total = $this->projects->count($filters);
        return response()->json(['data' => ProjectResource::collection($items), 'meta' => ['total' => $total, 'page' => $page, 'per_page' => $perPage]]);
    }

    public function show(int $id): JsonResponse
    {
        $project = $this->projects->findById($id);
        if (!$project) return response()->json(['error' => 'Project not found'], 404);
        return response()->json(['data' => new ProjectResource($project)]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:255', 'client' => 'required|string|max:255',
            'description' => 'sometimes|string', 'budget_cents' => 'sometimes|integer|min:0',
            'hourly_rate_cents' => 'sometimes|integer|min:0', 'deadline' => 'sometimes|date',
        ]);
        $project = $this->handler->create($data);
        return response()->json(['data' => new ProjectResource($project)], 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $data = $request->validate([
            'name' => 'sometimes|string|max:255', 'client' => 'sometimes|string|max:255',
            'description' => 'sometimes|string', 'budget_cents' => 'sometimes|integer|min:0',
            'hourly_rate_cents' => 'sometimes|integer|min:0', 'deadline' => 'sometimes|date',
        ]);
        $project = $this->handler->update($id, $data);
        return response()->json(['data' => new ProjectResource($project)]);
    }

    public function transition(Request $request, int $id): JsonResponse
    {
        $request->validate(['status' => 'required|string']);
        $project = $this->handler->transition($id, ProjectStatus::from($request->input('status')));
        return response()->json(['data' => new ProjectResource($project)]);
    }

    public function addMember(Request $request, int $id): JsonResponse
    {
        $request->validate(['user_id' => 'required|integer|exists:users,id', 'role' => 'sometimes|string']);
        $this->handler->addMember($id, $request->input('user_id'), $request->input('role', 'member'));
        return response()->json(['message' => 'Member added']);
    }

    public function removeMember(Request $request, int $id): JsonResponse
    {
        $request->validate(['user_id' => 'required|integer']);
        $this->handler->removeMember($id, $request->input('user_id'));
        return response()->json(null, 204);
    }

    public function dashboard(int $id): JsonResponse
    {
        return response()->json(['data' => $this->reports->dashboard($id)]);
    }
}
