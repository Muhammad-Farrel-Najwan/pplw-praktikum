@extends('layouts.dashboard')

@section('title', 'Audit Log')
@section('heading', 'Audit Log Admin')

@section('content')
    <form method="GET" class="card card-body mb-5 flex flex-col gap-3 sm:flex-row sm:items-end">
        <div class="flex-1">
            <label class="form-label" for="q">Cari aksi atau alasan</label>
            <input id="q" name="q" type="text" value="{{ $search }}" class="form-input" placeholder="Contoh: venue.approved">
        </div>
        <button type="submit" class="btn-primary">Cari</button>
        <a href="{{ route('admin.audit-logs.index') }}" class="btn-secondary">Reset</a>
    </form>

    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Waktu</th><th>Admin</th><th>Aksi</th><th>Objek</th><th>Alasan</th></tr></thead>
            <tbody>
                @forelse ($logs as $log)
                    <tr>
                        <td class="text-xs text-ink-500">{{ $log->created_at->translatedFormat('d M Y H:i:s') }}</td>
                        <td>{{ $log->admin?->name ?? 'Sistem' }}</td>
                        <td><span class="badge bg-ink-100 text-ink-700">{{ $log->action }}</span></td>
                        <td class="text-xs text-ink-500">
                            @if ($log->object_type)
                                {{ class_basename($log->object_type) }} #{{ $log->object_id }}
                            @else
                                -
                            @endif
                        </td>
                        <td class="text-xs text-ink-500">{{ $log->reason ?? '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-10 text-center text-sm text-ink-500">Belum ada audit log.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-8">{{ $logs->links() }}</div>
@endsection
