<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Services\OwnerEarningsService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EarningsController extends Controller
{
    public function index(Request $request, OwnerEarningsService $earnings): View
    {
        return view('owner.earnings.index', [
            'summary' => $earnings->summary($request->user()),
            'history' => $earnings->history($request->user()),
            'payouts' => $request->user()->payouts()->latest('paid_at')->get(),
            'commissionPercent' => (float) config('platform.commission_percent'),
        ]);
    }
}
