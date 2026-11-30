@props(['fields', 'back'])

<div class="mb-6 flex flex-wrap items-center justify-between gap-3">
    <x-pharma.button :href="$back" variant="ghost" icon="back">Retour à la liste</x-pharma.button>
    {{ $actions ?? '' }}
</div>

<x-pharma.card class="p-5 sm:p-6">
    <dl class="grid gap-5 text-sm sm:grid-cols-2">
        @foreach ($fields as $label => $value)
            <div class="min-w-0">
                <dt class="text-slate-500">{{ $label }}</dt>
                <dd class="mt-1 whitespace-pre-line break-words font-medium text-slate-800">{{ filled($value) ? $value : '—' }}</dd>
            </div>
        @endforeach
    </dl>
</x-pharma.card>
