<?php

namespace App\Http\Controllers;

use App\Models\Venue;
use Illuminate\View\View;

class VenueController extends Controller
{
    public function show(Venue $venue): View
    {
        $user = request()->user();

        $canPreview = $user !== null && ($user->isAdmin() || $venue->owner_id === $user->id);

        if (! $venue->isPublished() && ! $canPreview) {
            abort(404);
        }

        $venue->load([
            'city.province',
            'photos',
            'activePhotos',
            'activeFields.sport',
            'activeFields.photos',
            'activeFields.facilities',
            'activeFields.operatingHours',
        ]);

        $reviews = $venue->visibleReviews()
            ->with('user')
            ->latest()
            ->limit(6)
            ->get();

        return view('venues.show', [
            'venue' => $venue,
            'reviews' => $reviews,
            'averageRating' => $venue->visibleReviews()->avg('rating'),
            'reviewCount' => $venue->visibleReviews()->count(),
        ]);
    }
}
