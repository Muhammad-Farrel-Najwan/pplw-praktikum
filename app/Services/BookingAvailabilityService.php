<?php

namespace App\Services;

use App\Models\Field;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;

class BookingAvailabilityService
{
    public function assertSlotAvailable(Field $field, Carbon $start, int $durationHours): void
    {
        $end = $start->copy()->addHours($durationHours);

        $this->assertBasicRules($field, $start, $durationHours);
        $this->assertOperatingHours($field, $start, $end);
        $this->assertNoClosure($field, $start, $end);
        $this->assertNoOverlap($field, $start, $end);
    }

    public function assertClosureAllowed(Field $field, Carbon $start, Carbon $end): void
    {
        $overlapping = $field->bookings()
            ->active()
            ->where('start_at', '<', $end)
            ->where('end_at', '>', $start)
            ->exists();

        if ($overlapping) {
            throw ValidationException::withMessages([
                'start_at' => 'Rentang penutupan masih memiliki booking aktif. Batalkan booking tersebut terlebih dahulu.',
            ]);
        }
    }

    /**
     * @return array<int, array{start: Carbon, end: Carbon, available: bool}>
     */
    public function availableSlots(Field $field, Carbon $date): array
    {
        $date = $date->copy()->startOfDay();
        $operatingHour = $field->operatingHours()
            ->where('day_of_week', $date->dayOfWeek)
            ->first();

        if ($operatingHour === null || $operatingHour->is_closed) {
            return [];
        }

        $open = $date->copy()->setTimeFromTimeString($operatingHour->open_time);
        $close = $date->copy()->setTimeFromTimeString($operatingHour->close_time);

        if ($close->lessThanOrEqualTo($open)) {
            return [];
        }

        $slots = [];
        $cursor = $open->copy();

        while ($cursor->lt($close)) {
            $slotEnd = $cursor->copy()->addHour();
            $available = $cursor->isFuture()
                && $cursor->lte(now()->addDays((int) config('platform.booking.window_days')))
                && ! $this->hasClosure($field, $cursor, $slotEnd)
                && ! $this->hasOverlap($field, $cursor, $slotEnd);

            $slots[] = [
                'start' => $cursor->copy(),
                'end' => $slotEnd,
                'available' => $available,
            ];

            $cursor->addHour();
        }

        return $slots;
    }

    private function assertBasicRules(Field $field, Carbon $start, int $durationHours): void
    {
        if (! $field->is_active) {
            throw ValidationException::withMessages(['field_id' => 'Lapangan sedang tidak aktif.']);
        }

        if (! $field->venue->isPublished()) {
            throw ValidationException::withMessages(['field_id' => 'Venue belum tayang dan tidak dapat dipesan.']);
        }

        if (! $start->isFuture()) {
            throw ValidationException::withMessages(['start_at' => 'Jam mulai harus di masa depan.']);
        }

        if ($start->minute !== 0 || $start->second !== 0) {
            throw ValidationException::withMessages(['start_at' => 'Jam mulai harus tepat pada pergantian jam.']);
        }

        if ($durationHours < 1) {
            throw ValidationException::withMessages(['duration_hours' => 'Durasi minimal 1 jam.']);
        }

        if ($start->greaterThan(now()->addDays((int) config('platform.booking.window_days')))) {
            throw ValidationException::withMessages(['start_at' => 'Pemesanan hanya untuk 30 hari ke depan.']);
        }

        if ($start->copy()->addHours($durationHours)->toDateString() !== $start->toDateString()) {
            throw ValidationException::withMessages(['duration_hours' => 'Booking tidak boleh melewati tengah malam.']);
        }
    }

    private function assertOperatingHours(Field $field, Carbon $start, Carbon $end): void
    {
        $operatingHour = $field->operatingHours()
            ->where('day_of_week', $start->dayOfWeek)
            ->first();

        if ($operatingHour === null || $operatingHour->is_closed) {
            throw ValidationException::withMessages(['start_at' => 'Lapangan tutup pada hari tersebut.']);
        }

        $open = $start->copy()->setTimeFromTimeString($operatingHour->open_time);
        $close = $start->copy()->setTimeFromTimeString($operatingHour->close_time);

        if ($start->lt($open) || $end->gt($close)) {
            throw ValidationException::withMessages(['start_at' => 'Jadwal di luar jam operasional lapangan.']);
        }
    }

    private function assertNoClosure(Field $field, Carbon $start, Carbon $end): void
    {
        if ($this->hasClosure($field, $start, $end)) {
            throw ValidationException::withMessages(['start_at' => 'Lapangan ditutup pada rentang waktu tersebut.']);
        }
    }

    private function assertNoOverlap(Field $field, Carbon $start, Carbon $end): void
    {
        if ($this->hasOverlap($field, $start, $end)) {
            throw ValidationException::withMessages(['start_at' => 'Jadwal sudah dipesan. Pilih jam lain.']);
        }
    }

    private function hasClosure(Field $field, Carbon $start, Carbon $end): bool
    {
        return $field->closures()
            ->where('start_at', '<', $end)
            ->where('end_at', '>', $start)
            ->exists();
    }

    private function hasOverlap(Field $field, Carbon $start, Carbon $end): bool
    {
        $bookingOverlap = $field->bookings()
            ->active()
            ->where('start_at', '<', $end)
            ->where('end_at', '>', $start)
            ->exists();

        if ($bookingOverlap) {
            return true;
        }

        return $field->bookingSlots()
            ->where('slot_at', '>=', $start)
            ->where('slot_at', '<', $end)
            ->exists();
    }
}
