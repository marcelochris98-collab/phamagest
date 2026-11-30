@props(['icon', 'label', 'href' => null, 'action' => null, 'confirmation' => null])

@php
    $tone = match ($icon) {
        'edit' => 'text-emerald-800 hover:bg-emerald-50',
        'delete' => 'text-red-600 hover:bg-red-50',
        default => 'text-slate-700 hover:bg-slate-200',
    };
    $control = $attributes->class([
        'inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-slate-100 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500',
        $tone,
    ])->merge(['aria-label' => $label, 'title' => $label]);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $control }}><x-pharma.action-icon :name="$icon" /></a>
@else
    <form method="POST" action="{{ $action }}" data-confirmation="{{ $confirmation }}"
        onsubmit="return confirm(this.dataset.confirmation)">
        @csrf
        @method('DELETE')
        <button type="submit" {{ $control }}><x-pharma.action-icon :name="$icon" /></button>
    </form>
@endif
