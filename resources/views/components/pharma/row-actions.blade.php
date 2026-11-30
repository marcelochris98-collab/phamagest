@props([
    'show' => null,
    'edit' => null,
    'destroy' => null,
    'destroyLabel' => 'Supprimer',
    'confirmation' => 'Supprimer cet élément ?',
])

<div {{ $attributes->class(['inline-flex items-center gap-1.5 align-middle']) }}>
    @if ($show)
        <x-pharma.icon-action icon="view" label="Voir les détails" :href="$show" />
    @endif
    @if ($edit)
        <x-pharma.icon-action icon="edit" label="Modifier" :href="$edit" />
    @endif
    @if ($destroy)
        <x-pharma.icon-action icon="delete" :label="$destroyLabel" :action="$destroy" :confirmation="$confirmation" />
    @endif
    {{ $slot }}
</div>
