<?php

namespace App\Http\Controllers\Owner;

use App\Enums\BookingSource;
use App\Enums\BookingStatus;
use App\Enums\VenueStatus;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Field;
use App\Services\CancelBookingAction;
use App\Services\CreateOfflineBookingAction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(Request $request): View
    {
        $filters = [
            'status' => $request->string('status')->toString(),
            'source' => $request->string('source')->toString(),
            'date' => $request->string('date')->toString(),
            'venue_id' => $request->integer('venue_id') ?: null,
        ];

        $query = Booking::query()
            ->forOwner($request->user())
            ->with(['field.venue', 'user', 'payments'])
            ->latest('start_at');

        if ($filters['status'] !== '') {
            $query->where('status', $filters['status']);
        }

        if ($filters['source'] !== '') {
            $query->where('source', $filters['source']);
        }

        if ($filters['date'] !== '') {
            $query->whereDate('start_at', $filters['date']);
        }

        if ($filters['venue_id'] !== null) {
            $query->whereHas('field', fn ($fieldQuery) => $fieldQuery->where('venue_id', $filters['venue_id']));
        }

        return view('owner.bookings.index', [
            'bookings' => $query->paginate(12)->withQueryString(),
            'filters' => $filters,
            'statuses' => BookingStatus::cases(),
            'sources' => BookingSource::cases(),
            'venues' => $request->user()->venues()->orderBy('name')->get(),
        ]);
    }

    public function create(Request $request): View
    {
        return view('owner.bookings.create', [
            'venues' => $request->user()
                ->venues()
                ->where('status', VenueStatus::Published)
                ->with(['activeFields.sport'])
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function store(Request $request, CreateOfflineBookingAction $createOfflineBooking): RedirectResponse
    {
        $validated = $request->validate([
            'field_id' => ['required', 'integer', 'exists:fields,id'],
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_phone' => ['nullable', 'string', 'max:20'],
            'notes' => ['nullable', 'string', 'max:500'],
            'start_at' => ['required', 'date_format:Y-m-d'],
            'start_time' => ['required', 'date_format:H:i'],
            'duration_hours' => ['required', 'integer', 'min:1', 'max:12'],
        ]);

        $field = Field::query()->with('venue')->findOrFail($validated['field_id']);
        $start = Carbon::createFromFormat('Y-m-d H:i', $validated['start_at'].' '.$validated['start_time']);

        $booking = $createOfflineBooking->handle($request->user(), $field, [
            'customer_name' => $validated['customer_name'],
            'customer_phone' => $validated['customer_phone'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'start_at' => $start,
            'duration_hours' => (int) $validated['duration_hours'],
        ]);

        return redirect()
            ->route('owner.bookings.show', $booking)
            ->with('status', 'Booking offline berhasil dibuat.');
    }

    public function show(Booking $booking): View
    {
        Gate::authorize('view', $booking);

        $booking->load(['field.venue', 'user', 'payments', 'refunds', 'review']);

        return view('owner.bookings.show', [
            'booking' => $booking,
            'canCancel' => $booking->canBeCancelledByOwner(),
        ]);
    }

    public function cancel(Request $request, Booking $booking, CancelBookingAction $cancelBooking): RedirectResponse
    {
        Gate::authorize('view', $booking);

        $validated = $request->validate([
            'reason' => ['required', 'string', 'max:500'],
        ]);

        $cancelBooking->byOwner($booking, $request->user(), $validated['reason']);

        return back()->with('status', 'Booking dibatalkan dengan refund 100% untuk pengguna.');
    }
}
