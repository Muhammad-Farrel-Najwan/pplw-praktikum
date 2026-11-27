<?php

namespace Database\Seeders;

use App\Enums\ApprovalAction;
use App\Enums\BookingSource;
use App\Enums\BookingStatus;
use App\Enums\CancelledBy;
use App\Enums\PaymentStatus;
use App\Enums\PaymentType;
use App\Enums\RefundStatus;
use App\Enums\RefundTrigger;
use App\Enums\VenueStatus;
use App\Models\AuditLog;
use App\Models\Booking;
use App\Models\BookingSlot;
use App\Models\City;
use App\Models\Facility;
use App\Models\Field;
use App\Models\FieldPhoto;
use App\Models\OperatingHour;
use App\Models\OwnerPayout;
use App\Models\Payment;
use App\Models\Refund;
use App\Models\Review;
use App\Models\Sport;
use App\Models\User;
use App\Models\Venue;
use App\Models\VenueApproval;
use App\Models\VenuePhoto;
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $owner = User::where('email', 'owner@bookarena.test')->firstOrFail();
        $user = User::where('email', 'user@bookarena.test')->firstOrFail();
        $admin = User::where('email', 'admin@bookarena.test')->firstOrFail();

        $jakartaSelatan = City::where('name', 'Jakarta Selatan')->firstOrFail();
        $jakartaPusat = City::where('name', 'Jakarta Pusat')->firstOrFail();
        $bandung = City::where('name', 'Bandung')->firstOrFail();
        $surabaya = City::where('name', 'Surabaya')->firstOrFail();
        $bekasi = City::where('name', 'Bekasi')->firstOrFail();

        $sports = Sport::pluck('id', 'slug');
        $facilities = Facility::pluck('id', 'name');

        $venueFutsal = Venue::updateOrCreate(
            ['slug' => 'arena-futsal-kemang'],
            [
                'owner_id' => $owner->id,
                'city_id' => $jakartaSelatan->id,
                'name' => 'Arena Futsal Kemang',
                'description' => 'Arena futsal indoor dengan rumput sintetis berkualitas, pencahayaan terang, dan area tunggu yang nyaman.',
                'address' => 'Jl. Kemang Raya No. 18, Jakarta Selatan',
                'latitude' => -6.2607000,
                'longitude' => 106.8130000,
                'status' => VenueStatus::Published,
                'published_at' => now(),
            ],
        );

        $venueBadminton = Venue::updateOrCreate(
            ['slug' => 'gor-badminton-dago'],
            [
                'owner_id' => $owner->id,
                'city_id' => $bandung->id,
                'name' => 'GOR Badminton Dago',
                'description' => 'GOR badminton dengan 3 lapangan karpet standar BWF, sirkulasi udara baik, dan parkir luas.',
                'address' => 'Jl. Dago Atas No. 45, Bandung',
                'latitude' => -6.8845000,
                'longitude' => 107.6136000,
                'status' => VenueStatus::Published,
                'published_at' => now(),
            ],
        );

        $venueSurabaya = Venue::updateOrCreate(
            ['slug' => 'surabaya-sports-center'],
            [
                'owner_id' => $owner->id,
                'city_id' => $surabaya->id,
                'name' => 'Surabaya Sports Center',
                'description' => 'Kompleks olahraga indoor dengan lapangan basket dan voli berstandar nasional.',
                'address' => 'Jl. Ahmad Yani No. 88, Surabaya',
                'latitude' => -7.2575000,
                'longitude' => 112.7521000,
                'status' => VenueStatus::Published,
                'published_at' => now(),
            ],
        );

        $venuePadel = Venue::updateOrCreate(
            ['slug' => 'arena-padel-senayan'],
            [
                'owner_id' => $owner->id,
                'city_id' => $jakartaPusat->id,
                'name' => 'Arena Padel Senayan',
                'description' => 'Lapangan padel indoor dengan kaca panoramic dan rumput artifisial premium.',
                'address' => 'Jl. Asia Afrika No. 8, Jakarta Pusat',
                'latitude' => -6.2250000,
                'longitude' => 106.8000000,
                'status' => VenueStatus::Draft,
            ],
        );

        $venueBekasi = Venue::updateOrCreate(
            ['slug' => 'mini-soccer-bekasi'],
            [
                'owner_id' => $owner->id,
                'city_id' => $bekasi->id,
                'name' => 'Mini Soccer Bekasi',
                'description' => 'Lapangan mini soccer outdoor dengan rumput sintetis dan lampu sorot.',
                'address' => 'Jl. Raya Bekasi No. 21, Bekasi',
                'latitude' => -6.2383000,
                'longitude' => 106.9756000,
                'status' => VenueStatus::PendingApproval,
            ],
        );

        $this->seedVenuePhoto($venueFutsal, 'venues/futsal.svg', true);
        $this->seedVenuePhoto($venueBadminton, 'venues/badminton.svg', true);
        $this->seedVenuePhoto($venueSurabaya, 'venues/basket.svg', true);
        $this->seedVenuePhoto($venuePadel, 'venues/padel.svg', true);
        $this->seedVenuePhoto($venueBekasi, 'venues/mini-soccer.svg', true);

        $fieldFutsalA = $this->seedField($venueFutsal, $sports['futsal'], 'Lapangan A', 150000, 'venues/futsal.svg');
        $fieldFutsalB = $this->seedField($venueFutsal, $sports['futsal'], 'Lapangan B', 125000, 'venues/futsal.svg');
        $courtBadminton1 = $this->seedField($venueBadminton, $sports['badminton'], 'Court 1', 80000, 'venues/badminton.svg');
        $courtBadminton2 = $this->seedField($venueBadminton, $sports['badminton'], 'Court 2', 80000, 'venues/badminton.svg');
        $fieldBasket = $this->seedField($venueSurabaya, $sports['basket'], 'Basket Indoor', 200000, 'venues/basket.svg');
        $fieldVoli = $this->seedField($venueSurabaya, $sports['voli'], 'Voli Indoor', 150000, 'venues/basket.svg');
        $fieldPadel = $this->seedField($venuePadel, $sports['padel'], 'Padel Court 1', 250000, 'venues/padel.svg');
        $fieldMiniSoccer = $this->seedField($venueBekasi, $sports['mini-soccer'], 'Mini Soccer A', 300000, 'venues/mini-soccer.svg');

        $facilityIds = $facilities->only(['Parkir', 'Toilet', 'Mushola', 'Ruang Ganti', 'WiFi', 'Kantin'])->values()->all();

        foreach ([$fieldFutsalA, $fieldFutsalB, $courtBadminton1, $courtBadminton2, $fieldBasket, $fieldVoli, $fieldPadel, $fieldMiniSoccer] as $field) {
            $field->facilities()->sync($facilityIds);
        }

        $tomorrow8 = now()->addDay()->setTime(8, 0);
        $tomorrow9 = now()->addDay()->setTime(9, 0);
        $tomorrow13 = now()->addDay()->setTime(13, 0);
        $tomorrow16 = now()->addDay()->setTime(16, 0);
        $tomorrow17 = now()->addDay()->setTime(17, 0);
        $tomorrow18 = now()->addDay()->setTime(18, 0);
        $tomorrow19 = now()->addDay()->setTime(19, 0);
        $yesterday10 = now()->subDay()->setTime(10, 0);
        $yesterday19 = now()->subDay()->setTime(19, 0);
        $yesterday20 = now()->subDay()->setTime(20, 0);

        $bookingFull = $this->seedBooking([
            'code' => 'BK-DEMO-0001',
            'field_id' => $fieldFutsalA->id,
            'user_id' => $user->id,
            'source' => BookingSource::Online,
            'customer_name' => $user->name,
            'customer_phone' => $user->phone,
            'start_at' => $tomorrow8,
            'end_at' => $tomorrow8->copy()->addHours(2),
            'duration_hours' => 2,
            'price_per_hour' => 150000,
            'total_price' => 300000,
            'payment_type' => PaymentType::Full,
            'status' => BookingStatus::Confirmed,
            'terms_accepted_at' => now(),
            'paid_amount' => 300000,
        ]);

        $bookingDp = $this->seedBooking([
            'code' => 'BK-DEMO-0002',
            'field_id' => $fieldFutsalA->id,
            'user_id' => $user->id,
            'source' => BookingSource::Online,
            'customer_name' => $user->name,
            'customer_phone' => $user->phone,
            'start_at' => $tomorrow13,
            'end_at' => $tomorrow13->copy()->addHours(2),
            'duration_hours' => 2,
            'price_per_hour' => 150000,
            'total_price' => 300000,
            'payment_type' => PaymentType::Dp,
            'status' => BookingStatus::Confirmed,
            'terms_accepted_at' => now(),
            'paid_amount' => 150000,
        ]);

        $bookingOffline = $this->seedBooking([
            'code' => 'BK-DEMO-0003',
            'field_id' => $fieldFutsalA->id,
            'user_id' => null,
            'source' => BookingSource::Offline,
            'customer_name' => 'Pelanggan Walk-in',
            'customer_phone' => '081299998888',
            'notes' => 'Booking manual dari kasir.',
            'start_at' => $tomorrow17,
            'end_at' => $tomorrow17->copy()->addHour(),
            'duration_hours' => 1,
            'price_per_hour' => 150000,
            'total_price' => 150000,
            'payment_type' => null,
            'status' => BookingStatus::Confirmed,
            'paid_amount' => 0,
        ]);

        $bookingPending = $this->seedBooking([
            'code' => 'BK-DEMO-0004',
            'field_id' => $fieldFutsalB->id,
            'user_id' => $user->id,
            'source' => BookingSource::Online,
            'customer_name' => $user->name,
            'customer_phone' => $user->phone,
            'start_at' => $tomorrow9,
            'end_at' => $tomorrow9->copy()->addHour(),
            'duration_hours' => 1,
            'price_per_hour' => 125000,
            'total_price' => 125000,
            'payment_type' => PaymentType::Full,
            'status' => BookingStatus::PendingPayment,
            'expires_at' => now()->addMinutes(5),
            'terms_accepted_at' => now(),
            'paid_amount' => 0,
        ]);

        $bookingBadminton = $this->seedBooking([
            'code' => 'BK-DEMO-0005',
            'field_id' => $courtBadminton1->id,
            'user_id' => $user->id,
            'source' => BookingSource::Online,
            'customer_name' => $user->name,
            'customer_phone' => $user->phone,
            'start_at' => $tomorrow18,
            'end_at' => $tomorrow18->copy()->addHour(),
            'duration_hours' => 1,
            'price_per_hour' => 80000,
            'total_price' => 80000,
            'payment_type' => PaymentType::Dp,
            'status' => BookingStatus::Confirmed,
            'terms_accepted_at' => now(),
            'paid_amount' => 40000,
        ]);

        $bookingBasket = $this->seedBooking([
            'code' => 'BK-DEMO-0006',
            'field_id' => $fieldBasket->id,
            'user_id' => $user->id,
            'source' => BookingSource::Online,
            'customer_name' => $user->name,
            'customer_phone' => $user->phone,
            'start_at' => $yesterday19,
            'end_at' => $yesterday19->copy()->addHour(),
            'duration_hours' => 1,
            'price_per_hour' => 200000,
            'total_price' => 200000,
            'payment_type' => PaymentType::Full,
            'status' => BookingStatus::Completed,
            'terms_accepted_at' => now()->subDays(2),
            'paid_amount' => 200000,
            'completed_at' => $yesterday19->copy()->addHour(),
        ]);

        $bookingBadmintonDone = $this->seedBooking([
            'code' => 'BK-DEMO-0007',
            'field_id' => $courtBadminton2->id,
            'user_id' => $user->id,
            'source' => BookingSource::Online,
            'customer_name' => $user->name,
            'customer_phone' => $user->phone,
            'start_at' => $yesterday20,
            'end_at' => $yesterday20->copy()->addHour(),
            'duration_hours' => 1,
            'price_per_hour' => 80000,
            'total_price' => 80000,
            'payment_type' => PaymentType::Full,
            'status' => BookingStatus::Completed,
            'terms_accepted_at' => now()->subDays(2),
            'paid_amount' => 80000,
            'completed_at' => $yesterday20->copy()->addHour(),
        ]);

        $bookingVoli = $this->seedBooking([
            'code' => 'BK-DEMO-0008',
            'field_id' => $fieldVoli->id,
            'user_id' => $user->id,
            'source' => BookingSource::Online,
            'customer_name' => $user->name,
            'customer_phone' => $user->phone,
            'start_at' => $tomorrow16,
            'end_at' => $tomorrow16->copy()->addHours(2),
            'duration_hours' => 2,
            'price_per_hour' => 150000,
            'total_price' => 300000,
            'payment_type' => PaymentType::Full,
            'status' => BookingStatus::Confirmed,
            'terms_accepted_at' => now(),
            'paid_amount' => 300000,
        ]);

        $bookingCancelled = $this->seedBooking([
            'code' => 'BK-DEMO-0009',
            'field_id' => $fieldFutsalB->id,
            'user_id' => $user->id,
            'source' => BookingSource::Online,
            'customer_name' => $user->name,
            'customer_phone' => $user->phone,
            'start_at' => $yesterday10,
            'end_at' => $yesterday10->copy()->addHour(),
            'duration_hours' => 1,
            'price_per_hour' => 125000,
            'total_price' => 125000,
            'payment_type' => PaymentType::Full,
            'status' => BookingStatus::Cancelled,
            'cancelled_by' => CancelledBy::User,
            'cancellation_reason' => 'Ada acara keluarga.',
            'cancelled_at' => now()->subDays(2),
            'terms_accepted_at' => now()->subDays(3),
            'paid_amount' => 125000,
        ]);

        $this->seedPayment($bookingFull, PaymentType::Full, 300000, PaymentStatus::Success, $tomorrow8->copy()->subDay());
        $this->seedPayment($bookingDp, PaymentType::Dp, 150000, PaymentStatus::Success, $tomorrow13->copy()->subDay());
        $this->seedPayment($bookingPending, PaymentType::Full, 125000, PaymentStatus::Pending, null);
        $this->seedPayment($bookingBadminton, PaymentType::Dp, 40000, PaymentStatus::Success, $tomorrow18->copy()->subDay());
        $this->seedPayment($bookingBasket, PaymentType::Full, 200000, PaymentStatus::Success, now()->subDays(2));
        $this->seedPayment($bookingBadmintonDone, PaymentType::Full, 80000, PaymentStatus::Success, now()->subDays(2));
        $this->seedPayment($bookingVoli, PaymentType::Full, 300000, PaymentStatus::Success, now()->subDay());
        $cancelledPayment = $this->seedPayment($bookingCancelled, PaymentType::Full, 125000, PaymentStatus::Success, now()->subDays(3));

        Refund::updateOrCreate(
            ['refund_key' => 'REF-DEMO-0009'],
            [
                'booking_id' => $bookingCancelled->id,
                'payment_id' => $cancelledPayment->id,
                'amount' => 112500,
                'reason' => 'Pembatalan oleh pengguna lebih dari 30 menit setelah pembayaran.',
                'trigger' => RefundTrigger::UserCancellation,
                'status' => RefundStatus::Success,
                'processed_at' => now()->subDays(2),
            ],
        );

        Review::updateOrCreate(
            ['booking_id' => $bookingBasket->id],
            [
                'venue_id' => $venueSurabaya->id,
                'user_id' => $user->id,
                'rating' => 5,
                'comment' => 'Lapangan bersih, pencahayaan bagus, dan staf ramah. Pasti kembali lagi.',
            ],
        );

        Review::updateOrCreate(
            ['booking_id' => $bookingBadmintonDone->id],
            [
                'venue_id' => $venueBadminton->id,
                'user_id' => $user->id,
                'rating' => 4,
                'comment' => 'Karpet nyaman dan ruang tunggu luas. Parkir sedikit penuh saat akhir pekan.',
            ],
        );

        OwnerPayout::updateOrCreate(
            ['reference' => 'TRF-DEMO-0001'],
            [
                'owner_id' => $owner->id,
                'amount' => 100000,
                'paid_at' => today(),
                'notes' => 'Payout demo.',
                'created_by' => $admin->id,
            ],
        );

        VenueApproval::updateOrCreate(
            ['venue_id' => $venueFutsal->id, 'action' => ApprovalAction::Approved],
            ['admin_id' => $admin->id, 'reason' => 'Data venue lengkap.'],
        );

        AuditLog::updateOrCreate(
            ['action' => 'venue.approved', 'object_type' => Venue::class, 'object_id' => $venueFutsal->id],
            ['admin_id' => $admin->id, 'reason' => 'Data venue lengkap.'],
        );
    }

    private function seedVenuePhoto(Venue $venue, string $path, bool $primary): void
    {
        VenuePhoto::updateOrCreate(
            ['venue_id' => $venue->id, 'path' => $path],
            ['sort_order' => 0, 'is_primary' => $primary, 'status' => 'active'],
        );
    }

    private function seedField(Venue $venue, int $sportId, string $name, int $price, string $photoPath): Field
    {
        $field = Field::updateOrCreate(
            ['venue_id' => $venue->id, 'name' => $name],
            [
                'sport_id' => $sportId,
                'description' => 'Lapangan '.$name.' dengan fasilitas lengkap.',
                'price_per_hour' => $price,
                'is_active' => true,
            ],
        );

        foreach (range(0, 6) as $day) {
            OperatingHour::updateOrCreate(
                ['field_id' => $field->id, 'day_of_week' => $day],
                ['open_time' => '08:00', 'close_time' => '22:00', 'is_closed' => false],
            );
        }

        FieldPhoto::updateOrCreate(
            ['field_id' => $field->id, 'path' => $photoPath],
            ['sort_order' => 0, 'is_primary' => true],
        );

        return $field;
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function seedBooking(array $attributes): Booking
    {
        $booking = Booking::updateOrCreate(['code' => $attributes['code']], $attributes);

        $booking->slots()->delete();

        if ($booking->isActive()) {
            $cursor = $booking->start_at->copy();

            while ($cursor->lt($booking->end_at)) {
                BookingSlot::updateOrCreate(
                    ['field_id' => $booking->field_id, 'slot_at' => $cursor->copy()],
                    ['booking_id' => $booking->id, 'created_at' => now()],
                );

                $cursor->addHour();
            }
        }

        return $booking;
    }

    private function seedPayment(
        Booking $booking,
        PaymentType $type,
        int $amount,
        PaymentStatus $status,
        mixed $paidAt,
    ): Payment {
        return Payment::updateOrCreate(
            ['order_id' => 'DEMO-'.$booking->code.'-'.$type->value],
            [
                'booking_id' => $booking->id,
                'type' => $type,
                'amount' => $amount,
                'status' => $status,
                'gateway' => 'fake',
                'paid_at' => $paidAt,
                'expires_at' => $booking->expires_at,
            ],
        );
    }
}
