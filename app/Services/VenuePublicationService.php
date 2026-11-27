<?php

namespace App\Services;

use App\Enums\ApprovalAction;
use App\Enums\ChangeRequestStatus;
use App\Enums\VenueStatus;
use App\Models\User;
use App\Models\Venue;
use App\Models\VenueApproval;
use App\Models\VenueChangeRequest;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class VenuePublicationService
{
    public function __construct(
        private AuditLogger $audit,
        private NotificationService $notifications,
    ) {}

    public function submit(Venue $venue, User $owner): void
    {
        if ($venue->owner_id !== $owner->id) {
            throw new AuthorizationException('Venue ini bukan milik Anda.');
        }

        if (! $owner->isOwnerVerified()) {
            throw ValidationException::withMessages([
                'venue' => 'Verifikasi email dan nomor telepon terlebih dahulu sebelum mengajukan publikasi.',
            ]);
        }

        if (! in_array($venue->status, [VenueStatus::Draft, VenueStatus::Rejected], true)) {
            throw ValidationException::withMessages([
                'venue' => 'Venue tidak dalam status yang dapat diajukan.',
            ]);
        }

        if (blank($venue->address) || $venue->city_id === null || $venue->latitude === null || $venue->longitude === null) {
            throw ValidationException::withMessages([
                'venue' => 'Lengkapi alamat dan lokasi venue terlebih dahulu.',
            ]);
        }

        if ($venue->activePhotos()->count() < 1) {
            throw ValidationException::withMessages([
                'venue' => 'Unggah minimal 1 foto venue.',
            ]);
        }

        $hasEligibleField = $venue->activeFields()
            ->whereNotNull('sport_id')
            ->where('price_per_hour', '>', 0)
            ->whereHas('operatingHours')
            ->exists();

        if (! $hasEligibleField) {
            throw ValidationException::withMessages([
                'venue' => 'Tambahkan minimal 1 lapangan aktif dengan kategori, harga, dan jam operasional.',
            ]);
        }

        DB::transaction(function () use ($venue): void {
            $venue->update([
                'status' => VenueStatus::PendingApproval,
                'rejection_reason' => null,
            ]);

            VenueApproval::create([
                'venue_id' => $venue->id,
                'admin_id' => null,
                'action' => ApprovalAction::Submitted,
                'reason' => null,
            ]);

            $this->notifications->venueApproval(
                $venue,
                'Pengajuan publikasi venue',
                'Venue '.$venue->name.' telah diajukan dan menunggu persetujuan Admin.',
            );
        });
    }

    public function approve(Venue $venue, User $admin): void
    {
        if ($venue->status !== VenueStatus::PendingApproval) {
            throw ValidationException::withMessages([
                'venue' => 'Hanya venue yang menunggu persetujuan yang dapat disetujui.',
            ]);
        }

        DB::transaction(function () use ($venue, $admin): void {
            $venue->update([
                'status' => VenueStatus::Published,
                'published_at' => now(),
                'rejection_reason' => null,
            ]);

            VenueApproval::create([
                'venue_id' => $venue->id,
                'admin_id' => $admin->id,
                'action' => ApprovalAction::Approved,
                'reason' => null,
            ]);

            $this->audit->log($admin, 'venue.approved', $venue, 'Venue disetujui.');
            $this->notifications->venueApproval(
                $venue,
                'Venue disetujui',
                'Selamat! Venue '.$venue->name.' telah disetujui dan tayang untuk publik.',
            );
        });
    }

    public function reject(Venue $venue, User $admin, string $reason): void
    {
        if ($venue->status !== VenueStatus::PendingApproval) {
            throw ValidationException::withMessages([
                'venue' => 'Hanya venue yang menunggu persetujuan yang dapat ditolak.',
            ]);
        }

        DB::transaction(function () use ($venue, $admin, $reason): void {
            $venue->update([
                'status' => VenueStatus::Rejected,
                'rejection_reason' => $reason,
            ]);

            VenueApproval::create([
                'venue_id' => $venue->id,
                'admin_id' => $admin->id,
                'action' => ApprovalAction::Rejected,
                'reason' => $reason,
            ]);

            $this->audit->log($admin, 'venue.rejected', $venue, $reason);
            $this->notifications->venueApproval(
                $venue,
                'Venue ditolak',
                'Venue '.$venue->name.' ditolak. Alasan: '.$reason,
            );
        });
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    public function submitChange(Venue $venue, User $owner, array $payload): VenueChangeRequest
    {
        if ($venue->owner_id !== $owner->id) {
            throw new AuthorizationException('Venue ini bukan milik Anda.');
        }

        if (! $venue->isPublished()) {
            throw ValidationException::withMessages([
                'venue' => 'Permintaan perubahan hanya untuk venue yang sudah tayang.',
            ]);
        }

        $changeRequest = VenueChangeRequest::create([
            'venue_id' => $venue->id,
            'requested_by' => $owner->id,
            'payload' => $payload,
            'status' => ChangeRequestStatus::Pending,
        ]);

        $this->notifications->venueApproval(
            $venue,
            'Permintaan perubahan dikirim',
            'Permintaan perubahan venue '.$venue->name.' sedang menunggu persetujuan Admin.',
        );

        return $changeRequest;
    }

    public function approveChange(VenueChangeRequest $changeRequest, User $admin): void
    {
        DB::transaction(function () use ($changeRequest, $admin): void {
            $venue = $changeRequest->venue;
            $payload = $changeRequest->payload;

            $venue->update([
                'name' => $payload['name'] ?? $venue->name,
                'address' => $payload['address'] ?? $venue->address,
                'city_id' => $payload['city_id'] ?? $venue->city_id,
                'latitude' => $payload['latitude'] ?? $venue->latitude,
                'longitude' => $payload['longitude'] ?? $venue->longitude,
            ]);

            $venue->photos()
                ->where('change_request_id', $changeRequest->id)
                ->update(['status' => 'active', 'change_request_id' => null]);

            $removePhotoIds = $payload['remove_photo_ids'] ?? [];

            if ($removePhotoIds !== []) {
                $venue->photos()
                    ->whereIn('id', $removePhotoIds)
                    ->get()
                    ->each(function ($photo): void {
                        Storage::disk('public')->delete($photo->path);
                        $photo->delete();
                    });
            }

            $changeRequest->update([
                'status' => ChangeRequestStatus::Approved,
                'reviewed_by' => $admin->id,
                'reviewed_at' => now(),
            ]);

            $this->audit->log($admin, 'venue.change_approved', $venue, 'Perubahan venue disetujui.');
            $this->notifications->venueApproval(
                $venue,
                'Perubahan venue disetujui',
                'Perubahan pada venue '.$venue->name.' telah disetujui dan berlaku.',
            );
        });
    }

    public function rejectChange(VenueChangeRequest $changeRequest, User $admin, string $reason): void
    {
        DB::transaction(function () use ($changeRequest, $admin, $reason): void {
            $venue = $changeRequest->venue;

            $venue->photos()
                ->where('change_request_id', $changeRequest->id)
                ->get()
                ->each(function ($photo): void {
                    Storage::disk('public')->delete($photo->path);
                    $photo->delete();
                });

            $changeRequest->update([
                'status' => ChangeRequestStatus::Rejected,
                'reviewed_by' => $admin->id,
                'reviewed_at' => now(),
                'reason' => $reason,
            ]);

            $this->audit->log($admin, 'venue.change_rejected', $venue, $reason);
            $this->notifications->venueApproval(
                $venue,
                'Perubahan venue ditolak',
                'Perubahan pada venue '.$venue->name.' ditolak. Alasan: '.$reason,
            );
        });
    }
}
