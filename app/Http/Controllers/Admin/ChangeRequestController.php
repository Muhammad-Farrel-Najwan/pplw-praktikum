<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ChangeRequestStatus;
use App\Http\Controllers\Controller;
use App\Models\VenueChangeRequest;
use App\Services\VenuePublicationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ChangeRequestController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();

        $query = VenueChangeRequest::query()
            ->with(['venue.owner', 'venue.city', 'requester', 'reviewer'])
            ->latest();

        if ($status !== '') {
            $query->where('status', $status);
        }

        return view('admin.change-requests.index', [
            'changeRequests' => $query->paginate(15)->withQueryString(),
            'status' => $status,
            'statuses' => ChangeRequestStatus::cases(),
        ]);
    }

    public function approve(
        Request $request,
        VenueChangeRequest $changeRequest,
        VenuePublicationService $publication,
    ): RedirectResponse {
        $publication->approveChange($changeRequest, $request->user());

        return back()->with('status', 'Perubahan venue disetujui dan diterapkan.');
    }

    public function reject(
        Request $request,
        VenueChangeRequest $changeRequest,
        VenuePublicationService $publication,
    ): RedirectResponse {
        $validated = $request->validate([
            'reason' => ['required', 'string', 'max:1000'],
        ]);

        $publication->rejectChange($changeRequest, $request->user(), $validated['reason']);

        return back()->with('status', 'Perubahan venue ditolak.');
    }
}
