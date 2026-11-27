<?php

namespace App\Http\Controllers\Owner;

use App\Enums\ChangeRequestStatus;
use App\Enums\VenueStatus;
use App\Http\Controllers\Controller;
use App\Models\Province;
use App\Models\Venue;
use App\Services\MediaService;
use App\Services\VenuePublicationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class VenueController extends Controller
{
    public function index(Request $request): View
    {
        $venues = Venue::query()
            ->ownedBy($request->user())
            ->with(['city.province', 'photos'])
            ->withCount(['fields', 'activeFields', 'bookings'])
            ->latest()
            ->paginate(10);

        return view('owner.venues.index', [
            'venues' => $venues,
        ]);
    }

    public function create(): View
    {
        return view('owner.venues.create', [
            'venue' => new Venue,
            'provinces' => Province::query()->with('cities')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request, MediaService $media): RedirectResponse
    {
        $validated = $this->validateVenue($request);

        $venue = Venue::create([
            'owner_id' => $request->user()->id,
            'city_id' => $validated['city_id'],
            'name' => $validated['name'],
            'slug' => (new Venue)->generateUniqueSlug($validated['name']),
            'description' => $validated['description'] ?? null,
            'address' => $validated['address'],
            'latitude' => $validated['latitude'] ?? null,
            'longitude' => $validated['longitude'] ?? null,
            'status' => VenueStatus::Draft,
        ]);

        foreach ($request->file('photos', []) as $photo) {
            $media->storeVenuePhoto($venue, $photo);
        }

        return redirect()
            ->route('owner.venues.show', $venue)
            ->with('status', 'Venue berhasil dibuat. Tambahkan lapangan dan foto, lalu ajukan publikasi.');
    }

    public function show(Venue $venue): View
    {
        Gate::authorize('view', $venue);

        $venue->load([
            'city.province',
            'photos',
            'fields.sport',
            'fields.photos',
            'fields.operatingHours',
            'approvals.admin',
            'changeRequests' => fn ($query) => $query->latest(),
        ]);

        $activeBookings = $venue->bookings()
            ->active()
            ->with(['field', 'user'])
            ->orderBy('start_at')
            ->limit(10)
            ->get();

        return view('owner.venues.show', [
            'venue' => $venue,
            'activeBookings' => $activeBookings,
            'pendingChange' => $venue->changeRequests->firstWhere('status', ChangeRequestStatus::Pending),
        ]);
    }

    public function edit(Venue $venue): View
    {
        Gate::authorize('update', $venue);

        return view('owner.venues.edit', [
            'venue' => $venue->load('photos'),
            'provinces' => Province::query()->with('cities')->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Venue $venue): RedirectResponse
    {
        Gate::authorize('update', $venue);

        $validated = $this->validateVenue($request);

        $sensitiveKeys = ['name', 'address', 'city_id', 'latitude', 'longitude'];
        $changedKeys = collect($sensitiveKeys)
            ->filter(fn (string $key) => (string) ($validated[$key] ?? '') !== (string) ($venue->{$key} ?? ''))
            ->values()
            ->all();

        if ($venue->isPublished() && $changedKeys !== []) {
            $changeRequest = $venue->changeRequests()
                ->where('status', ChangeRequestStatus::Pending)
                ->latest()
                ->first();

            $payload = $changeRequest?->payload ?? [];

            foreach ($changedKeys as $key) {
                $payload[$key] = $validated[$key];
            }

            if ($changeRequest !== null) {
                $changeRequest->update(['payload' => $payload]);
            } else {
                $venue->changeRequests()->create([
                    'requested_by' => $request->user()->id,
                    'payload' => $payload,
                    'status' => ChangeRequestStatus::Pending,
                ]);
            }

            $venue->update([
                'description' => $validated['description'] ?? $venue->description,
            ]);

            return back()->with('status', 'Perubahan nama, alamat, atau lokasi dikirim ke Admin untuk disetujui. Data lama tetap tayang.');
        }

        $venue->update([
            'name' => $validated['name'],
            'city_id' => $validated['city_id'],
            'description' => $validated['description'] ?? null,
            'address' => $validated['address'],
            'latitude' => $validated['latitude'] ?? null,
            'longitude' => $validated['longitude'] ?? null,
        ]);

        return back()->with('status', 'Venue berhasil diperbarui.');
    }

    public function destroy(Venue $venue): RedirectResponse
    {
        Gate::authorize('delete', $venue);

        if (! in_array($venue->status, [VenueStatus::Draft, VenueStatus::Rejected], true)) {
            return back()->with('error', 'Hanya venue Draft atau Rejected yang dapat dihapus.');
        }

        if ($venue->bookings()->exists()) {
            return back()->with('error', 'Venue sudah memiliki riwayat booking sehingga tidak dapat dihapus.');
        }

        $media = app(MediaService::class);

        foreach ($venue->photos as $photo) {
            $media->delete($photo->path);
        }

        foreach ($venue->fields as $field) {
            foreach ($field->photos as $photo) {
                $media->delete($photo->path);
            }
        }

        $venue->delete();

        return redirect()->route('owner.venues.index')->with('status', 'Venue berhasil dihapus.');
    }

    public function submit(Venue $venue, VenuePublicationService $publication): RedirectResponse
    {
        Gate::authorize('update', $venue);

        $publication->submit($venue, request()->user());

        return back()->with('status', 'Venue diajukan untuk persetujuan Admin.');
    }

    public function storePhoto(Request $request, Venue $venue, MediaService $media): RedirectResponse
    {
        Gate::authorize('update', $venue);

        $request->validate([
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $maxPhotos = (int) config('platform.media.venue_max_photos');

        if ($venue->photos()->whereIn('status', ['active', 'pending'])->count() >= $maxPhotos) {
            return back()->with('error', 'Maksimal '.$maxPhotos.' foto per venue.');
        }

        if ($venue->isPublished()) {
            $changeRequest = $venue->changeRequests()
                ->where('status', ChangeRequestStatus::Pending)
                ->latest()
                ->first();

            if ($changeRequest === null) {
                $changeRequest = $venue->changeRequests()->create([
                    'requested_by' => $request->user()->id,
                    'payload' => [],
                    'status' => ChangeRequestStatus::Pending,
                ]);
            }

            $media->storeVenuePhoto($venue, $request->file('photo'), 'pending', $changeRequest->id);

            return back()->with('status', 'Foto baru menunggu persetujuan Admin.');
        }

        $media->storeVenuePhoto($venue, $request->file('photo'));

        return back()->with('status', 'Foto berhasil diunggah.');
    }

    public function destroyPhoto(Venue $venue, int $photo, MediaService $media): RedirectResponse
    {
        Gate::authorize('update', $venue);

        $venuePhoto = $venue->photos()->whereKey($photo)->firstOrFail();

        if ($venue->isPublished()) {
            $changeRequest = $venue->changeRequests()
                ->where('status', ChangeRequestStatus::Pending)
                ->latest()
                ->first();

            $payload = $changeRequest?->payload ?? [];
            $payload['remove_photo_ids'] = array_values(array_unique([
                ...($payload['remove_photo_ids'] ?? []),
                $venuePhoto->id,
            ]));

            if ($changeRequest !== null) {
                $changeRequest->update(['payload' => $payload]);
            } else {
                $venue->changeRequests()->create([
                    'requested_by' => request()->user()->id,
                    'payload' => $payload,
                    'status' => ChangeRequestStatus::Pending,
                ]);
            }

            return back()->with('status', 'Penghapusan foto menunggu persetujuan Admin.');
        }

        $media->delete($venuePhoto->path);
        $venuePhoto->delete();

        return back()->with('status', 'Foto dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateVenue(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'city_id' => ['required', 'integer', 'exists:cities,id'],
            'address' => ['required', 'string', 'max:1000'],
            'description' => ['nullable', 'string', 'max:5000'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'photos' => ['nullable', 'array', 'max:10'],
            'photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
    }
}
