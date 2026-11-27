<?php

namespace App\Http\Controllers;

use App\Models\Province;
use App\Models\Sport;
use App\Models\Venue;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class VenueSearchController extends Controller
{
    public function index(Request $request): View
    {
        $filters = [
            'q' => $request->string('q')->toString(),
            'province_id' => $request->integer('province_id') ?: null,
            'city_id' => $request->integer('city_id') ?: null,
            'sport_id' => $request->integer('sport_id') ?: null,
            'date' => $request->string('date')->toString(),
            'start_time' => $request->string('start_time')->toString(),
            'max_price' => $request->integer('max_price') ?: null,
        ];

        $query = Venue::query()
            ->published()
            ->whereHas('activeFields')
            ->with(['city.province', 'photos', 'activeFields.sport'])
            ->withAvg('visibleReviews as reviews_avg_rating', 'rating')
            ->withCount('visibleReviews as reviews_count');

        if ($filters['q'] !== '') {
            $search = '%'.mb_strtolower($filters['q']).'%';
            $query->where(function (Builder $builder) use ($search): void {
                $builder->whereRaw('LOWER(name) LIKE ?', [$search])
                    ->orWhereRaw('LOWER(address) LIKE ?', [$search])
                    ->orWhereHas('city', fn (Builder $cityQuery) => $cityQuery->whereRaw('LOWER(name) LIKE ?', [$search]));
            });
        }

        if ($filters['province_id'] !== null) {
            $query->whereHas('city', fn (Builder $cityQuery) => $cityQuery->where('province_id', $filters['province_id']));
        }

        if ($filters['city_id'] !== null) {
            $query->where('city_id', $filters['city_id']);
        }

        if ($filters['sport_id'] !== null) {
            $query->whereHas('activeFields', fn (Builder $fieldQuery) => $fieldQuery->where('sport_id', $filters['sport_id']));
        }

        if ($filters['max_price'] !== null) {
            $query->whereHas('activeFields', fn (Builder $fieldQuery) => $fieldQuery->where('price_per_hour', '<=', $filters['max_price']));
        }

        if ($filters['date'] !== '' && $filters['start_time'] !== '') {
            $start = Carbon::parse($filters['date'].' '.$filters['start_time']);
            $end = $start->copy()->addHour();

            if ($start->isFuture()) {
                $query->whereHas('activeFields', function (Builder $fieldQuery) use ($start, $end): void {
                    $fieldQuery
                        ->whereHas('operatingHours', function (Builder $hourQuery) use ($start, $end): void {
                            $hourQuery->where('day_of_week', $start->dayOfWeek)
                                ->where('is_closed', false)
                                ->where('open_time', '<=', $start->format('H:i:s'))
                                ->where('close_time', '>=', $end->format('H:i:s'));
                        })
                        ->whereDoesntHave('closures', fn (Builder $closureQuery) => $closureQuery
                            ->where('start_at', '<', $end)
                            ->where('end_at', '>', $start))
                        ->whereDoesntHave('bookings', fn (Builder $bookingQuery) => $bookingQuery
                            ->active()
                            ->where('start_at', '<', $end)
                            ->where('end_at', '>', $start))
                        ->whereDoesntHave('bookingSlots', fn (Builder $slotQuery) => $slotQuery
                            ->where('slot_at', '>=', $start)
                            ->where('slot_at', '<', $end));
                });
            }
        }

        return view('venues.index', [
            'venues' => $query->latest('published_at')->paginate(12)->withQueryString(),
            'filters' => $filters,
            'sports' => Sport::query()->active()->orderBy('name')->get(),
            'provinces' => Province::query()->with('cities')->orderBy('name')->get(),
        ]);
    }
}
