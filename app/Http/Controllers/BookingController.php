<?php

namespace App\Http\Controllers;

use App\Enums\BookingStatus;
use App\Enums\PaymentType;
use App\Models\Booking;
use App\Models\Field;
use App\Services\CreateBookingAction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function store(Request $request, CreateBookingAction $createBooking): RedirectResponse
    {
        $validated = $request->validate([
            'field_id' => ['required', 'integer', 'exists:fields,id'],
            'date' => ['required', 'date'],
            'start_time' => ['required', 'date_format:H:i'],
            'duration_hours' => ['required', 'integer', 'min:1', 'max:12'],
            'payment_type' => ['required', 'in:dp,full'],
            'terms' => ['accepted'],
        ]);

        $field = Field::query()->with('venue')->findOrFail($validated['field_id']);
        $start = Carbon::parse($validated['date'].' '.$validated['start_time']);

        $booking = $createBooking->handle(
            $request->user(),
            $field,
            $start,
            (int) $validated['duration_hours'],
            PaymentType::from($validated['payment_type']),
            true,
        );

        return redirect()
            ->route('payments.create', $booking)
            ->with('status', 'Slot berhasil ditahan selama 5 menit. Selesaikan pembayaran.');
    }

    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();

        $query = Booking::query()
            ->forUser($request->user())
            ->with(['field.venue', 'field.sport', 'payments', 'review'])
            ->latest('start_at');

        if ($status !== '' && in_array($status, array_column(BookingStatus::cases(), 'value'), true)) {
            $query->where('status', $status);
        }

        return view('bookings.index', [
            'bookings' => $query->paginate(10)->withQueryString(),
            'status' => $status,
            'statuses' => BookingStatus::cases(),
        ]);
    }

    public function show(Booking $booking): View
    {
        $this->authorize('view', $booking);

        $booking->load([
            'field.venue.city',
            'field.sport',
            'payments',
            'refunds',
            'review',
            'user',
        ]);

        return view('bookings.show', [
            'booking' => $booking,
            'canPay' => $booking->isPendingPayment() && $booking->expires_at?->isFuture(),
            'canSettle' => $booking->isConfirmed()
                && $booking->payment_type === PaymentType::Dp
                && ! $booking->isFullyPaid()
                && now()->lessThan($booking->settlementDeadline()),
            'canCancel' => $booking->canBeCancelledByUser(),
            'canReview' => $booking->user_id === request()->user()?->id
                && $booking->isOnline()
                && $booking->isCompleted()
                && ! $booking->hasReview(),
        ]);
    }
}
