@props(['title' => 'Belum ada data', 'description' => null, 'action' => null])

<div class="card">
    <div class="flex flex-col items-center justify-center px-6 py-14 text-center">
        <span class="grid h-14 w-14 place-items-center rounded-2xl bg-ink-100 text-ink-400">
            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h10"/></svg>
        </span>
        <h3 class="mt-4 text-base font-semibold text-ink-900">{{ $title }}</h3>
        @if ($description)
            <p class="mt-1 max-w-sm text-sm text-ink-500">{{ $description }}</p>
        @endif
        @if ($action)
            <div class="mt-5">{{ $action }}</div>
        @endif
    </div>
</div>
