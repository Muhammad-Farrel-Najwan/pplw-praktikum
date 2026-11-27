@extends('layouts.dashboard')

@section('title', 'Kalender Jadwal')
@section('heading', 'Kalender Jadwal')

@section('content')
    <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-sm text-ink-500">Jadwal semua lapangan Anda dalam satu minggu.</p>
            <p class="mt-1 text-lg font-bold text-ink-900">{{ $weekStart->translatedFormat('d M') }} – {{ $weekEnd->translatedFormat('d M Y') }}</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('owner.calendar.index', ['week' => $weekStart->copy()->subWeek()->toDateString()]) }}" class="btn-secondary text-xs">← Minggu lalu</a>
            <a href="{{ route('owner.calendar.index', ['week' => now()->startOfWeek()->toDateString()]) }}" class="btn-secondary text-xs">Minggu ini</a>
            <a href="{{ route('owner.calendar.index', ['week' => $weekStart->copy()->addWeek()->toDateString()]) }}" class="btn-secondary text-xs">Minggu depan →</a>
        </div>
    </div>

    @if ($fields->isEmpty())
        <x-empty-state title="Belum ada lapangan" description="Tambahkan venue dan lapangan untuk melihat kalender jadwal.">
            <a href="{{ route('owner.venues.create') }}" class="btn-primary">Tambah venue</a>
        </x-empty-state>
    @else
        <div class="overflow-x-auto rounded-2xl border border-ink-200 bg-white shadow-sm">
            <table class="min-w-[1100px] w-full divide-y divide-ink-200 text-sm">
                <thead class="bg-ink-50 text-left text-xs font-semibold uppercase tracking-wide text-ink-500">
                    <tr>
                        <th class="sticky left-0 z-10 min-w-[180px] bg-ink-50 px-4 py-3">Lapangan</th>
                        @for ($dayIndex = 0; $dayIndex < 7; $dayIndex++)
                            @php($day = $weekStart->copy()->addDays($dayIndex))
                            <th class="min-w-[150px] px-3 py-3 {{ $day->isToday() ? 'bg-brand-50 text-brand-700' : '' }}">
                                <span class="block">{{ $day->translatedFormat('D') }}</span>
                                <span class="text-[11px] font-normal normal-case">{{ $day->translatedFormat('d M') }}</span>
                            </th>
                        @endfor
                    </tr>
                </thead>
                <tbody class="divide-y divide-ink-100">
                    @foreach ($fields as $field)
                        <tr>
                            <td class="sticky left-0 z-10 bg-white px-4 py-3">
                                <p class="font-semibold text-ink-900">{{ $field->name }}</p>
                                <p class="text-xs text-ink-500">{{ $field->venue->name }}</p>
                            </td>
                            @for ($dayIndex = 0; $dayIndex < 7; $dayIndex++)
                                @php($day = $weekStart->copy()->addDays($dayIndex))
                                @php($dayBookings = $bookings->where('field_id', $field->id)->filter(fn ($booking) => $booking->start_at->isSameDay($day)))
                                <td class="align-top px-2 py-2 {{ $day->isToday() ? 'bg-brand-50/40' : '' }}">
                                    <div class="space-y-1.5">
                                        @forelse ($dayBookings as $booking)
                                            <a href="{{ route('owner.bookings.show', $booking) }}" class="block rounded-lg border px-2 py-1.5 text-xs transition hover:shadow-sm {{ $booking->status->value === 'cancelled' ? 'border-rose-200 bg-rose-50' : ($booking->status->value === 'pending_payment' ? 'border-amber-200 bg-amber-50' : 'border-brand-200 bg-brand-50') }}">
                                                <p class="font-semibold text-ink-900">{{ $booking->start_at->format('H:i') }}–{{ $booking->end_at->format('H:i') }}</p>
                                                <p class="truncate text-ink-600">{{ $booking->customer_name }}</p>
                                                <p class="truncate text-[10px] text-ink-500">{{ $booking->status->label() }}</p>
                                            </a>
                                        @empty
                                            <p class="px-1 py-2 text-center text-[11px] text-ink-300">—</p>
                                        @endforelse
                                    </div>
                                </td>
                            @endfor
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
