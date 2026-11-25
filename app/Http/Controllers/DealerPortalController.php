<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

/**
 * Placeholder for future dealer-only features (bidding, inventory ads).
 */
class DealerPortalController extends Controller
{
    public function index(): View
    {
        return view('dealer.portal.index', [
            'approved' => request()->user()->isApprovedDealer(),
        ]);
    }
}