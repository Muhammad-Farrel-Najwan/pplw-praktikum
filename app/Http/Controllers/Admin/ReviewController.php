<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function index(): View
    {
        return view('admin.reviews.index', [
            'reviews' => Review::query()
                ->with(['venue', 'user', 'booking'])
                ->latest()
                ->paginate(20),
        ]);
    }

    public function hide(Request $request, Review $review, AuditLogger $audit): RedirectResponse
    {
        $validated = $request->validate([
            'reason' => ['required', 'string', 'max:500'],
        ]);

        $review->update([
            'is_hidden' => true,
            'hidden_by' => $request->user()->id,
            'hidden_reason' => $validated['reason'],
        ]);

        $audit->log($request->user(), 'review.hidden', $review, $validated['reason']);

        return back()->with('status', 'Review disembunyikan.');
    }

    public function unhide(Request $request, Review $review, AuditLogger $audit): RedirectResponse
    {
        $review->update([
            'is_hidden' => false,
            'hidden_by' => null,
            'hidden_reason' => null,
        ]);

        $audit->log($request->user(), 'review.unhidden', $review, 'Review ditampilkan kembali.');

        return back()->with('status', 'Review ditampilkan kembali.');
    }
}
