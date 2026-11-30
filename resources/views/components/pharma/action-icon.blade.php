@props(['name'])

<svg {{ $attributes->class(['h-5 w-5 shrink-0']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor"
    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    @switch($name)
        @case('view')
            <path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z"/>
            <circle cx="12" cy="12" r="2.5"/>
            @break
        @case('edit')
            <path d="m15 5 4 4M4 20l4.6-1 11-11a2.8 2.8 0 0 0-4-4l-11 11L4 20Z"/>
            @break
        @case('delete')
            <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13M10 11v5m4-5v5"/>
            @break
        @case('add')
            <path d="M12 5v14M5 12h14"/>
            @break
        @case('back')
            <path d="m12 5-7 7 7 7M5 12h14"/>
            @break
        @case('download')
            <path d="M12 3v12m-4-4 4 4 4-4M5 16v4h14v-4"/>
            @break
        @case('check')
            <path d="m5 12 4 4L19 6"/>
            @break
        @case('cancel')
            <circle cx="12" cy="12" r="8"/>
            <path d="m6.3 6.3 11.4 11.4"/>
            @break
        @case('assistant')
            <path d="M12 6V3m-2 0h4M5 9H3v6h2m14-6h2v6h-2M5 17V9a3 3 0 0 1 3-3h8a3 3 0 0 1 3 3v6a3 3 0 0 1-3 3h-6l-4 3v-4Z"/>
            <path d="M9 11v2m6-2v2"/>
            @break
        @case('send')
            <path d="m21 3-7 18-4-7-7-4 18-7ZM10 14 21 3"/>
            @break
    @endswitch
</svg>
