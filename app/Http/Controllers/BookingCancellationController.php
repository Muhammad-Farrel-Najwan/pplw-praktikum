<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Services\CancelBookingAction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BookingCancellationController extends Controller
{
    public function store(Request $request, Booking $booking, CancelBookingAction $cancelBooking): RedirectResponse
    {
        $this->authorize('cancel', $booking);

        $validated = $request->validate([
            'reason' => ['required', 'string', 'max:500'],
        ]);

        $cancelBooking->byUser($booking, $request->user(), $validated['reason']);

        return back()->with('status', 'Booking berhasil dibatalkan. Refund akan diproses sesuai kebijakan.');
    }
}
