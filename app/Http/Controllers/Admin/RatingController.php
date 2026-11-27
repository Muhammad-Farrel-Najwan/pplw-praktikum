<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rating;
use Illuminate\View\View;

class RatingController extends Controller
{
    public function index(): View
    {
        $rating = Rating::query()
            ->with(['lapangan.venue', 'pengguna', 'transaksi'])
            ->latest()
            ->paginate(15);

        return view('admin.rating.index', ['rating' => $rating]);
    }
}
