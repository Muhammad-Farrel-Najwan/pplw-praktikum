<?php

namespace App\Http\Controllers\Owner;

use App\Enums\CancelledBy;
use App\Enums\RefundTrigger;
use App\Http\Controllers\Controller;
use App\Jobs\CancelBookingJob;
use App\Models\Facility;
use App\Models\Field;
use App\Models\Sport;
use App\Models\Venue;
use App\Services\BookingAvailabilityService;
use App\Services\MediaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class FieldController extends Controller
{
    public function create(Venue $venue): View
    {
        Gate::authorize('manageFields', $venue);

        return view('owner.fields.create', [
            'venue' => $venue,
            'sports' => Sport::query()->active()->orderBy('name')->get(),
            'facilities' => Facility::query()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request, Venue $venue, MediaService $media): RedirectResponse
    {
        Gate::authorize('manageFields', $venue);

        $validated = $this->validateField($request);

        $field = $venue->fields()->create([
            'sport_id' => $validated['sport_id'],
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'price_per_hour' => $validated['price_per_hour'],
            'is_active' => true,
        ]);

        $field->facilities()->sync($validated['facilities'] ?? []);

        foreach (range(0, 6) as $day) {
            $field->operatingHours()->create([
                'day_of_week' => $day,
                'open_time' => '08:00',
                'close_time' => '22:00',
                'is_closed' => false,
            ]);
        }

        foreach ($request->file('photos', []) as $photo) {
            $media->storeFieldPhoto($field, $photo);
        }

        return redirect()
            ->route('owner.venues.show', $venue)
            ->with('status', 'Lapangan berhasil ditambahkan. Atur jam operasional jika perlu.');
    }

    public function edit(Venue $venue, Field $field): View
    {
        $this->ensureFieldBelongsToVenue($venue, $field);
        Gate::authorize('update', $field);

        return view('owner.fields.edit', [
            'venue' => $venue,
            'field' => $field->load(['photos', 'operatingHours', 'facilities']),
            'sports' => Sport::query()->active()->orderBy('name')->get(),
            'facilities' => Facility::query()->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Venue $venue, Field $field): RedirectResponse
    {
        $this->ensureFieldBelongsToVenue($venue, $field);
        Gate::authorize('update', $field);

        $validated = $this->validateField($request);

        $field->update([
            'sport_id' => $validated['sport_id'],
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'price_per_hour' => $validated['price_per_hour'],
        ]);

        $field->facilities()->sync($validated['facilities'] ?? []);

        return back()->with('status', 'Lapangan berhasil diperbarui.');
    }

    public function destroy(Venue $venue, Field $field, MediaService $media): RedirectResponse
    {
        $this->ensureFieldBelongsToVenue($venue, $field);
        Gate::authorize('delete', $field);

        if ($field->bookings()->exists()) {
            return back()->with('error', 'Lapangan sudah memiliki riwayat booking. Nonaktifkan saja agar data tetap tersimpan.');
        }

        foreach ($field->photos as $photo) {
            $media->delete($photo->path);
        }

        $field->delete();

        return redirect()->route('owner.venues.show', $venue)->with('status', 'Lapangan berhasil dihapus.');
    }

    public function deactivate(Venue $venue, Field $field): View
    {
        $this->ensureFieldBelongsToVenue($venue, $field);
        Gate::authorize('update', $field);

        return view('owner.fields.deactivate', [
            'venue' => $venue,
            'field' => $field,
            'activeBookings' => $field->bookings()->active()->with('user')->orderBy('start_at')->get(),
        ]);
    }

    public function confirmDeactivate(Request $request, Venue $venue, Field $field): RedirectResponse
    {
        $this->ensureFieldBelongsToVenue($venue, $field);
        Gate::authorize('update', $field);

        $request->validate(['confirm' => ['accepted']]);

        $activeBookings = $field->bookings()->active()->get();

        $field->update([
            'is_active' => false,
            'deactivated_at' => now(),
        ]);

        foreach ($activeBookings as $booking) {
            CancelBookingJob::dispatch(
                $booking->id,
                'Lapangan dinonaktifkan oleh pemilik venue.',
                RefundTrigger::FieldDeactivated,
                CancelledBy::Owner,
            );
        }

        return redirect()
            ->route('owner.venues.show', $venue)
            ->with('status', 'Lapangan dinonaktifkan. '.$activeBookings->count().' booking aktif dibatalkan dengan refund 100%.');
    }

    public function updateOperatingHours(Request $request, Venue $venue, Field $field): RedirectResponse
    {
        $this->ensureFieldBelongsToVenue($venue, $field);
        Gate::authorize('update', $field);

        $validated = $request->validate([
            'hours' => ['required', 'array'],
            'hours.*.open_time' => ['required', 'date_format:H:i'],
            'hours.*.close_time' => ['required', 'date_format:H:i'],
            'hours.*.is_closed' => ['nullable', 'boolean'],
        ]);

        $errors = [];

        foreach ($validated['hours'] as $day => $hour) {
            if ((bool) ($hour['is_closed'] ?? false)) {
                continue;
            }

            if (strtotime($hour['close_time']) <= strtotime($hour['open_time'])) {
                $errors['hours.'.$day.'.close_time'] = 'Jam tutup harus setelah jam buka dan tidak melewati tengah malam.';
            }
        }

        if ($errors !== []) {
            throw ValidationException::withMessages($errors);
        }

        foreach ($validated['hours'] as $day => $hour) {
            $field->operatingHours()->updateOrCreate(
                ['day_of_week' => (int) $day],
                [
                    'open_time' => $hour['open_time'],
                    'close_time' => $hour['close_time'],
                    'is_closed' => (bool) ($hour['is_closed'] ?? false),
                ],
            );
        }

        return back()->with('status', 'Jam operasional diperbarui.');
    }

    public function storeClosure(
        Request $request,
        Venue $venue,
        Field $field,
        BookingAvailabilityService $availability,
    ): RedirectResponse {
        $this->ensureFieldBelongsToVenue($venue, $field);
        Gate::authorize('update', $field);

        $validated = $request->validate([
            'start_at' => ['required', 'date'],
            'end_at' => ['required', 'date', 'after:start_at'],
            'reason' => ['nullable', 'string', 'max:500'],
        ]);

        $start = Carbon::parse($validated['start_at']);
        $end = Carbon::parse($validated['end_at']);

        $availability->assertClosureAllowed($field, $start, $end);

        $field->closures()->create([
            'start_at' => $start,
            'end_at' => $end,
            'reason' => $validated['reason'] ?? null,
        ]);

        return back()->with('status', 'Penutupan lapangan berhasil ditambahkan.');
    }

    public function destroyClosure(Venue $venue, Field $field, int $closure): RedirectResponse
    {
        $this->ensureFieldBelongsToVenue($venue, $field);
        Gate::authorize('update', $field);

        $field->closures()->whereKey($closure)->firstOrFail()->delete();

        return back()->with('status', 'Penutupan lapangan dihapus.');
    }

    public function storePhoto(Request $request, Venue $venue, Field $field, MediaService $media): RedirectResponse
    {
        $this->ensureFieldBelongsToVenue($venue, $field);
        Gate::authorize('update', $field);

        $request->validate([
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $maxPhotos = (int) config('platform.media.field_max_photos');

        if ($field->photos()->count() >= $maxPhotos) {
            return back()->with('error', 'Maksimal '.$maxPhotos.' foto per lapangan.');
        }

        $media->storeFieldPhoto($field, $request->file('photo'));

        return back()->with('status', 'Foto lapangan berhasil diunggah.');
    }

    public function destroyPhoto(Venue $venue, Field $field, int $photo, MediaService $media): RedirectResponse
    {
        $this->ensureFieldBelongsToVenue($venue, $field);
        Gate::authorize('update', $field);

        $fieldPhoto = $field->photos()->whereKey($photo)->firstOrFail();
        $media->delete($fieldPhoto->path);
        $fieldPhoto->delete();

        return back()->with('status', 'Foto lapangan dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateField(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'sport_id' => ['required', 'integer', 'exists:sports,id'],
            'price_per_hour' => ['required', 'integer', 'min:1000', 'max:100000000'],
            'description' => ['nullable', 'string', 'max:2000'],
            'facilities' => ['nullable', 'array'],
            'facilities.*' => ['integer', 'exists:facilities,id'],
            'photos' => ['nullable', 'array', 'max:5'],
            'photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
    }

    private function ensureFieldBelongsToVenue(Venue $venue, Field $field): void
    {
        abort_unless($field->venue_id === $venue->id, 404);
    }
}
