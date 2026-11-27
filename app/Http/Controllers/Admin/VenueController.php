<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ChangeRequestStatus;
use App\Enums\VenueStatus;
use App\Http\Controllers\Controller;
use App\Models\Venue;
use App\Services\SuspendService;
use App\Services\VenuePublicationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VenueController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();
        $search = $request->string('q')->toString();

        $query = Venue::query()
            ->with(['owner', 'city.province', 'photos'])
            ->withCount(['fields', 'bookings'])
            ->latest();

        if ($status !== '') {
            $query->where('status', $status);
        }

        if ($search !== '') {
            $query->where(function ($builder) use ($search): void {
                $builder->where('name', 'like', '%'.$search.'%')
                    ->orWhereHas('owner', fn ($ownerQuery) => $ownerQuery->where('name', 'like', '%'.$search.'%'));
            });
        }

        return view('admin.venues.index', [
            'venues' => $query->paginate(15)->withQueryString(),
            'status' => $status,
            'search' => $search,
            'statuses' => VenueStatus::cases(),
        ]);
    }

    public function show(Venue $venue): View
    {
        $venue->load([
            'owner',
            'city.province',
            'photos',
            'fields.sport',
            'approvals.admin',
            'changeRequests.requester',
            'changeRequests.reviewer',
        ]);

        return view('admin.venues.show', [
            'venue' => $venue,
            'pendingChange' => $venue->changeRequests->firstWhere('status', ChangeRequestStatus::Pending),
        ]);
    }

    public function approve(Request $request, Venue $venue, VenuePublicationService $publication): RedirectResponse
    {
        $publication->approve($venue, $request->user());

        return back()->with('status', 'Venue disetujui dan tayang.');
    }

    public function reject(Request $request, Venue $venue, VenuePublicationService $publication): RedirectResponse
    {
        $validated = $request->validate([
            'reason' => ['required', 'string', 'max:1000'],
        ]);

        $publication->reject($venue, $request->user(), $validated['reason']);

        return back()->with('status', 'Venue ditolak dengan alasan yang dicatat.');
    }

    public function suspend(Request $request, Venue $venue, SuspendService $suspend): RedirectResponse
    {
        $validated = $request->validate([
            'reason' => ['required', 'string', 'max:1000'],
        ]);

        $suspend->suspendVenue($venue, $request->user(), $validated['reason']);

        return back()->with('status', 'Venue disuspend dan booking aktif dibatalkan dengan refund 100%.');
    }

    public function activate(Request $request, Venue $venue, SuspendService $suspend): RedirectResponse
    {
        $suspend->activateVenue($venue, $request->user());

        return back()->with('status', 'Venue diaktifkan kembali.');
    }
}
