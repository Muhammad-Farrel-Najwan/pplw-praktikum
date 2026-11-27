<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Services\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class FakePaymentController extends Controller
{
    public function show(Payment $payment): View
    {
        $this->authorizePayment($payment);

        return view('payments.fake', [
            'payment' => $payment,
            'booking' => $payment->booking,
        ]);
    }

    public function complete(Payment $payment, PaymentService $paymentService): RedirectResponse
    {
        $this->authorizePayment($payment);

        $paymentService->markSuccess($payment, [
            'gateway' => 'fake',
            'transaction_status' => 'settlement',
            'transaction_id' => 'FAKE-'.$payment->order_id,
        ]);

        return redirect()
            ->route('bookings.show', $payment->booking)
            ->with('status', 'Pembayaran simulasi berhasil. Booking telah dikonfirmasi.');
    }

    private function authorizePayment(Payment $payment): void
    {
        $user = request()->user();
        $booking = $payment->booking;

        abort_if($user === null, 403);
        abort_unless($user->isAdmin() || $booking->user_id === $user->id, 403);
        abort_if($payment->isSuccess(), 404);
    }
}
