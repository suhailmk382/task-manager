<?php

namespace App\Services;

use App\Repositories\Contracts\TaskRepositoryInterface;
use Illuminate\Support\Facades\DB;

class TaskService
{
    public function __construct(
        protected TaskRepositoryInterface $taskRepository,
        protected AIService $aiService
    ) {}

    public function getAllTasks(array $filters = [])
    {
        return $this->taskRepository->all($filters);
    }

    public function getTask(int $id)
    {
        return $this->taskRepository->find($id);
    }

    public function createTask(array $data)
    {
        return DB::transaction(function () use ($data) {
            // Create task in Repository first
            $task = $this->taskRepository->create($data);
            
            // Dispatch AI Analysis to background
            \App\Jobs\AnalyzeTaskAI::dispatch($task);

            return $task;
        });
    }

    public function updateTask(int $id, array $data)
    {
        return DB::transaction(function () use ($id, $data) {
            $task = $this->taskRepository->find($id);
            $isExplicitRefresh = !empty($data['analyze_ai']);

            // Case 1: Explicit Sync Refresh (from "Refresh AI Summary" button)
            if ($isExplicitRefresh) {
                $titleToAnalyze = $data['title'] ?? $task->title;
                $descToAnalyze = $data['description'] ?? $task->description;
                
                $context = [
                    'priority' => $data['priority'] ?? $task->priority,
                    'status' => $data['status'] ?? $task->status,
                    'due_date' => $data['due_date'] ?? $task->due_date,
                ];

                $aiData = $this->aiService->analyzeTask($titleToAnalyze, $descToAnalyze, $context);
             
                $data['ai_summary'] = $aiData['ai_summary'];
                $data['ai_priority'] = $aiData['ai_priority'];
                
                unset($data['analyze_ai']);
                
                return $this->taskRepository->update($id, $data);
            }

            // Case 2: Standard Update
            $updatedTask = $this->taskRepository->update($id, $data);
            
            // If content changed, re-analyze in background
            if (isset($data['title']) || isset($data['description'])) {
                \App\Jobs\AnalyzeTaskAI::dispatch($updatedTask);
            }

            return $updatedTask;
        });
    }

    public function updateStatus(int $id, string $status)
    {
        return $this->taskRepository->update($id, ['status' => $status]);
    }

    public function deleteTask(int $id)
    {
        return $this->taskRepository->delete($id);
    }
}
