<?php

namespace App\Http\Controllers\Admin;

use App\Enums\BookingStatus;
use App\Enums\RefundStatus;
use App\Enums\VenueStatus;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Refund;
use App\Models\User;
use App\Models\Venue;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $completedRevenue = (int) Booking::query()
            ->where('status', BookingStatus::Completed)
            ->where('source', 'online')
            ->sum('total_price');

        $commission = (int) round($completedRevenue * (float) config('platform.commission_percent') / 100);

        return view('admin.dashboard', [
            'stats' => [
                'venues' => Venue::query()->count(),
                'pending_venues' => Venue::query()->where('status', VenueStatus::PendingApproval)->count(),
                'users' => User::query()->where('role', '!=', 'admin')->count(),
                'bookings_today' => Booking::query()->whereDate('start_at', today())->count(),
                'revenue' => $completedRevenue,
                'commission' => $commission,
                'failed_refunds' => Refund::query()->where('status', RefundStatus::Failed)->count(),
            ],
            'pendingVenues' => Venue::query()
                ->where('status', VenueStatus::PendingApproval)
                ->with(['owner', 'city.province'])
                ->latest()
                ->limit(6)
                ->get(),
            'recentBookings' => Booking::query()
                ->with(['field.venue', 'user'])
                ->latest()
                ->limit(8)
                ->get(),
            'failedRefunds' => Refund::query()
                ->where('status', RefundStatus::Failed)
                ->with(['booking.user', 'booking.field.venue'])
                ->latest()
                ->limit(5)
                ->get(),
        ]);
    }
}
