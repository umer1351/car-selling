<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DealerDashboardController extends Controller
{
    public function __construct(
        private readonly DashboardService $dashboard
    ) {}

    public function __invoke(Request $request): View
    {
        abort_unless($request->user()->isDealer(), 403);

        return view('dashboard.dealer', $this->dashboard->dealerSummary($request->user()));
    }
}