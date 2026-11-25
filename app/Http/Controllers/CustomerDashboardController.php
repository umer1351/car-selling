<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerDashboardController extends Controller
{
    public function __construct(
        private readonly DashboardService $dashboard
    ) {}

    public function __invoke(Request $request): View
    {
        abort_unless($request->user()->isCustomer(), 403);

        return view('dashboard.customer', $this->dashboard->customerSummary($request->user()));
    }
}