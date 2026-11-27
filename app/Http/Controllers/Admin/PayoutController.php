<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\OwnerPayout;
use App\Models\User;
use App\Services\AuditLogger;
use App\Services\OwnerEarningsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PayoutController extends Controller
{
    public function index(Request $request, OwnerEarningsService $earnings): View
    {
        $owners = User::query()
            ->where('role', UserRole::Owner->value)
            ->orderBy('name')
            ->get()
            ->map(fn (User $owner) => [
                'owner' => $owner,
                'balance' => $earnings->summary($owner)['balance'],
            ]);

        return view('admin.payouts.index', [
            'payouts' => OwnerPayout::query()->with(['owner', 'creator'])->latest('paid_at')->paginate(15),
            'owners' => $owners,
        ]);
    }

    public function store(
        Request $request,
        OwnerEarningsService $earnings,
        AuditLogger $audit,
    ): RedirectResponse {
        $validated = $request->validate([
            'owner_id' => ['required', 'integer', 'exists:users,id'],
            'amount' => ['required', 'integer', 'min:1'],
            'paid_at' => ['required', 'date'],
            'reference' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $owner = User::query()->whereKey($validated['owner_id'])->where('role', UserRole::Owner->value)->firstOrFail();
        $balance = $earnings->summary($owner)['balance'];

        if ($validated['amount'] > $balance) {
            return back()->withInput()->with('error', 'Nominal payout melebihi saldo owner (Rp'.number_format($balance, 0, ',', '.').').');
        }

        $payout = OwnerPayout::create([
            'owner_id' => $owner->id,
            'amount' => $validated['amount'],
            'paid_at' => $validated['paid_at'],
            'reference' => $validated['reference'],
            'notes' => $validated['notes'] ?? null,
            'created_by' => $request->user()->id,
        ]);

        $audit->log($request->user(), 'payout.created', $payout, 'Payout manual dicatat.');

        return back()->with('status', 'Payout berhasil dicatat.');
    }
}
