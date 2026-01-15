<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\TimeEntryResource;
use Application\Project\Queries\ProjectReportHandler;
use Application\TimeEntry\Commands\TimeEntryCommandHandler;
use Domain\TimeEntry\Repositories\TimeEntryRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TimeEntryController extends Controller
{
    public function __construct(
        private readonly TimeEntryCommandHandler $handler,
        private readonly TimeEntryRepositoryInterface $entries,
        private readonly ProjectReportHandler $reports,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $page = (int) $request->get('page', 1);
        $perPage = (int) $request->get('per_page', 15);
        $filters = $request->only(['user_id', 'project_id', 'approval_status', 'from', 'to']);
        $items = $this->entries->paginate($page, $perPage, $filters);
        $total = $this->entries->count($filters);
        return response()->json(['data' => TimeEntryResource::collection($items), 'meta' => ['total' => $total, 'page' => $page, 'per_page' => $perPage]]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'project_id' => 'required|integer|exists:projects,id',
            'task_id' => 'sometimes|integer|exists:tasks,id',
            'hours' => 'required|numeric|min:0.25|max:12',
            'date' => 'required|date|before_or_equal:today',
            'description' => 'sometimes|string|max:500',
            'timezone' => 'sometimes|string|timezone',
        ]);
        $data['user_id'] = auth('api')->id();
        $entry = $this->handler->log($data);
        return response()->json(['data' => new TimeEntryResource($entry)], 201);
    }

    public function approve(int $id): JsonResponse
    {
        $entry = $this->handler->approve($id, auth('api')->id());
        return response()->json(['data' => new TimeEntryResource($entry)]);
    }

    public function reject(int $id): JsonResponse
    {
        $entry = $this->handler->reject($id, auth('api')->id());
        return response()->json(['data' => new TimeEntryResource($entry)]);
    }

    public function destroy(int $id): JsonResponse
    {
        $this->handler->delete($id);
        return response()->json(null, 204);
    }

    public function userReport(Request $request): JsonResponse
    {
        $request->validate(['from' => 'required|date', 'to' => 'required|date|after_or_equal:from']);
        $userId = $request->get('user_id', auth('api')->id());
        return response()->json(['data' => $this->reports->userReport($userId, $request->from, $request->to)]);
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $filters = $request->only(['user_id', 'project_id', 'from', 'to']);
        $entries = $this->entries->paginate(1, 10000, $filters);

        return response()->streamDownload(function () use ($entries) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Date', 'User ID', 'Project ID', 'Task ID', 'Hours', 'Status', 'Description']);
            foreach ($entries as $entry) {
                fputcsv($handle, [
                    $entry->date->format('Y-m-d'), $entry->userId, $entry->projectId,
                    $entry->taskId, $entry->duration->hours(), $entry->approvalStatus->value, $entry->description,
                ]);
            }
            fclose($handle);
        }, 'time_entries.csv', ['Content-Type' => 'text/csv']);
    }
}
