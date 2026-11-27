<?php

namespace App\Http\Controllers\Admin;

use App\Enums\BookingSource;
use App\Enums\BookingStatus;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Services\AuditLogger;
use App\Services\CancelBookingAction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(Request $request): View
    {
        $filters = [
            'status' => $request->string('status')->toString(),
            'source' => $request->string('source')->toString(),
            'q' => $request->string('q')->toString(),
        ];

        $query = Booking::query()
            ->with(['field.venue', 'user'])
            ->latest('start_at');

        if ($filters['status'] !== '') {
            $query->where('status', $filters['status']);
        }

        if ($filters['source'] !== '') {
            $query->where('source', $filters['source']);
        }

        if ($filters['q'] !== '') {
            $query->where(function ($builder) use ($filters): void {
                $builder->where('code', 'like', '%'.$filters['q'].'%')
                    ->orWhere('customer_name', 'like', '%'.$filters['q'].'%');
            });
        }

        return view('admin.bookings.index', [
            'bookings' => $query->paginate(15)->withQueryString(),
            'filters' => $filters,
            'statuses' => BookingStatus::cases(),
            'sources' => BookingSource::cases(),
        ]);
    }

    public function show(Booking $booking): View
    {
        $booking->load(['field.venue.owner', 'user', 'payments', 'refunds', 'review']);

        return view('admin.bookings.show', [
            'booking' => $booking,
        ]);
    }

    public function cancel(
        Request $request,
        Booking $booking,
        CancelBookingAction $cancelBooking,
        AuditLogger $audit,
    ): RedirectResponse {
        $validated = $request->validate([
            'reason' => ['required', 'string', 'max:1000'],
        ]);

        $cancelBooking->byAdmin($booking, $validated['reason']);
        $audit->log($request->user(), 'booking.cancelled', $booking, $validated['reason']);

        return back()->with('status', 'Booking dibatalkan oleh Admin dengan refund 100%.');
    }
}
