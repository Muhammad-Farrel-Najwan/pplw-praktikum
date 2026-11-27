<?php

namespace App\Services;

use App\Enums\BookingSource;
use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\BookingSlot;
use App\Models\Field;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CreateOfflineBookingAction
{
    public function __construct(private BookingAvailabilityService $availability) {}

    /**
     * @param  array{customer_name: string, customer_phone?: string|null, notes?: string|null, start_at: Carbon, duration_hours: int}  $data
     */
    public function handle(User $owner, Field $field, array $data): Booking
    {
        if ($field->venue->owner_id !== $owner->id && ! $owner->isAdmin()) {
            throw ValidationException::withMessages(['field_id' => 'Anda tidak berhak memesan lapangan ini.']);
        }

        try {
            return DB::transaction(function () use ($field, $data): Booking {
                $this->availability->assertSlotAvailable($field, $data['start_at'], $data['duration_hours']);

                $end = $data['start_at']->copy()->addHours($data['duration_hours']);

                $booking = Booking::create([
                    'code' => 'BK-'.now()->format('ymd').'-'.Str::upper(Str::random(5)),
                    'field_id' => $field->id,
                    'user_id' => null,
                    'source' => BookingSource::Offline,
                    'customer_name' => $data['customer_name'],
                    'customer_phone' => $data['customer_phone'] ?? null,
                    'notes' => $data['notes'] ?? null,
                    'start_at' => $data['start_at'],
                    'end_at' => $end,
                    'duration_hours' => $data['duration_hours'],
                    'price_per_hour' => $field->price_per_hour,
                    'total_price' => $field->price_per_hour * $data['duration_hours'],
                    'payment_type' => null,
                    'status' => BookingStatus::Confirmed,
                    'paid_amount' => 0,
                ]);

                $cursor = $booking->start_at->copy();

                while ($cursor->lt($booking->end_at)) {
                    BookingSlot::create([
                        'booking_id' => $booking->id,
                        'field_id' => $booking->field_id,
                        'slot_at' => $cursor->copy(),
                        'created_at' => now(),
                    ]);

                    $cursor->addHour();
                }

                return $booking;
            });
        } catch (QueryException $exception) {
            if (in_array((string) $exception->getCode(), ['23505', '23000'], true)) {
                throw ValidationException::withMessages([
                    'start_at' => 'Jadwal sudah dipesan. Pilih jam lain.',
                ]);
            }

            throw $exception;
        }
    }
}
