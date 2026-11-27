<?php

namespace App\Http\Controllers\Owner;

use App\Enums\BookingStatus;
use App\Enums\PaymentType;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Field;
use App\Services\OwnerEarningsService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request, OwnerEarningsService $earnings): View
    {
        $owner = $request->user();

        $todayBookings = Booking::query()
            ->forOwner($owner)
            ->with(['field.venue', 'user'])
            ->whereDate('start_at', today())
            ->orderBy('start_at')
            ->get();

        $upcoming = Booking::query()
            ->forOwner($owner)
            ->with(['field.venue', 'user'])
            ->whereIn('status', [BookingStatus::PendingPayment, BookingStatus::Confirmed])
            ->where('start_at', '>=', now())
            ->orderBy('start_at')
            ->limit(8)
            ->get();

        return view('owner.dashboard', [
            'stats' => [
                'venues' => $owner->venues()->count(),
                'fields' => Field::query()->whereHas('venue', fn ($query) => $query->where('owner_id', $owner->id))->where('is_active', true)->count(),
                'today' => $todayBookings->count(),
                'balance' => $earnings->summary($owner)['balance'],
            ],
            'todayBookings' => $todayBookings,
            'upcoming' => $upcoming,
            'pendingVenues' => $owner->venues()->where('status', 'pending_approval')->count(),
            'pendingSettlements' => Booking::query()
                ->forOwner($owner)
                ->where('status', BookingStatus::Confirmed)
                ->where('payment_type', PaymentType::Dp)
                ->whereColumn('paid_amount', '<', 'total_price')
                ->count(),
        ]);
    }
}
