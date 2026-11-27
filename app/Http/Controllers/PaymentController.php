<?php

namespace App\Http\Controllers;

use App\Enums\PaymentType;
use App\Models\Booking;
use App\Services\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function create(Booking $booking, PaymentService $paymentService): View|RedirectResponse
    {
        $this->authorize('pay', $booking);

        if (! $booking->isPendingPayment()) {
            return redirect()->route('bookings.show', $booking)->with('error', 'Booking ini tidak menunggu pembayaran.');
        }

        $booking->load('field.venue', 'field.sport');

        return view('payments.create', [
            'booking' => $booking,
            'canUseDp' => $paymentService->canUseDp($booking),
            'methods' => config('platform.payment.methods'),
        ]);
    }

    public function store(Request $request, Booking $booking, PaymentService $paymentService): RedirectResponse
    {
        $this->authorize('pay', $booking);

        $validated = $request->validate([
            'payment_type' => ['required', 'in:dp,full'],
            'terms' => ['accepted'],
        ]);

        $payment = $paymentService->createInitialPayment($booking, PaymentType::from($validated['payment_type']));

        return redirect()->to($payment->snap_redirect_url);
    }

    public function settle(Booking $booking, PaymentService $paymentService): RedirectResponse
    {
        $this->authorize('pay', $booking);

        $payment = $paymentService->createSettlementPayment($booking);

        return redirect()->to($payment->snap_redirect_url);
    }
}
