<?php

namespace App\Http\Controllers\Admin;

use App\Enums\RefundStatus;
use App\Http\Controllers\Controller;
use App\Models\Refund;
use App\Services\AuditLogger;
use App\Services\NotificationService;
use App\Services\RefundService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RefundController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();

        $query = Refund::query()
            ->with(['booking.user', 'booking.field.venue', 'payment'])
            ->latest();

        if ($status !== '') {
            $query->where('status', $status);
        }

        return view('admin.refunds.index', [
            'refunds' => $query->paginate(20)->withQueryString(),
            'status' => $status,
            'statuses' => RefundStatus::cases(),
        ]);
    }

    public function retry(Refund $refund, RefundService $refundService, AuditLogger $audit): RedirectResponse
    {
        $refundService->process($refund);
        $audit->log(request()->user(), 'refund.retried', $refund, 'Refund diproses ulang oleh Admin.');

        return back()->with('status', 'Refund diproses ulang. Status terbaru: '.$refund->fresh()->status->label());
    }

    public function manualSuccess(
        Request $request,
        Refund $refund,
        NotificationService $notifications,
        AuditLogger $audit,
    ): RedirectResponse {
        $validated = $request->validate([
            'note' => ['required', 'string', 'max:500'],
        ]);

        $refund->update([
            'status' => RefundStatus::Success,
            'processed_at' => now(),
            'raw_response' => array_merge($refund->raw_response ?? [], [
                'manual' => true,
                'handled_by' => $request->user()->id,
                'note' => $validated['note'],
            ]),
        ]);

        $notifications->refundStatus($refund);
        $audit->log($request->user(), 'refund.manual_success', $refund, $validated['note']);

        return back()->with('status', 'Refund ditandai berhasil secara manual.');
    }
}
