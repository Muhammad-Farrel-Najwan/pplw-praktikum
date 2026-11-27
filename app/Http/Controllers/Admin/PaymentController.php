<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PaymentStatus;
use App\Enums\PaymentType;
use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(Request $request): View
    {
        $filters = [
            'status' => $request->string('status')->toString(),
            'type' => $request->string('type')->toString(),
            'q' => $request->string('q')->toString(),
        ];

        $query = Payment::query()
            ->with(['booking.user', 'booking.field.venue'])
            ->latest();

        if ($filters['status'] !== '') {
            $query->where('status', $filters['status']);
        }

        if ($filters['type'] !== '') {
            $query->where('type', $filters['type']);
        }

        if ($filters['q'] !== '') {
            $query->where(function ($builder) use ($filters): void {
                $builder->where('order_id', 'like', '%'.$filters['q'].'%')
                    ->orWhereHas('booking', fn ($bookingQuery) => $bookingQuery->where('code', 'like', '%'.$filters['q'].'%'));
            });
        }

        return view('admin.payments.index', [
            'payments' => $query->paginate(20)->withQueryString(),
            'filters' => $filters,
            'statuses' => PaymentStatus::cases(),
            'types' => PaymentType::cases(),
        ]);
    }
}
