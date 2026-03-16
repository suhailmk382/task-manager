<?php

namespace App\Services;

use App\Repositories\Contracts\TaskRepositoryInterface;

class DashboardService
{
    public function __construct(
        protected TaskRepositoryInterface $taskRepository
    ) {}

    public function getAnalytics(?int $userId = null)
    {
        return $this->taskRepository->getDashboardStats($userId);
    }
}
