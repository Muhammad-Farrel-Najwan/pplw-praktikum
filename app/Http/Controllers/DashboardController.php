<?php

namespace App\Http\Controllers;

use App\Enums\BookingStatus;
use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if (! $user->isUser()) {
            return redirect()->to($user->dashboardRoute());
        }

        $upcoming = Booking::query()
            ->forUser($user)
            ->with(['field.venue', 'field.sport'])
            ->whereIn('status', [BookingStatus::PendingPayment, BookingStatus::Confirmed])
            ->orderBy('start_at')
            ->limit(5)
            ->get();

        $history = Booking::query()
            ->forUser($user)
            ->with(['field.venue', 'review'])
            ->whereIn('status', [BookingStatus::Completed, BookingStatus::Cancelled, BookingStatus::Expired])
            ->latest('start_at')
            ->limit(5)
            ->get();

        return view('dashboard', [
            'upcoming' => $upcoming,
            'history' => $history,
            'stats' => [
                'upcoming' => Booking::query()->forUser($user)->whereIn('status', [BookingStatus::PendingPayment, BookingStatus::Confirmed])->count(),
                'completed' => Booking::query()->forUser($user)->where('status', BookingStatus::Completed)->count(),
                'spent' => (int) Booking::query()->forUser($user)->whereIn('status', [BookingStatus::Confirmed, BookingStatus::Completed])->sum('paid_amount'),
            ],
        ]);
    }
}
