<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Lapangan;
use App\Models\Rating;
use App\Models\Venue;
use Illuminate\View\View;

class RatingController extends Controller
{
    public function index(): View
    {
        $lapanganIds = Lapangan::query()
            ->whereIn('venue_id', Venue::query()->where('owner_id', auth()->id())->pluck('id'))
            ->pluck('id');

        $rating = Rating::query()
            ->whereIn('lapangan_id', $lapanganIds)
            ->with(['lapangan.venue', 'pengguna', 'transaksi'])
            ->latest()
            ->paginate(12);

        return view('owner.rating.index', ['rating' => $rating]);
    }
}
