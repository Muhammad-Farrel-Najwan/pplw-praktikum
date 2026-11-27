<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Field;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class CalendarController extends Controller
{
    public function index(Request $request): View
    {
        $owner = $request->user();

        $weekStart = Carbon::parse(
            $request->string('week', now()->startOfWeek()->toDateString())->toString()
        )->startOfWeek();

        $weekEnd = $weekStart->copy()->endOfWeek();

        $fields = Field::query()
            ->whereHas('venue', fn ($query) => $query->where('owner_id', $owner->id))
            ->with('venue')
            ->orderBy('venue_id')
            ->orderBy('name')
            ->get();

        $bookings = Booking::query()
            ->forOwner($owner)
            ->whereBetween('start_at', [$weekStart, $weekEnd])
            ->with(['field', 'user'])
            ->orderBy('start_at')
            ->get();

        return view('owner.calendar.index', [
            'fields' => $fields,
            'bookings' => $bookings,
            'weekStart' => $weekStart,
            'weekEnd' => $weekEnd,
        ]);
    }
}
