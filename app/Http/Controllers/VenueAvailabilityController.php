<?php

namespace App\Http\Controllers;

use App\Models\Field;
use App\Services\BookingAvailabilityService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class VenueAvailabilityController extends Controller
{
    public function show(Request $request, BookingAvailabilityService $availability): JsonResponse
    {
        $validated = $request->validate([
            'field_id' => ['required', 'integer', 'exists:fields,id'],
            'date' => ['required', 'date'],
        ]);

        $field = Field::query()->with('venue')->findOrFail($validated['field_id']);
        $user = $request->user();
        $canPreview = $user !== null && ($user->isAdmin() || $field->venue->owner_id === $user->id);

        if (! $field->venue->isPublished() && ! $canPreview) {
            abort(404);
        }

        $date = Carbon::parse($validated['date'])->startOfDay();
        $slots = $availability->availableSlots($field, $date);

        return response()->json([
            'field' => [
                'id' => $field->id,
                'name' => $field->name,
                'price_per_hour' => $field->price_per_hour,
            ],
            'date' => $date->toDateString(),
            'slots' => array_map(fn (array $slot) => [
                'start' => $slot['start']->toIso8601String(),
                'end' => $slot['end']->toIso8601String(),
                'label' => $slot['start']->format('H:i').' - '.$slot['end']->format('H:i'),
                'available' => $slot['available'],
            ], $slots),
        ]);
    }
}
