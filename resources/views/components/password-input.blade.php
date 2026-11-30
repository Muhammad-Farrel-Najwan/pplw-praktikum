@props([
    'id' => 'password',
    'name' => 'password',
    'placeholder' => '••••••••',
    'autocomplete' => 'current-password',
])

<div class="relative" data-password-wrapper>
    <input
        id="{{ $id }}"
        name="{{ $name }}"
        type="password"
        autocomplete="{{ $autocomplete }}"
        placeholder="{{ $placeholder }}"
        {{ $attributes->merge(['class' => 'form-input pr-10']) }}
    >

    <button
        type="button"
        data-password-toggle
        aria-label="Tampilkan atau sembunyikan password"
        class="absolute inset-y-0 right-0 flex items-center pr-3 text-ink-400 transition-colors hover:text-ink-600 focus:outline-none"
    >
        <span data-eye-show>
            <x-icons name="eye" class="size-5" />
        </span>
        <span data-eye-hide class="hidden">
            <x-icons name="eye-off" class="size-5" />
        </span>
    </button>
</div>
