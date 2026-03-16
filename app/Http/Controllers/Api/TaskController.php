<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Resources\TaskResource;
use App\Services\TaskService;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function __construct(
        protected TaskService $taskService
    ) {}

    public function index(Request $request)
    {
        $filters = $request->only(['status', 'priority', 'assigned_to', 'per_page']);

        // Security: Non-admins can only see their own tasks
        if (! $request->user()->isAdmin()) {
            $filters['assigned_to'] = $request->user()->id;
        }

        $tasks = $this->taskService->getAllTasks($filters);

        return TaskResource::collection($tasks);
    }

    public function store(StoreTaskRequest $request)
    {
        $data = $request->validated();
        if (! $request->user()->isAdmin()) {
            $data['assigned_to'] = $request->user()->id;
        }

        $task = $this->taskService->createTask($data);

        return new TaskResource($task);
    }

    public function show(Request $request, int $id)
    {
        $task = $this->taskService->getTask($id);
        $this->authorize('view', $task);

        return new TaskResource($task);
    }

    public function update(UpdateTaskRequest $request, int $id)
    {
        $task = $this->taskService->getTask($id);
        $this->authorize('update', $task);

        $data = $request->validated();
        if (! $request->user()->isAdmin()) {
            unset($data['assigned_to']);
        }

        $updatedTask = $this->taskService->updateTask($id, $data);

        return new TaskResource($updatedTask);
    }

    public function updateStatus(Request $request, int $id)
    {
        $task = $this->taskService->getTask($id);
        $this->authorize('update', $task);

        $request->validate([
            'status' => ['required', \Illuminate\Validation\Rule::in(array_column(\App\Enums\TaskStatus::cases(), 'value'))]
        ]);

        $updatedTask = $this->taskService->updateStatus($id, $request->status);

        return new TaskResource($updatedTask);
    }

    public function getAiSummary(Request $request, int $id)
    {
        $task = $this->taskService->getTask($id);
        $this->authorize('view', $task);

        return response()->json([
            'ai_summary' => $task->ai_summary,
            'ai_priority' => $task->ai_priority instanceof \BackedEnum ? $task->ai_priority->value : $task->ai_priority,
        ]);
    }

    public function destroy(Request $request, int $id)
    {
        $task = $this->taskService->getTask($id);
        $this->authorize('delete', $task);

        $this->taskService->deleteTask($id);

        return response()->json(['message' => 'Task deleted.']);
    }
}
