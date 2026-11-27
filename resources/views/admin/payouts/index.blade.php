@extends('layouts.dashboard')

@section('title', 'Payout Owner')
@section('heading', 'Payout Owner')

@section('content')
    <div class="grid gap-6 xl:grid-cols-3">
        <div class="card card-body xl:col-span-1">
            <h3 class="font-bold text-ink-900">Catat payout manual</h3>
            <p class="mt-1 text-sm text-ink-500">Payout mengurangi saldo owner. Nominal tidak boleh melebihi saldo tersedia.</p>

            <form method="POST" action="{{ route('admin.payouts.store') }}" class="mt-4 space-y-3">
                @csrf
                <div>
                    <label class="form-label" for="owner_id">Owner</label>
                    <select id="owner_id" name="owner_id" required class="form-input">
                        <option value="">Pilih owner</option>
                        @foreach ($owners as $row)
                            <option value="{{ $row['owner']->id }}">{{ $row['owner']->name }} — saldo Rp {{ number_format($row['balance'], 0, ',', '.') }}</option>
                        @endforeach
                    </select>
                    @error('owner_id') <p class="form-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="form-label" for="amount">Nominal (Rp)</label>
                    <input id="amount" name="amount" type="number" min="1" step="1000" required class="form-input" placeholder="500000">
                    @error('amount') <p class="form-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="form-label" for="paid_at">Tanggal bayar</label>
                    <input id="paid_at" name="paid_at" type="date" required value="{{ old('paid_at', today()->toDateString()) }}" class="form-input">
                    @error('paid_at') <p class="form-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="form-label" for="reference">Referensi transfer</label>
                    <input id="reference" name="reference" type="text" required class="form-input" placeholder="TRF-xxxx">
                    @error('reference') <p class="form-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="form-label" for="notes">Catatan</label>
                    <textarea id="notes" name="notes" rows="2" class="form-input" placeholder="Opsional">{{ old('notes') }}</textarea>
                    @error('notes') <p class="form-error">{{ $message }}</p> @enderror
                </div>
                <button type="submit" class="btn-primary w-full">Catat payout</button>
            </form>
        </div>

        <div class="space-y-6 xl:col-span-2">
            <div class="card">
                <div class="border-b border-ink-100 px-5 py-4"><h3 class="font-bold text-ink-900">Saldo owner</h3></div>
                <div class="table-wrap rounded-none border-0 shadow-none">
                    <table class="table">
                        <thead><tr><th>Owner</th><th>Email</th><th>Saldo tersedia</th></tr></thead>
                        <tbody>
                            @forelse ($owners as $row)
                                <tr>
                                    <td class="font-medium text-ink-900">{{ $row['owner']->name }}</td>
                                    <td class="text-xs text-ink-500">{{ $row['owner']->email }}</td>
                                    <td class="font-semibold text-emerald-700">Rp {{ number_format($row['balance'], 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="py-8 text-center text-sm text-ink-500">Belum ada owner.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card">
                <div class="border-b border-ink-100 px-5 py-4"><h3 class="font-bold text-ink-900">Riwayat payout</h3></div>
                <div class="table-wrap rounded-none border-0 shadow-none">
                    <table class="table">
                        <thead><tr><th>Tanggal</th><th>Owner</th><th>Nominal</th><th>Referensi</th><th>Dicatat oleh</th></tr></thead>
                        <tbody>
                            @forelse ($payouts as $payout)
                                <tr>
                                    <td>{{ $payout->paid_at->translatedFormat('d M Y') }}</td>
                                    <td>{{ $payout->owner->name }}</td>
                                    <td class="font-semibold text-ink-900">Rp {{ number_format($payout->amount, 0, ',', '.') }}</td>
                                    <td class="font-mono text-xs">{{ $payout->reference }}</td>
                                    <td class="text-xs text-ink-500">{{ $payout->creator?->name ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="py-8 text-center text-sm text-ink-500">Belum ada payout.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-8">{{ $payouts->links() }}</div>
@endsection
