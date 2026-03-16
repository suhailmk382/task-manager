<?php

namespace App\Repositories\Eloquent;

use App\Models\Task;
use App\Repositories\Contracts\TaskRepositoryInterface;
use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use Illuminate\Database\Eloquent\Builder;

class TaskRepository implements TaskRepositoryInterface
{
    public function all(array $filters = [])
    {
        $query = Task::query();

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['priority'])) {
            $query->where('priority', $filters['priority']);
        }

        if (isset($filters['assigned_to'])) {
            $query->where('assigned_to', $filters['assigned_to']);
        }

        if (!empty($filters['search'])) {
            $query->where(function(Builder $q) use ($filters) {
                $q->where('title', 'like', '%' . $filters['search'] . '%')
                  ->orWhere('description', 'like', '%' . $filters['search'] . '%');
            });
        }

        return $query->latest()->paginate($filters['per_page'] ?? 15);
    }

    public function find(int $id)
    {
        return Task::findOrFail($id);
    }

    public function create(array $data)
    {
        return Task::create($data);
    }

    public function update(int $id, array $data)
    {
        $task = $this->find($id);
        $task->update($data);
        return $task;
    }

    public function delete(int $id)
    {
        $task = $this->find($id);
        return $task->delete();
    }

    public function getDashboardStats(?int $userId = null)
    {
        $query = Task::query();

        if ($userId) {
            $query->where('assigned_to', $userId);
        }

        $totalTasks = $query->count();
        $completedTasks = (clone $query)->where('status', TaskStatus::COMPLETED->value)->count();
        $inProgressTasks = (clone $query)->where('status', TaskStatus::IN_PROGRESS->value)->count();
        $pendingTasks = (clone $query)->where('status', TaskStatus::PENDING->value)->count();
        $highPriorityTasks = (clone $query)->where('priority', TaskPriority::HIGH->value)->count();

        $monthlyData = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $monthName = $month->format('M');
            
            $monthlyData[$monthName] = (clone $query)
                ->where('status', TaskStatus::COMPLETED->value)
                ->whereMonth('created_at', $month->month)
                ->whereYear('created_at', $month->year)
                ->count();
        }

        return [
            'total_tasks' => $totalTasks,
            'completed_tasks' => $completedTasks,
            'in_progress_tasks' => $inProgressTasks,
            'pending_tasks' => $pendingTasks,
            'high_priority_tasks' => $highPriorityTasks,
            'monthly_completion' => [
                'labels' => array_keys($monthlyData),
                'data' => array_values($monthlyData),
            ]
        ];
    }
}
