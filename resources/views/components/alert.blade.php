@props(['type' => 'info', 'message' => null])

@php
    $styles = [
        'success' => 'border-emerald-200 bg-emerald-50 text-emerald-800',
        'error' => 'border-rose-200 bg-rose-50 text-rose-800',
        'warning' => 'border-amber-200 bg-amber-50 text-amber-800',
        'info' => 'border-sky-200 bg-sky-50 text-sky-800',
    ];
@endphp

<div {{ $attributes->merge(['class' => 'flex items-start gap-3 rounded-xl border px-4 py-3 text-sm '.($styles[$type] ?? $styles['info'])]) }} data-auto-dismiss="6000" role="alert">
    <span class="mt-0.5 text-base font-bold">{{ $type === 'success' ? '✓' : ($type === 'error' ? '!' : 'i') }}</span>
    <div class="min-w-0 flex-1">{{ $message ?? $slot }}</div>
</div>
