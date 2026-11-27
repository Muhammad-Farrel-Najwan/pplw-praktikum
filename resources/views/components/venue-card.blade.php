@props(['venue'])

<a href="{{ route('venues.show', $venue) }}" class="group overflow-hidden rounded-2xl border border-ink-200 bg-white shadow-sm transition hover:-translate-y-0.5 hover:shadow-lg">
    <div class="relative aspect-[16/10] overflow-hidden bg-ink-100">
        @if ($venue->primaryPhotoUrl())
            <img src="{{ $venue->primaryPhotoUrl() }}" alt="{{ $venue->name }}" class="h-full w-full object-cover transition duration-300 group-hover:scale-105" loading="lazy">
        @else
            <div class="grid h-full place-items-center bg-gradient-to-br from-brand-600 to-ink-900 px-4 text-center text-xl font-bold text-white">{{ $venue->name }}</div>
        @endif
        <span class="absolute left-3 top-3 rounded-full bg-white/90 px-2.5 py-1 text-xs font-semibold text-ink-800 backdrop-blur">{{ $venue->city->name }}</span>
        @if ($venue->status !== \App\Enums\VenueStatus::Published)
            <span class="absolute right-3 top-3 badge {{ $venue->status->badgeClasses() }}">{{ $venue->status->label() }}</span>
        @endif
    </div>
    <div class="p-4">
        <div class="flex items-start justify-between gap-3">
            <h3 class="line-clamp-1 font-bold text-ink-900">{{ $venue->name }}</h3>
            <div class="flex shrink-0 items-center gap-1 text-xs font-semibold text-amber-600">
                <span>★</span>
                <span>{{ ($venue->reviews_count ?? 0) > 0 ? number_format((float) $venue->reviews_avg_rating, 1) : 'Baru' }}</span>
            </div>
        </div>
        <p class="mt-1 line-clamp-1 text-sm text-ink-500">{{ $venue->address }}</p>
        <div class="mt-3 flex flex-wrap gap-1.5">
            @foreach ($venue->activeFields->pluck('sport.name')->filter()->unique()->take(3) as $sportName)
                <span class="badge bg-ink-100 text-ink-600">{{ $sportName }}</span>
            @endforeach
        </div>
        <div class="mt-4 flex items-center justify-between border-t border-ink-100 pt-3">
            <div>
                <p class="text-xs text-ink-400">Mulai dari</p>
                <p class="font-bold text-ink-900">Rp {{ number_format($venue->activeFields->min('price_per_hour') ?? 0, 0, ',', '.') }}<span class="text-xs font-normal text-ink-400">/jam</span></p>
            </div>
            <span class="text-sm font-semibold text-brand-600">Pesan →</span>
        </div>
    </div>
</a>
