<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\TaskResource;
use Application\Task\Commands\TaskCommandHandler;
use Domain\Task\Enums\TaskStatus;
use Domain\Task\Repositories\TaskRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function __construct(
        private readonly TaskCommandHandler $handler,
        private readonly TaskRepositoryInterface $tasks,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $page = (int) $request->get('page', 1);
        $perPage = (int) $request->get('per_page', 15);
        $filters = $request->only(['project_id', 'status', 'assignee_id', 'priority', 'sort', 'direction']);
        $items = $this->tasks->paginate($page, $perPage, $filters);
        $total = $this->tasks->count($filters);
        return response()->json(['data' => TaskResource::collection($items), 'meta' => ['total' => $total, 'page' => $page, 'per_page' => $perPage]]);
    }

    public function show(int $id): JsonResponse
    {
        $task = $this->tasks->findById($id);
        if (!$task) return response()->json(['error' => 'Task not found'], 404);
        $subtasks = $this->tasks->findSubtasks($id);
        return response()->json(['data' => new TaskResource($task), 'subtasks' => TaskResource::collection($subtasks)]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'project_id' => 'required|integer|exists:projects,id', 'title' => 'required|string|max:255',
            'priority' => 'sometimes|string|in:low,medium,high,critical',
            'assignee_id' => 'sometimes|integer|exists:users,id',
            'parent_task_id' => 'sometimes|integer|exists:tasks,id',
            'description' => 'sometimes|string', 'due_date' => 'sometimes|date',
            'estimated_minutes' => 'sometimes|integer|min:1',
        ]);
        $task = $this->handler->create($data);
        return response()->json(['data' => new TaskResource($task)], 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $data = $request->validate([
            'title' => 'sometimes|string|max:255', 'priority' => 'sometimes|string|in:low,medium,high,critical',
            'assignee_id' => 'sometimes|integer|exists:users,id', 'description' => 'sometimes|string',
            'due_date' => 'sometimes|date', 'estimated_minutes' => 'sometimes|integer|min:1',
        ]);
        $task = $this->handler->update($id, $data);
        return response()->json(['data' => new TaskResource($task)]);
    }

    public function transition(Request $request, int $id): JsonResponse
    {
        $request->validate(['status' => 'required|string|in:pending,in_progress,completed,blocked']);
        $task = $this->handler->transition($id, TaskStatus::from($request->input('status')));
        return response()->json(['data' => new TaskResource($task)]);
    }

    public function destroy(int $id): JsonResponse
    {
        $this->handler->delete($id);
        return response()->json(null, 204);
    }
}
