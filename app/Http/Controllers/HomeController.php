<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Field;
use App\Models\Province;
use App\Models\Sport;
use App\Models\Venue;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $venues = Venue::query()
            ->published()
            ->whereHas('activeFields')
            ->with(['city.province', 'photos', 'activeFields.sport'])
            ->withAvg('visibleReviews as reviews_avg_rating', 'rating')
            ->withCount('visibleReviews as reviews_count')
            ->latest('published_at')
            ->limit(6)
            ->get();

        return view('home', [
            'venues' => $venues,
            'sports' => Sport::query()->active()->orderBy('name')->get(),
            'provinces' => Province::query()->with('cities')->orderBy('name')->get(),
            'venueCount' => Venue::query()->published()->count(),
            'fieldCount' => Field::query()->active()->whereHas('venue', fn ($query) => $query->published())->count(),
            'bookingCount' => Booking::query()->whereIn('status', ['confirmed', 'completed'])->count(),
        ]);
    }
}
