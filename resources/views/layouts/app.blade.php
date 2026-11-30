<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'PharmaGest'))</title>

    @include('layouts.partials.theme-init')
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="workspace-theme font-sans antialiased bg-slate-50 text-slate-900">
    @include('layouts.partials.page-loader')
    <div @class(['flex', 'h-dvh overflow-hidden' => $tablePage, 'min-h-screen' => ! $tablePage])>
        @include('layouts.partials.sidebar')

        <div class="flex-1 flex flex-col min-w-0 lg:pl-72">
            @include('layouts.partials.topbar')

            <main @class([
                'min-w-0 flex-1 px-4 sm:px-6',
                'flex min-h-0 flex-col pt-3 pb-[calc(4.75rem+env(safe-area-inset-bottom))] lg:px-8 lg:py-4' => $tablePage,
                'pt-5 pb-[calc(6rem+env(safe-area-inset-bottom))] lg:p-8' => ! $tablePage,
            ])>
                <div @class(['max-h-[30dvh] shrink-0 overflow-y-auto [&>*]:mb-3' => $tablePage])>
                    @include('layouts.partials.flash')

                    @isset($activeEntreprise)
                        @php
                            $subscriptionDeadline = $activeEntreprise->subscription_status === 'trial'
                                ? $activeEntreprise->trial_ends_at
                                : ($activeEntreprise->subscription_status === 'active' ? $activeEntreprise->subscription_ends_at : null);
                            $subscriptionDaysLeft = $subscriptionDeadline
                                ? now()->diffInDays($subscriptionDeadline, false)
                                : null;
                        @endphp
                        @if ($subscriptionDaysLeft !== null && $subscriptionDaysLeft >= 0 && $subscriptionDaysLeft <= 7)
                            <div class="mb-6 flex flex-wrap items-center justify-between gap-3 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-950" role="status">
                                <p>
                                    @if ($subscriptionDaysLeft < 1)
                                        Votre {{ $activeEntreprise->subscription_status === 'trial' ? 'essai' : 'abonnement' }} expire aujourd’hui.
                                    @else
                                        Votre {{ $activeEntreprise->subscription_status === 'trial' ? 'essai' : 'abonnement' }} expire dans {{ (int) ceil($subscriptionDaysLeft) }} jour(s).
                                    @endif
                                    Choisissez votre forfait pour demander son renouvellement.
                                </p>
                                @role('administrateur')
                                    <a href="{{ route('entreprise.subscription.status') }}" class="font-semibold underline underline-offset-2">Voir les forfaits</a>
                                @endrole
                            </div>
                        @endif
                    @endisset
                </div>

                @isset($header)
                    <div @class([
                        'mb-3 flex shrink-0 flex-wrap items-center justify-between gap-2' => $tablePage,
                        'mb-5 lg:mb-8' => ! $tablePage,
                    ])>
                        <div class="min-w-0">
                            <h1 id="workspace-page-heading" @class([
                                'font-semibold tracking-tight text-slate-900',
                                'text-lg sm:text-xl' => $tablePage,
                                'text-2xl' => ! $tablePage,
                            ])>{{ $header }}</h1>
                            @isset($subheader)
                                <p class="mt-1 text-sm text-slate-500">{{ $subheader }}</p>
                            @endisset
                        </div>
                        @if (isset($toolbar) && $toolbar->isNotEmpty())
                            <div class="flex flex-wrap items-center gap-2 [&_a]:px-3 [&_a]:py-2">
                                {{ $toolbar }}
                            </div>
                        @endif
                    </div>
                @endisset

                {{ $slot }}
            </main>
        </div>
    </div>

    @include('layouts.partials.workspace-skeleton')
    @include('layouts.partials.mobile-navigation')
    @isset($activeEntreprise)
        @if (in_array('entreprise.access', request()->route()->gatherMiddleware(), true)
            || (request()->routeIs('entreprise.subscription.status')
                && $activeEntreprise->verification_status === 'approved'
                && in_array($activeEntreprise->subscription_status, ['trial', 'active'], true)))
            @include('layouts.partials.assistant')
        @endif
    @endisset
    @stack('scripts')
</body>
</html>
