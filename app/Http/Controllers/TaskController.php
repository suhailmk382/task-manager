<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Resources\TaskResource;
use App\Services\TaskService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TaskController extends Controller
{
    public function __construct(
        protected \App\Services\TaskService $taskService,
        protected \App\Repositories\Contracts\UserRepositoryInterface $userRepository
    ) {}

    public function index(Request $request)
    {
        $filters = $request->only(['status', 'priority', 'assigned_to', 'per_page', 'search']);

        // Security: Non-admins can only see their own tasks
        if (! $request->user()->isAdmin()) {
            $filters['assigned_to'] = $request->user()->id;
        }

        $tasks = $this->taskService->getAllTasks($filters);

        return Inertia::render('Tasks/Index', [
            'tasks' => TaskResource::collection($tasks),
            'filters' => $filters,
        ]);
    }

    public function create()
    {
        return Inertia::render('Tasks/Create', [
            'users' => $this->userRepository->getActivePersonnel(),
        ]);
    }

    public function store(StoreTaskRequest $request)
    {
        $data = $request->validated();
        if (! $request->user()->isAdmin()) {
            $data['assigned_to'] = $request->user()->id;
        }

        $this->taskService->createTask($data);

        return redirect()->route('tasks.index')->with('success', 'Task created successfully.');
    }

    public function show(Request $request, int $id)
    {
        $task = $this->taskService->getTask($id);
        $this->authorize('view', $task);

        return Inertia::render('Tasks/Show', [
            'task' => new TaskResource($task),
        ]);
    }

    public function edit(int $id)
    {
        $task = $this->taskService->getTask($id);
        $this->authorize('update', $task);

        return Inertia::render('Tasks/Edit', [
            'task' => new TaskResource($task),
            'users' => $this->userRepository->getActivePersonnel(),
        ]);
    }

    public function update(UpdateTaskRequest $request, int $id)
    {
        $task = $this->taskService->getTask($id);
        $this->authorize('update', $task);

        $data = $request->validated();
        if (! $request->user()->isAdmin()) {
            unset($data['assigned_to']); 
        }

        $this->taskService->updateTask($id, $data);

        return redirect()->route('tasks.index')->with('success', 'Task updated successfully.');
    }

    public function updateStatus(Request $request, int $id)
    {
        $task = $this->taskService->getTask($id);
        $this->authorize('update', $task);

        $request->validate([
            'status' => ['required', \Illuminate\Validation\Rule::in(array_column(\App\Enums\TaskStatus::cases(), 'value'))]
        ]);

        $this->taskService->updateStatus($id, $request->status);

        return back()->with('success', 'Task status updated.');
    }

    public function getAiSummary(Request $request, int $id)
    {
        $task = $this->taskService->getTask($id);
        $this->authorize('view', $task);

        // Re-analyze and persist the task
        $updatedTask = $this->taskService->updateTask($id, [
            'analyze_ai' => true
        ]);

        return response()->json([
            'ai_summary' => $updatedTask->ai_summary,
            'ai_priority' => $updatedTask->ai_priority instanceof \BackedEnum ? $updatedTask->ai_priority->value : $updatedTask->ai_priority,
        ]);
    }

    public function destroy(Request $request, int $id)
    {
        $task = $this->taskService->getTask($id);
        $this->authorize('delete', $task);

        $this->taskService->deleteTask($id);

        return redirect()->route('tasks.index')->with('success', 'Task deleted successfully.');
    }
}
