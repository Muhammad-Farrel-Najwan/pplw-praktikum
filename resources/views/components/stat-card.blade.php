@props(['label', 'value', 'hint' => null, 'icon' => null, 'tone' => 'brand'])

@php
    $tones = [
        'brand' => 'bg-brand-50 text-brand-700',
        'amber' => 'bg-amber-50 text-amber-700',
        'sky' => 'bg-sky-50 text-sky-700',
        'rose' => 'bg-rose-50 text-rose-700',
        'violet' => 'bg-violet-50 text-violet-700',
    ];
@endphp

<div class="card">
    <div class="card-body">
        <div class="flex items-start justify-between gap-3">
            <div>
                <p class="text-sm font-medium text-ink-500">{{ $label }}</p>
                <p class="mt-2 text-2xl font-bold tracking-tight text-ink-900">{{ $value }}</p>
                @if ($hint)
                    <p class="mt-1 text-xs text-ink-400">{{ $hint }}</p>
                @endif
            </div>
            @if ($icon)
                <span class="grid h-11 w-11 shrink-0 place-items-center rounded-2xl {{ $tones[$tone] ?? $tones['brand'] }}">
                    {!! $icon !!}
                </span>
            @endif
        </div>
    </div>
</div>
