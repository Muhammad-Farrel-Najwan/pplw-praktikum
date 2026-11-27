<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\BookingCancellationController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FakePaymentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MidtransNotificationController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Owner;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\TermsController;
use App\Http\Controllers\VenueAvailabilityController;
use App\Http\Controllers\VenueController;
use App\Http\Controllers\VenueSearchController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/venues', [VenueSearchController::class, 'index'])->name('venues.index');
Route::get('/venues/{venue}', [VenueController::class, 'show'])->name('venues.show');
Route::get('/venues/{venue}/availability', [VenueAvailabilityController::class, 'show'])->name('venues.availability');
Route::get('/terms', [TermsController::class, 'index'])->name('terms');
Route::post('/midtrans/notification', [MidtransNotificationController::class, 'handle'])->name('payments.notification');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:login');
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);
    Route::get('/forgot-password', [ForgotPasswordController::class, 'create'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'store'])->name('password.email');
    Route::get('/reset-password/{token}', [ResetPasswordController::class, 'create'])->name('password.reset');
    Route::post('/reset-password', [ResetPasswordController::class, 'store'])->name('password.store');
});

Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function (): void {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::post('/bookings', [BookingController::class, 'store'])->middleware('throttle:booking')->name('bookings.store');
    Route::get('/bookings/{booking}', [BookingController::class, 'show'])->name('bookings.show');
    Route::post('/bookings/{booking}/cancel', [BookingCancellationController::class, 'store'])->name('bookings.cancel');
    Route::post('/bookings/{booking}/review', [ReviewController::class, 'store'])->name('bookings.review');

    Route::get('/bookings/{booking}/pay', [PaymentController::class, 'create'])->name('payments.create');
    Route::post('/bookings/{booking}/pay', [PaymentController::class, 'store'])->name('payments.store');
    Route::post('/bookings/{booking}/settle', [PaymentController::class, 'settle'])->name('payments.settle');

    Route::get('/payments/fake/{payment}', [FakePaymentController::class, 'show'])->name('payments.fake');
    Route::post('/payments/fake/{payment}/complete', [FakePaymentController::class, 'complete'])->name('payments.fake.complete');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/otp', [ProfileController::class, 'sendOtp'])->middleware('throttle:otp')->name('profile.otp.send');
    Route::post('/profile/otp/verify', [ProfileController::class, 'verifyOtp'])->name('profile.otp.verify');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markRead'])->name('notifications.read');
});

Route::middleware(['auth', 'role:owner'])->prefix('owner')->name('owner.')->group(function (): void {
    Route::get('/', [Owner\DashboardController::class, 'index'])->name('dashboard');

    Route::get('/venues', [Owner\VenueController::class, 'index'])->name('venues.index');
    Route::get('/venues/create', [Owner\VenueController::class, 'create'])->name('venues.create');
    Route::post('/venues', [Owner\VenueController::class, 'store'])->name('venues.store');
    Route::get('/venues/{venue}', [Owner\VenueController::class, 'show'])->name('venues.show');
    Route::get('/venues/{venue}/edit', [Owner\VenueController::class, 'edit'])->name('venues.edit');
    Route::put('/venues/{venue}', [Owner\VenueController::class, 'update'])->name('venues.update');
    Route::delete('/venues/{venue}', [Owner\VenueController::class, 'destroy'])->name('venues.destroy');
    Route::post('/venues/{venue}/submit', [Owner\VenueController::class, 'submit'])->name('venues.submit');
    Route::post('/venues/{venue}/photos', [Owner\VenueController::class, 'storePhoto'])->name('venues.photos.store');
    Route::delete('/venues/{venue}/photos/{photo}', [Owner\VenueController::class, 'destroyPhoto'])->name('venues.photos.destroy');

    Route::get('/venues/{venue}/fields/create', [Owner\FieldController::class, 'create'])->name('fields.create');
    Route::post('/venues/{venue}/fields', [Owner\FieldController::class, 'store'])->name('fields.store');
    Route::get('/venues/{venue}/fields/{field}/edit', [Owner\FieldController::class, 'edit'])->name('fields.edit');
    Route::put('/venues/{venue}/fields/{field}', [Owner\FieldController::class, 'update'])->name('fields.update');
    Route::delete('/venues/{venue}/fields/{field}', [Owner\FieldController::class, 'destroy'])->name('fields.destroy');
    Route::get('/venues/{venue}/fields/{field}/deactivate', [Owner\FieldController::class, 'deactivate'])->name('fields.deactivate');
    Route::post('/venues/{venue}/fields/{field}/deactivate', [Owner\FieldController::class, 'confirmDeactivate'])->name('fields.deactivate.confirm');
    Route::put('/venues/{venue}/fields/{field}/operating-hours', [Owner\FieldController::class, 'updateOperatingHours'])->name('fields.operating-hours');
    Route::post('/venues/{venue}/fields/{field}/closures', [Owner\FieldController::class, 'storeClosure'])->name('fields.closures.store');
    Route::delete('/venues/{venue}/fields/{field}/closures/{closure}', [Owner\FieldController::class, 'destroyClosure'])->name('fields.closures.destroy');
    Route::post('/venues/{venue}/fields/{field}/photos', [Owner\FieldController::class, 'storePhoto'])->name('fields.photos.store');
    Route::delete('/venues/{venue}/fields/{field}/photos/{photo}', [Owner\FieldController::class, 'destroyPhoto'])->name('fields.photos.destroy');

    Route::get('/calendar', [Owner\CalendarController::class, 'index'])->name('calendar.index');

    Route::get('/bookings', [Owner\BookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/create', [Owner\BookingController::class, 'create'])->name('bookings.create');
    Route::post('/bookings', [Owner\BookingController::class, 'store'])->name('bookings.store');
    Route::get('/bookings/{booking}', [Owner\BookingController::class, 'show'])->name('bookings.show');
    Route::post('/bookings/{booking}/cancel', [Owner\BookingController::class, 'cancel'])->name('bookings.cancel');

    Route::get('/reviews', [Owner\ReviewController::class, 'index'])->name('reviews.index');
    Route::post('/reviews/{review}/reply', [Owner\ReviewController::class, 'reply'])->name('reviews.reply');

    Route::get('/earnings', [Owner\EarningsController::class, 'index'])->name('earnings.index');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

    Route::get('/venues', [Admin\VenueController::class, 'index'])->name('venues.index');
    Route::get('/venues/{venue}', [Admin\VenueController::class, 'show'])->name('venues.show');
    Route::post('/venues/{venue}/approve', [Admin\VenueController::class, 'approve'])->name('venues.approve');
    Route::post('/venues/{venue}/reject', [Admin\VenueController::class, 'reject'])->name('venues.reject');
    Route::post('/venues/{venue}/suspend', [Admin\VenueController::class, 'suspend'])->name('venues.suspend');
    Route::post('/venues/{venue}/activate', [Admin\VenueController::class, 'activate'])->name('venues.activate');

    Route::get('/change-requests', [Admin\ChangeRequestController::class, 'index'])->name('change-requests.index');
    Route::post('/change-requests/{changeRequest}/approve', [Admin\ChangeRequestController::class, 'approve'])->name('change-requests.approve');
    Route::post('/change-requests/{changeRequest}/reject', [Admin\ChangeRequestController::class, 'reject'])->name('change-requests.reject');

    Route::get('/users', [Admin\UserController::class, 'index'])->name('users.index');
    Route::post('/users/{user}/suspend', [Admin\UserController::class, 'suspend'])->name('users.suspend');
    Route::post('/users/{user}/activate', [Admin\UserController::class, 'activate'])->name('users.activate');

    Route::get('/sports', [Admin\SportController::class, 'index'])->name('sports.index');
    Route::post('/sports', [Admin\SportController::class, 'store'])->name('sports.store');
    Route::put('/sports/{sport}', [Admin\SportController::class, 'update'])->name('sports.update');
    Route::delete('/sports/{sport}', [Admin\SportController::class, 'destroy'])->name('sports.destroy');

    Route::get('/facilities', [Admin\FacilityController::class, 'index'])->name('facilities.index');
    Route::post('/facilities', [Admin\FacilityController::class, 'store'])->name('facilities.store');
    Route::put('/facilities/{facility}', [Admin\FacilityController::class, 'update'])->name('facilities.update');
    Route::delete('/facilities/{facility}', [Admin\FacilityController::class, 'destroy'])->name('facilities.destroy');

    Route::get('/bookings', [Admin\BookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/{booking}', [Admin\BookingController::class, 'show'])->name('bookings.show');
    Route::post('/bookings/{booking}/cancel', [Admin\BookingController::class, 'cancel'])->name('bookings.cancel');

    Route::get('/payments', [Admin\PaymentController::class, 'index'])->name('payments.index');

    Route::get('/refunds', [Admin\RefundController::class, 'index'])->name('refunds.index');
    Route::post('/refunds/{refund}/retry', [Admin\RefundController::class, 'retry'])->name('refunds.retry');
    Route::post('/refunds/{refund}/manual-success', [Admin\RefundController::class, 'manualSuccess'])->name('refunds.manual-success');

    Route::get('/payouts', [Admin\PayoutController::class, 'index'])->name('payouts.index');
    Route::post('/payouts', [Admin\PayoutController::class, 'store'])->name('payouts.store');

    Route::get('/audit-logs', [Admin\AuditLogController::class, 'index'])->name('audit-logs.index');

    Route::get('/reviews', [Admin\ReviewController::class, 'index'])->name('reviews.index');
    Route::post('/reviews/{review}/hide', [Admin\ReviewController::class, 'hide'])->name('reviews.hide');
    Route::post('/reviews/{review}/unhide', [Admin\ReviewController::class, 'unhide'])->name('reviews.unhide');
});
