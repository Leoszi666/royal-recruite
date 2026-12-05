{{-- Flash banner. A success message auto dismisses. An error stays until the user closes it. --}}
@props([
    'message' => null,
    'type' => 'status',   // 'status' | 'error'
    'palette' => 'panel', // 'panel' (dashboard/admin) | 'landing' (public design tokens)
    'autoDismiss' => 0,   // milliseconds. 0 means no timer.
])

@php
$colors = match ($type) {
    'error' => $palette === 'landing'
        ? 'border-[#BA1A1A] bg-surface text-[#BA1A1A] font-body text-body-md'
        : 'border-red-500 bg-white text-red-700 text-sm font-semibold shadow-sm',
    default => $palette === 'landing'
        ? 'border-primary bg-brand-soft text-on-brand-soft font-body text-body-md'
        : 'border-green-500 bg-white text-green-700 text-sm font-semibold shadow-sm',
};
@endphp

@if ($message)
    <div x-data="{ show: true }" x-show="show" x-transition.opacity.duration.300ms
        @if ($autoDismiss > 0) x-init="setTimeout(() => show = false, {{ (int) $autoDismiss }})" @endif
        role="{{ $type === 'error' ? 'alert' : 'status' }}"
        {{ $attributes->merge(['class' => 'flex items-start justify-between gap-4 border-l-4 p-4 '.$colors]) }}>
        <span>{{ $message }}</span>
        <button type="button" @click="show = false" class="shrink-0 opacity-50 hover:opacity-100 transition-opacity" aria-label="Tutup notifikasi">
            <span class="material-symbols-outlined text-title-md leading-none" aria-hidden="true">close</span>
        </button>
    </div>
@endif
