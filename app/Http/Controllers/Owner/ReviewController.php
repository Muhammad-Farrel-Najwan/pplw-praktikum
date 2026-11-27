<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Services\NotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function index(Request $request): View
    {
        $reviews = Review::query()
            ->whereHas('venue', fn ($query) => $query->where('owner_id', $request->user()->id))
            ->with(['venue', 'user', 'booking'])
            ->latest()
            ->paginate(10);

        return view('owner.reviews.index', [
            'reviews' => $reviews,
        ]);
    }

    public function reply(Request $request, Review $review, NotificationService $notifications): RedirectResponse
    {
        Gate::authorize('reply', $review);

        $validated = $request->validate([
            'owner_reply' => ['required', 'string', 'max:1000'],
        ]);

        $review->update([
            'owner_reply' => $validated['owner_reply'],
            'owner_replied_at' => now(),
        ]);

        $notifications->ownerReply($review->booking);

        return back()->with('status', 'Balasan review berhasil dikirim.');
    }
}
