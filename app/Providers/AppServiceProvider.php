<?php

namespace App\Providers;

use App\Models\Booking;
use App\Models\Field;
use App\Models\Review;
use App\Models\Venue;
use App\Policies\BookingPolicy;
use App\Policies\FieldPolicy;
use App\Policies\ReviewPolicy;
use App\Policies\VenuePolicy;
use App\Services\Otp\LogSmsSender;
use App\Services\Otp\SmsSender;
use App\Services\Payments\FakeGateway;
use App\Services\Payments\MidtransGateway;
use App\Services\Payments\PaymentGateway;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(PaymentGateway::class, function (): PaymentGateway {
            return config('platform.payment.gateway') === 'midtrans'
                ? new MidtransGateway
                : new FakeGateway;
        });

        $this->app->bind(SmsSender::class, LogSmsSender::class);
    }

    public function boot(): void
    {
        Gate::policy(Venue::class, VenuePolicy::class);
        Gate::policy(Field::class, FieldPolicy::class);
        Gate::policy(Booking::class, BookingPolicy::class);
        Gate::policy(Review::class, ReviewPolicy::class);

        RateLimiter::for('login', function (Request $request): Limit {
            return Limit::perMinute(5)->by(Str::lower((string) $request->input('email')).'|'.$request->ip());
        });

        RateLimiter::for('otp', function (Request $request): Limit {
            return Limit::perMinute(3)->by((string) ($request->user()?->id ?? $request->ip()));
        });

        RateLimiter::for('booking', function (Request $request): Limit {
            return Limit::perMinute(10)->by((string) ($request->user()?->id ?? $request->ip()));
        });
    }
}
