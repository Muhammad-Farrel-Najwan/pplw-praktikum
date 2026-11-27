<?php

namespace App\Services;

use App\Enums\BookingSource;
use App\Enums\BookingStatus;
use App\Enums\PaymentType;
use App\Models\Booking;
use App\Models\BookingSlot;
use App\Models\Field;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CreateBookingAction
{
    public function __construct(private BookingAvailabilityService $availability) {}

    public function handle(
        User $user,
        Field $field,
        Carbon $start,
        int $durationHours,
        PaymentType $paymentType,
        bool $termsAccepted,
    ): Booking {
        if (! $termsAccepted) {
            throw ValidationException::withMessages([
                'terms' => 'Anda harus menyetujui syarat dan ketentuan.',
            ]);
        }

        if ($paymentType === PaymentType::Dp && ! $start->isAfter(now()->addHours((int) config('platform.booking.dp_minimum_hours_before_start')))) {
            throw ValidationException::withMessages([
                'payment_type' => 'DP hanya tersedia untuk booking lebih dari 2 jam sebelum jam mulai.',
            ]);
        }

        try {
            return DB::transaction(function () use ($user, $field, $start, $durationHours, $paymentType): Booking {
                $this->availability->assertSlotAvailable($field, $start, $durationHours);

                $end = $start->copy()->addHours($durationHours);

                $booking = Booking::create([
                    'code' => 'BK-'.now()->format('ymd').'-'.Str::upper(Str::random(5)),
                    'field_id' => $field->id,
                    'user_id' => $user->id,
                    'source' => BookingSource::Online,
                    'customer_name' => $user->name,
                    'customer_phone' => $user->phone,
                    'start_at' => $start,
                    'end_at' => $end,
                    'duration_hours' => $durationHours,
                    'price_per_hour' => $field->price_per_hour,
                    'total_price' => $field->price_per_hour * $durationHours,
                    'payment_type' => $paymentType,
                    'status' => BookingStatus::PendingPayment,
                    'expires_at' => now()->addMinutes((int) config('platform.booking.payment_timeout_minutes')),
                    'terms_accepted_at' => now(),
                    'paid_amount' => 0,
                ]);

                $this->createSlots($booking);

                return $booking;
            });
        } catch (QueryException $exception) {
            if (in_array((string) $exception->getCode(), ['23505', '23000'], true)) {
                throw ValidationException::withMessages([
                    'start_at' => 'Jadwal baru saja dipesan pengguna lain. Pilih jam lain.',
                ]);
            }

            throw $exception;
        }
    }

    private function createSlots(Booking $booking): void
    {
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
    }
}
