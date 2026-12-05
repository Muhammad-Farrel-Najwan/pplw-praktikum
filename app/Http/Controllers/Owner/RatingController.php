<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Lapangan;
use App\Models\Rating;
use App\Models\Venue;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RatingController extends Controller
{
    public function index(Request $request): View
    {
        $venues = Venue::query()
            ->where('owner_id', auth()->id())
            ->orderBy('nama')
            ->get();

        $venueId = $request->integer('venue_id') ?: null;
        $venueTerpilih = null;

        if ($venueId !== null) {
            $venueTerpilih = $venues->firstWhere('id', $venueId);
            abort_if($venueTerpilih === null, 404);
        }

        $lapanganIds = Lapangan::query()
            ->whereIn('venue_id', $venues->pluck('id'))
            ->when($venueTerpilih !== null, fn ($query) => $query->where('venue_id', $venueTerpilih->id))
            ->pluck('id');

        $ratingQuery = Rating::query()->whereIn('lapangan_id', $lapanganIds);
        $jumlahRating = (clone $ratingQuery)->count();
        $ratingRata = $jumlahRating > 0 ? round((float) (clone $ratingQuery)->avg('nilai'), 1) : null;

        $rating = $ratingQuery
            ->with(['lapangan.venue', 'users', 'transaksi'])
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('owner.rating.index', [
            'rating' => $rating,
            'venues' => $venues,
            'venueTerpilih' => $venueTerpilih,
            'ratingRata' => $ratingRata,
            'jumlahRating' => $jumlahRating,
            'filters' => ['venue_id' => $venueId],
        ]);
    }
}
