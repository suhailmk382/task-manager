<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function __construct(
        protected DashboardService $dashboardService
    ) {}

    public function index(Request $request)
    {
        $userId = ! $request->user()->isAdmin() ? $request->user()->id : null;
        
        $stats = $this->dashboardService->getAnalytics($userId);

        return Inertia::render('Dashboard', [
            'analytics' => $stats
        ]);
    }
}
