<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\DashboardService;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function __construct(
        private readonly DashboardService $dashboard
    ) {}

    public function __invoke(): View
    {
        $this->authorize('viewAny', \App\Models\DealerProfile::class);

        return view('admin.dashboard', $this->dashboard->adminSummary());
    }
}