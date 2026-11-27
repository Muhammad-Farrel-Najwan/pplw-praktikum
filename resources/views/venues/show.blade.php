@extends('layouts.app')

@section('title', $venue->name.' — BookArena')
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($venue->description ?? $venue->address), 150))

@section('content')
    <div class="mx-auto w-full max-w-7xl px-4 pt-6 sm:px-6 lg:px-8">
        <nav class="flex items-center gap-2 text-xs text-ink-400">
            <a href="{{ route('home') }}" class="hover:text-brand-600">Beranda</a>
            <span>/</span>
            <a href="{{ route('venues.index') }}" class="hover:text-brand-600">Lapangan</a>
            <span>/</span>
            <span class="text-ink-600">{{ $venue->name }}</span>
        </nav>
    </div>

    <div class="mx-auto grid w-full max-w-7xl gap-8 px-4 py-6 sm:px-6 lg:grid-cols-[1fr_380px] lg:px-8">
        <div class="min-w-0">
            <div class="overflow-hidden rounded-3xl border border-ink-200 bg-ink-100">
                @if ($venue->primaryPhotoUrl())
                    <img src="{{ $venue->primaryPhotoUrl() }}" alt="{{ $venue->name }}" class="aspect-[16/9] w-full object-cover">
                @else
                    <div class="grid aspect-[16/9] place-items-center bg-gradient-to-br from-brand-600 to-ink-900 text-3xl font-bold text-white">{{ $venue->name }}</div>
                @endif
            </div>

            @if ($venue->activePhotos->count() > 1)
                <div class="mt-3 grid grid-cols-5 gap-2">
                    @foreach ($venue->activePhotos->take(5) as $photo)
                        <img src="{{ $photo->url() }}" alt="{{ $venue->name }}" class="aspect-square rounded-xl object-cover" loading="lazy">
                    @endforeach
                </div>
            @endif

            <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h1 class="text-2xl font-black tracking-tight text-ink-900 sm:text-3xl">{{ $venue->name }}</h1>
                        @if ($venue->status !== \App\Enums\VenueStatus::Published)
                            <span class="badge {{ $venue->status->badgeClasses() }}">{{ $venue->status->label() }}</span>
                        @endif
                    </div>
                    <p class="mt-1 text-sm text-ink-500">{{ $venue->address }}, {{ $venue->city->name }}, {{ $venue->city->province->name }}</p>
                    <div class="mt-2 flex items-center gap-3 text-sm">
                        <span class="inline-flex items-center gap-1 font-semibold text-amber-600">★ {{ $reviewCount > 0 ? number_format((float) $averageRating, 1) : 'Baru' }}</span>
                        <span class="text-ink-400">·</span>
                        <span class="text-ink-500">{{ $reviewCount }} review</span>
                        <span class="text-ink-400">·</span>
                        <span class="text-ink-500">{{ $venue->activeFields->count() }} lapangan aktif</span>
                    </div>
                </div>
            </div>

            <div class="mt-8 space-y-8">
                <section class="card card-body">
                    <h2 class="text-lg font-bold text-ink-900">Tentang venue</h2>
                    <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-ink-600">{{ $venue->description ?? 'Belum ada deskripsi venue.' }}</p>

                    @php($facilities = $venue->activeFields->flatMap->facilities->unique('id'))
                    @if ($facilities->isNotEmpty())
                        <div class="mt-5">
                            <p class="text-sm font-semibold text-ink-900">Fasilitas</p>
                            <div class="mt-2 flex flex-wrap gap-2">
                                @foreach ($facilities as $facility)
                                    <span class="badge bg-brand-50 text-brand-700">{{ $facility->name }}</span>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </section>

                <section>
                    <div class="flex items-end justify-between gap-3">
                        <div>
                            <h2 class="text-lg font-bold text-ink-900">Pilih lapangan</h2>
                            <p class="text-sm text-ink-500">Harga per jam dan jadwal operasional masing-masing lapangan.</p>
                        </div>
                    </div>

                    <div class="mt-4 space-y-4">
                        @forelse ($venue->activeFields as $field)
                            <div class="card">
                                <div class="card-body">
                                    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                                        <div class="min-w-0">
                                            <div class="flex flex-wrap items-center gap-2">
                                                <h3 class="font-bold text-ink-900">{{ $field->name }}</h3>
                                                <span class="badge bg-ink-100 text-ink-600">{{ $field->sport->name }}</span>
                                            </div>
                                            <p class="mt-1 text-sm text-ink-500">{{ $field->description ?? 'Lapangan siap digunakan.' }}</p>

                                            @if ($field->facilities->isNotEmpty())
                                                <div class="mt-3 flex flex-wrap gap-1.5">
                                                    @foreach ($field->facilities as $facility)
                                                        <span class="badge bg-ink-50 text-ink-600">{{ $facility->name }}</span>
                                                    @endforeach
                                                </div>
                                            @endif

                                            @php($hours = $field->operatingHours)
                                            @php($uniform = $hours->count() === 7 && $hours->where('is_closed', false)->count() === 7 && $hours->pluck('open_time')->unique()->count() === 1 && $hours->pluck('close_time')->unique()->count() === 1)
                                            <p class="mt-3 text-xs text-ink-500">
                                                @if ($uniform)
                                                    Setiap hari {{ substr($hours->first()->open_time, 0, 5) }}–{{ substr($hours->first()->close_time, 0, 5) }}
                                                @else
                                                    Jam operasional berbeda per hari
                                                @endif
                                            </p>
                                        </div>
                                        <div class="shrink-0 text-left sm:text-right">
                                            <p class="text-xl font-black text-ink-900">Rp {{ number_format($field->price_per_hour, 0, ',', '.') }}<span class="text-xs font-normal text-ink-400">/jam</span></p>
                                            <button type="button" class="btn-secondary mt-3" data-select-field="{{ $field->id }}">Pilih lapangan ini</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <x-empty-state title="Belum ada lapangan aktif" description="Venue ini belum memiliki lapangan yang dapat dipesan." />
                        @endforelse
                    </div>
                </section>

                <section>
                    <h2 class="text-lg font-bold text-ink-900">Review pengguna</h2>
                    <div class="mt-4 space-y-4">
                        @forelse ($reviews as $review)
                            <div class="card card-body">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="flex items-center gap-3">
                                        <span class="grid h-9 w-9 place-items-center rounded-full bg-brand-100 text-sm font-bold text-brand-700">{{ mb_substr($review->user->name, 0, 1) }}</span>
                                        <div>
                                            <p class="text-sm font-semibold text-ink-900">{{ $review->user->name }}</p>
                                            <p class="text-xs text-ink-400">{{ $review->created_at->translatedFormat('d M Y') }}</p>
                                        </div>
                                    </div>
                                    <span class="text-sm font-semibold text-amber-600">{{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}</span>
                                </div>
                                @if ($review->comment)
                                    <p class="mt-3 text-sm text-ink-600">{{ $review->comment }}</p>
                                @endif
                                @if ($review->owner_reply)
                                    <div class="mt-3 rounded-xl bg-ink-50 px-4 py-3">
                                        <p class="text-xs font-semibold text-ink-700">Balasan pemilik</p>
                                        <p class="mt-1 text-sm text-ink-600">{{ $review->owner_reply }}</p>
                                    </div>
                                @endif
                            </div>
                        @empty
                            <x-empty-state title="Belum ada review" description="Review muncul setelah pengguna menyelesaikan booking." />
                        @endforelse
                    </div>
                </section>
            </div>
        </div>

        <aside class="lg:sticky lg:top-24 lg:self-start">
            <div class="card overflow-hidden">
                <div class="bg-ink-950 px-5 py-4 text-white">
                    <p class="text-sm font-semibold">Pesan lapangan</p>
                    <p class="mt-0.5 text-xs text-ink-300">Slot ditahan 5 menit setelah reservasi.</p>
                </div>

                @auth
                    <form id="booking-form" method="POST" action="{{ route('bookings.store') }}" class="space-y-4 p-5" data-availability-url="{{ route('venues.availability', $venue) }}" data-dp-minimum-hours="{{ config('platform.booking.dp_minimum_hours_before_start') }}">
                        @csrf

                        <div>
                            <label for="booking-field" class="form-label">Lapangan</label>
                            <select id="booking-field" name="field_id" required class="form-input">
                                @foreach ($venue->activeFields as $field)
                                    <option value="{{ $field->id }}" data-price="{{ $field->price_per_hour }}" @selected(old('field_id') == $field->id)>{{ $field->name }} — {{ $field->sport->name }}</option>
                                @endforeach
                            </select>
                            @error('field_id') <p class="form-error">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="booking-date" class="form-label">Tanggal</label>
                            <input id="booking-date" name="date" type="date" required value="{{ old('date') }}" min="{{ now()->toDateString() }}" max="{{ now()->addDays(30)->toDateString() }}" class="form-input">
                            @error('date') <p class="form-error">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="booking-start-time" class="form-label">Jam mulai</label>
                            <select id="booking-start-time" name="start_time" required class="form-input">
                                <option value="">Pilih tanggal & lapangan</option>
                            </select>
                            @error('start_time') <p class="form-error">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="booking-duration" class="form-label">Durasi</label>
                            <select id="booking-duration" name="duration_hours" required class="form-input">
                                @for ($hour = 1; $hour <= 6; $hour++)
                                    <option value="{{ $hour }}" @selected((int) old('duration_hours', 1) === $hour)>{{ $hour }} jam</option>
                                @endfor
                            </select>
                            @error('duration_hours') <p class="form-error">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <p class="form-label">Tipe pembayaran</p>
                            <div class="space-y-2">
                                <label class="flex items-start gap-2 rounded-xl border border-ink-200 px-3 py-2.5 text-sm">
                                    <input id="payment-full" type="radio" name="payment_type" value="full" @checked(old('payment_type', 'full') === 'full') class="mt-0.5 text-brand-600">
                                    <span><strong class="block text-ink-900">Bayar penuh 100%</strong><span class="text-xs text-ink-500">Langsung lunas.</span></span>
                                </label>
                                <label class="flex items-start gap-2 rounded-xl border border-ink-200 px-3 py-2.5 text-sm">
                                    <input id="payment-dp" type="radio" name="payment_type" value="dp" @checked(old('payment_type') === 'dp') class="mt-0.5 text-brand-600">
                                    <span><strong class="block text-ink-900">DP 50%</strong><span class="text-xs text-ink-500">Sisa dilunasi maksimal 2 jam sebelum main.</span></span>
                                </label>
                            </div>
                            <p id="dp-note" class="mt-2 hidden text-xs font-medium text-amber-700">DP tidak tersedia untuk booking ≤ 2 jam sebelum jam mulai.</p>
                            @error('payment_type') <p class="form-error">{{ $message }}</p> @enderror
                        </div>

                        <div class="rounded-xl bg-brand-50 px-4 py-3">
                            <div class="flex items-center justify-between text-sm">
                                <span class="text-ink-600">Total</span>
                                <span id="booking-total" class="text-lg font-black text-brand-700">Rp 0</span>
                            </div>
                        </div>

                        <label class="flex items-start gap-2 text-xs text-ink-500">
                            <input type="checkbox" name="terms" value="1" required class="mt-0.5 rounded border-ink-300 text-brand-600">
                            <span>Saya menyetujui <a href="{{ route('terms') }}" target="_blank" class="font-semibold text-brand-600 underline">syarat & ketentuan</a> serta kebijakan pembatalan/refund.</span>
                        </label>

                        <button type="submit" class="btn-primary w-full">Lanjut ke pembayaran</button>
                    </form>
                @else
                    <div class="p-5">
                        <p class="text-sm text-ink-600">Masuk terlebih dahulu untuk memesan lapangan ini.</p>
                        <a href="{{ route('login') }}" class="btn-primary mt-4 w-full">Masuk untuk memesan</a>
                        <a href="{{ route('register') }}" class="btn-secondary mt-2 w-full">Buat akun baru</a>
                    </div>
                @endauth
            </div>

            <div class="mt-4 rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-xs text-amber-800">
                <p class="font-semibold">Kebijakan pembatalan</p>
                <p class="mt-1">Refund 100% dalam 30 menit setelah pembayaran. Setelah itu dipotong 10% hingga batas H-1.</p>
            </div>
        </aside>
    </div>
@endsection

@push('scripts')
    @auth
        <script>
            const bookingForm = document.getElementById('booking-form');

            if (bookingForm) {
                const fieldSelect = document.getElementById('booking-field');
                const dateInput = document.getElementById('booking-date');
                const timeSelect = document.getElementById('booking-start-time');
                const durationSelect = document.getElementById('booking-duration');
                const dpRadio = document.getElementById('payment-dp');
                const fullRadio = document.getElementById('payment-full');
                const dpNote = document.getElementById('dp-note');
                const totalLabel = document.getElementById('booking-total');
                const availabilityUrl = bookingForm.dataset.availabilityUrl;
                const dpMinimumHours = Number(bookingForm.dataset.dpMinimumHours || 2);

                const updateTotal = () => {
                    const price = Number(fieldSelect.selectedOptions[0]?.dataset.price || 0);
                    const duration = Number(durationSelect.value || 1);
                    totalLabel.textContent = 'Rp ' + (price * duration).toLocaleString('id-ID');
                };

                const updateDpAvailability = () => {
                    if (!dateInput.value || !timeSelect.value) {
                        return;
                    }

                    const start = new Date(dateInput.value + 'T' + timeSelect.value + ':00');
                    const diffHours = (start.getTime() - Date.now()) / 3600000;
                    const allowed = diffHours > dpMinimumHours;

                    dpRadio.disabled = !allowed;
                    dpNote.classList.toggle('hidden', allowed);

                    if (!allowed && dpRadio.checked) {
                        fullRadio.checked = true;
                    }
                };

                const loadSlots = async () => {
                    if (!fieldSelect.value || !dateInput.value) {
                        return;
                    }

                    timeSelect.innerHTML = '<option value="">Memuat slot...</option>';

                    try {
                        const response = await fetch(availabilityUrl + '?field_id=' + encodeURIComponent(fieldSelect.value) + '&date=' + encodeURIComponent(dateInput.value));
                        const data = await response.json();
                        const available = data.slots.filter((slot) => slot.available);

                        timeSelect.innerHTML = '<option value="">Pilih jam</option>';

                        available.forEach((slot) => {
                            const option = document.createElement('option');
                            option.value = slot.start.slice(11, 16);
                            option.textContent = slot.label;
                            timeSelect.appendChild(option);
                        });

                        if (available.length === 0) {
                            timeSelect.innerHTML = '<option value="">Tidak ada slot tersedia</option>';
                        }
                    } catch (error) {
                        timeSelect.innerHTML = '<option value="">Gagal memuat slot</option>';
                    }

                    updateDpAvailability();
                };

                fieldSelect.addEventListener('change', () => {
                    updateTotal();
                    loadSlots();
                });
                dateInput.addEventListener('change', loadSlots);
                timeSelect.addEventListener('change', updateDpAvailability);
                durationSelect.addEventListener('change', updateTotal);

                document.querySelectorAll('[data-select-field]').forEach((button) => {
                    button.addEventListener('click', () => {
                        fieldSelect.value = button.dataset.selectField;
                        updateTotal();
                        loadSlots();
                        bookingForm.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    });
                });

                updateTotal();
            }
        </script>
    @endauth
@endpush
