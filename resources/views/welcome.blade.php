<!DOCTYPE html>
<html lang="fr" class="scroll-pt-24 sm:scroll-pt-28">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="PharmaGest rassemble la gestion des produits, des stocks, des approvisionnements et des ventes dans un espace dédié à votre entreprise.">
    <meta name="theme-color" content="#f6faf8">
    <title>PharmaGest — La gestion pharmaceutique, plus claire</title>

    @include('layouts.partials.theme-init')
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="landing-theme bg-white font-sans antialiased text-slate-900">
    @include('layouts.partials.page-loader')
    <a href="#contenu" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-1 focus:z-50 focus:rounded-lg focus:bg-white focus:px-4 focus:py-2">Aller au contenu</a>
    <header x-data="{ menuOpen: false }" @click.outside="menuOpen = false" @keydown.escape="if (menuOpen) { menuOpen = false; $refs.menuToggle.focus() }" class="landing-header fixed inset-x-3 top-3 z-30 mx-auto max-w-6xl rounded-2xl border border-slate-200/70 bg-white/90 shadow-xl shadow-slate-950/20 backdrop-blur-md sm:inset-x-6 sm:top-4">
        <nav class="flex items-center justify-between gap-2 px-3 py-2 sm:gap-3 sm:px-5 xl:px-6" aria-label="Navigation principale">
            <a href="{{ route('home') }}" class="inline-flex min-w-0 items-center gap-2 sm:gap-3" aria-label="PharmaGest, accueil">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-emerald-700 text-white shadow-lg shadow-emerald-900/15 sm:h-11 sm:w-11 sm:rounded-2xl">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>
                        <rect x="3" y="3" width="18" height="18" rx="5" stroke="currentColor" stroke-width="1.5"/>
                    </svg>
                </span>
                <span class="min-w-0 max-[359px]:hidden">
                    <span class="block truncate text-sm font-bold tracking-tight text-slate-950 sm:text-base">PharmaGest</span>
                    <span class="hidden text-[10px] font-semibold uppercase tracking-[0.18em] text-slate-500 xl:block">Gestion pharmaceutique</span>
                </span>
            </a>

            <div class="hidden items-center gap-4 text-sm font-medium text-slate-600 lg:flex xl:gap-6">
                <a href="#fonctionnalites" class="transition hover:text-emerald-800">Fonctionnalités</a>
                <a href="#organisation" class="transition hover:text-emerald-800">Pour votre équipe</a>
                <a href="#forfaits" class="transition hover:text-emerald-800">Forfaits</a>
                <a href="#questions" class="transition hover:text-emerald-800">Questions fréquentes</a>
            </div>

            <div class="flex shrink-0 items-center gap-2 sm:gap-3">
                <button
                    type="button"
                    x-data="themeToggle"
                    @click="toggle()"
                    :aria-label="dark ? 'Activer le thème clair' : 'Activer le thème sombre'"
                    :aria-pressed="dark"
                    title="Changer de thème"
                    class="rounded-xl border border-slate-200 p-2 text-slate-600 transition hover:bg-slate-100 hover:text-emerald-800"
                >
                    <svg x-show="!dark" x-cloak class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M20.2 15.6A8.5 8.5 0 0 1 8.4 3.8 8.5 8.5 0 1 0 20.2 15.6Z" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <svg x-show="dark" x-cloak class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <circle cx="12" cy="12" r="4" stroke="currentColor" stroke-width="1.7"/>
                        <path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                    </svg>
                </button>
                <a href="{{ route('login') }}" class="hidden rounded-xl px-3 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-100 sm:inline-flex">Se connecter</a>
                <a href="{{ route('register') }}" class="inline-flex items-center gap-2 rounded-xl bg-emerald-700 px-2.5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-800 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:ring-offset-2 sm:px-4">
                    <span class="sm:hidden">S’inscrire</span>
                    <span class="hidden sm:inline">Créer mon espace</span>
                    <svg class="hidden h-4 w-4 sm:block" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </a>
                <button x-ref="menuToggle" type="button" @click="menuOpen = !menuOpen" :aria-expanded="menuOpen" aria-expanded="false" aria-controls="landing-mobile-menu" aria-label="Menu de navigation" class="rounded-xl border border-slate-200 p-2 text-slate-700 hover:bg-slate-100 lg:hidden">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                </button>
            </div>
        </nav>
        <nav id="landing-mobile-menu" x-show="menuOpen" x-cloak @click="menuOpen = false" aria-label="Navigation mobile" class="grid gap-1 border-t border-slate-200 px-3 pb-3 pt-2 text-sm font-medium text-slate-700 lg:hidden">
            <a href="#fonctionnalites" class="rounded-lg px-3 py-2 hover:bg-slate-100">Fonctionnalités</a>
            <a href="#organisation" class="rounded-lg px-3 py-2 hover:bg-slate-100">Pour votre équipe</a>
            <a href="#forfaits" class="rounded-lg px-3 py-2 hover:bg-slate-100">Forfaits</a>
            <a href="#questions" class="rounded-lg px-3 py-2 hover:bg-slate-100">Questions fréquentes</a>
            <a href="{{ route('login') }}" class="rounded-lg px-3 py-2 hover:bg-slate-100">Se connecter</a>
        </nav>
    </header>

    <main id="contenu" tabindex="-1">
        <section class="landing-hero relative isolate overflow-hidden bg-emerald-50 px-5 pb-12 pt-32 sm:px-8 sm:pb-16 sm:pt-40">
            <div class="landing-hero-decoration pointer-events-none absolute inset-0" aria-hidden="true"></div>

            <div class="relative mx-auto max-w-4xl text-center">
                <p class="landing-hero-intro text-sm font-semibold text-emerald-700">Logiciel de gestion pharmaceutique</p>
                <h1 class="landing-hero-intro mt-5 text-[clamp(2.5rem,7vw,5.25rem)] font-semibold leading-[1.02] tracking-[-0.055em] text-slate-950">
                    De la réception à la vente, <span class="text-emerald-700">gardez la main.</span>
                </h1>
                <p class="landing-hero-intro mx-auto mt-5 max-w-2xl text-base leading-7 text-slate-600 sm:text-lg sm:leading-8">
                    Suivez vos produits par lot, enregistrez vos réceptions et facturez vos ventes dans un espace partagé avec votre équipe.
                </p>
                <div class="landing-hero-intro mt-8 flex flex-col justify-center gap-3 sm:flex-row">
                    <a href="{{ route('register') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-700 px-5 py-3.5 text-sm font-semibold text-white shadow-lg shadow-emerald-900/15 transition hover:-translate-y-0.5 hover:bg-emerald-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-emerald-600">
                        Démarrer mon essai d’un mois <span aria-hidden="true">→</span>
                    </a>
                    <a href="#fonctionnalites" class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white/70 px-5 py-3.5 text-sm font-semibold text-slate-700 transition hover:border-emerald-300 hover:bg-white hover:text-emerald-900">
                        Explorer les fonctionnalités
                    </a>
                </div>
            </div>

            <figure class="landing-preview-entry relative mx-auto mt-12 max-w-5xl sm:mt-16">
                <div class="landing-hero-preview overflow-hidden rounded-[1.5rem] border border-slate-200 bg-white text-left">
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 px-4 py-3 sm:px-6">
                        <div class="flex items-center gap-2 text-sm font-semibold text-slate-900">
                            <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-emerald-700 text-base text-white" aria-hidden="true">+</span>
                            PharmaGest
                        </div>
                        <span class="text-xs font-medium text-slate-500">Aperçu du tableau de bord</span>
                    </div>
                    <div class="grid md:grid-cols-[10rem_minmax(0,1fr)]">
                        <div aria-hidden="true" class="hidden border-r border-slate-200 bg-slate-50 px-3 py-5 text-xs font-medium text-slate-600 md:block">
                            <span class="block rounded-lg bg-emerald-100 px-3 py-2 text-emerald-800">Vue d’ensemble</span>
                            <span class="block px-3 py-2">Médicaments</span>
                            <span class="block px-3 py-2">Commandes</span>
                            <span class="block px-3 py-2">Mouvements</span>
                            <span class="block px-3 py-2">Ventes</span>
                        </div>
                        <div class="min-w-0 bg-slate-50/70 p-3 sm:p-5 lg:p-6">
                            <p class="text-sm font-semibold text-slate-900 sm:text-base">Vue d’ensemble</p>
                            <dl class="mt-3 grid grid-cols-3 gap-2 sm:mt-4 sm:gap-3">
                                @foreach (['Produits en catalogue' => '128', 'Commandes en attente' => '4', 'Alertes de stock' => '8'] as $label => $value)
                                    <div class="min-w-0 rounded-xl border border-slate-200 bg-white p-2 sm:p-3">
                                        <dt class="text-[10px] leading-tight text-slate-600 sm:text-xs">{{ $label }}</dt>
                                        <dd class="mt-1.5 text-xl font-semibold tabular-nums text-slate-900 sm:text-2xl">{{ $value }}</dd>
                                    </div>
                                @endforeach
                            </dl>
                            <div class="mt-3 grid gap-3 sm:grid-cols-[1.25fr_.75fr]">
                                <div class="rounded-xl border border-slate-200 bg-white p-3 sm:p-4">
                                    <p class="text-xs font-semibold text-slate-900 sm:text-sm">Mouvements récents</p>
                                    <ul class="mt-2 divide-y divide-slate-100 text-xs text-slate-600">
                                        @foreach (['Réception fournisseur' => '+ 24', 'Vente validée' => '− 6', 'Retour en stock' => '+ 2'] as $label => $value)
                                            <li class="flex justify-between gap-3 py-2"><span>{{ $label }}</span><span class="shrink-0 font-semibold tabular-nums text-emerald-700">{{ $value }}</span></li>
                                        @endforeach
                                    </ul>
                                </div>
                                <div class="hidden rounded-xl border border-slate-200 bg-white p-4 sm:block">
                                    <p class="text-sm font-semibold text-slate-900">Alertes par produit</p>
                                    <p class="mt-3 rounded-md bg-amber-50 px-2.5 py-2 text-xs font-medium text-amber-800">Stock au seuil</p>
                                    <p class="mt-2 rounded-md bg-emerald-50 px-2.5 py-2 text-xs font-medium text-emerald-800">Péremption à surveiller</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <figcaption class="mt-3 text-center text-xs text-slate-500">Interface illustrée avec des données fictives.</figcaption>
            </figure>
        </section>

        <section class="border-y border-slate-200 bg-white px-5 py-14 sm:px-8 sm:py-20" aria-labelledby="landing-benefits-title">
            <div class="mx-auto grid max-w-6xl gap-8 lg:grid-cols-[1fr_1.45fr] lg:items-center">
                <h2 id="landing-benefits-title" data-landing-reveal class="max-w-lg text-3xl font-semibold tracking-tight text-slate-950 sm:text-4xl">Un stock plus fiable, du premier lot à la dernière facture.</h2>
                <div class="grid gap-3 sm:grid-cols-2">
                    @foreach ([
                        'Anticiper les pertes' => 'Repérez les lots proches de la péremption et les produits sous leur seuil d’alerte.',
                        'Recevoir au bon rythme' => 'Enregistrez les quantités livrées et gardez le solde de la commande en attente.',
                        'Facturer avec confiance' => 'Validez selon le stock disponible et retrouvez la facture d’origine à tout moment.',
                        'Comprendre chaque écart' => 'Retrouvez les entrées, sorties, pertes et retours avec leur origine dans l’historique.'
                    ] as $title => $description)
                        <article data-landing-reveal class="rounded-2xl border border-slate-200 bg-slate-50 p-4 sm:p-5">
                            <h3 class="flex items-start gap-2 text-sm font-semibold text-slate-950"><span class="text-emerald-700" aria-hidden="true">✓</span> {{ $title }}</h3>
                            <p class="mt-2 text-sm leading-6 text-slate-600">{{ $description }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="fonctionnalites" class="px-5 py-20 sm:px-8 sm:py-24 lg:px-10">
            <div class="mx-auto max-w-7xl">
                <div data-landing-reveal class="mx-auto max-w-2xl text-center">
                    <span class="text-xs font-bold uppercase tracking-[0.2em] text-emerald-700">Une gestion qui suit le terrain</span>
                    <h2 class="mt-4 text-3xl font-semibold tracking-tight text-slate-950 sm:text-4xl">Tout le quotidien de votre activité, au même endroit.</h2>
                    <p class="mt-4 text-base leading-7 text-slate-600">Chaque fonctionnalité répond à une étape concrète : savoir ce que vous avez, ce qu’il faut commander, et ce qui a été vendu.</p>
                </div>

                <div class="landing-modules mt-10 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                    <article data-landing-reveal class="group rounded-2xl border border-slate-200 bg-white p-6 transition duration-200 hover:-translate-y-1 hover:border-emerald-200 hover:shadow-xl hover:shadow-emerald-950/[0.05]">
                        <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-800 transition group-hover:bg-emerald-700 group-hover:text-white">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m12 3 8 4.5v9L12 21l-8-4.5v-9L12 3Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><path d="m4.5 7.8 7.5 4.3 7.5-4.3M12 12v8.5" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/></svg>
                        </span>
                        <h3 class="mt-5 text-lg font-semibold text-slate-950">Catalogue & produits</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-600">Consultez la DCI, le dosage et la forme d’un produit. Retrouvez ses fournisseurs, leurs références, leurs prix d’achat et leurs délais.</p>
                    </article>

                    <article data-landing-reveal class="group rounded-2xl border border-slate-200 bg-white p-6 transition duration-200 hover:-translate-y-1 hover:border-amber-200 hover:shadow-xl hover:shadow-amber-950/[0.05]">
                        <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-amber-50 text-amber-800 transition group-hover:bg-amber-600 group-hover:text-white">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 9v4m0 4h.01M10.3 3.9 2.8 17a2 2 0 0 0 1.7 3h15a2 2 0 0 0 1.7-3l-7.5-13.1a2 2 0 0 0-3.4 0Z" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </span>
                        <h3 class="mt-5 text-lg font-semibold text-slate-950">Stocks & péremptions</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-600">Distinguez le stock physique du stock vendable et repérez les seuils bas, les lots périmés et ceux à surveiller.</p>
                    </article>

                    <article data-landing-reveal class="group rounded-2xl border border-slate-200 bg-white p-6 transition duration-200 hover:-translate-y-1 hover:border-sky-200 hover:shadow-xl hover:shadow-sky-950/[0.05]">
                        <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-sky-50 text-sky-800 transition group-hover:bg-sky-700 group-hover:text-white">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M3 7h12v11H3zM15 11h3l3 3v4h-6" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><circle cx="7.5" cy="18" r="1.8" stroke="currentColor" stroke-width="1.6"/><circle cx="18" cy="18" r="1.8" stroke="currentColor" stroke-width="1.6"/></svg>
                        </span>
                        <h3 class="mt-5 text-lg font-semibold text-slate-950">Fournisseurs & commandes</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-600">Préparez vos commandes et réceptionnez-les en une ou plusieurs fois. Chaque livraison alimente le stock du lot et l’historique.</p>
                    </article>

                    <article data-landing-reveal class="group rounded-2xl border border-slate-200 bg-white p-6 transition duration-200 hover:-translate-y-1 hover:border-violet-200 hover:shadow-xl hover:shadow-violet-950/[0.05]">
                        <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-violet-50 text-violet-800 transition group-hover:bg-violet-700 group-hover:text-white">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 3h10l4 4v14H5V3Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><path d="M14 3v5h5M8 13h8M8 17h8" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </span>
                        <h3 class="mt-5 text-lg font-semibold text-slate-950">Ventes & factures</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-600">Validez vos ventes selon le stock vendable, téléchargez les factures PDF et enregistrez les retours liés à la vente.</p>
                    </article>

                    <article data-landing-reveal class="group rounded-2xl border border-slate-200 bg-white p-6 transition duration-200 hover:-translate-y-1 hover:border-indigo-200 hover:shadow-xl hover:shadow-indigo-950/[0.05]">
                        <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-800 transition group-hover:bg-indigo-700 group-hover:text-white">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M3 3v18h18M7 14l4-4 4 3 6-7" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </span>
                        <h3 class="mt-5 text-lg font-semibold text-slate-950">Indicateurs de gestion</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-600">Consultez les produits, unités en stock, alertes, commandes en attente, ventes du mois et chiffre d’affaires, ainsi que les mouvements récents.</p>
                    </article>

                    <article data-landing-reveal class="group rounded-2xl border border-slate-200 bg-white p-6 transition duration-200 hover:-translate-y-1 hover:border-rose-200 hover:shadow-xl hover:shadow-rose-950/[0.05]">
                        <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-rose-50 text-rose-800 transition group-hover:bg-rose-700 group-hover:text-white">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2m18 0v-2a4 4 0 0 0-3-3.9M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm8-7.9a4 4 0 0 1 0 7.8" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </span>
                        <h3 class="mt-5 text-lg font-semibold text-slate-950">Clients & équipe</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-600">Centralisez vos clients professionnels et donnez à chaque collaborateur un compte adapté à son rôle : administration, magasin ou vente.</p>
                    </article>
                </div>
            </div>
        </section>

        <section id="organisation" class="overflow-hidden bg-slate-950 px-5 py-20 text-white sm:px-8 sm:py-24 lg:px-10">
            <div class="mx-auto grid max-w-7xl gap-12 lg:grid-cols-[0.8fr_1.2fr] lg:items-center">
                <div data-landing-reveal class="max-w-xl">
                    <span class="text-xs font-bold uppercase tracking-[0.2em] text-emerald-300">Une équipe, un espace organisé</span>
                    <h2 class="mt-4 text-3xl font-semibold leading-tight tracking-tight sm:text-4xl">Chacun sait quoi faire. Les informations restent au même endroit.</h2>
                    <p class="mt-5 text-base leading-7 text-slate-300">L’administrateur de l’entreprise crée les accès des collaborateurs et leur attribue un rôle. Les données métier de chaque entreprise restent séparées de celles des autres espaces.</p>
                    <a href="{{ route('register') }}" class="mt-7 inline-flex items-center gap-2 text-sm font-semibold text-emerald-300 transition hover:text-white">
                        Créer un espace entreprise
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </a>
                </div>

                <div class="grid gap-4 sm:grid-cols-3">
                    <article data-landing-reveal class="rounded-2xl border border-white/10 bg-white/[0.06] p-5">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-400/10 text-emerald-300">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 3 19 6v5c0 4.7-3 8-7 10-4-2-7-5.3-7-10V6l7-3Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><path d="m9 12 2 2 4-4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </span>
                        <h3 class="mt-5 text-base font-semibold">Administrateur</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-400">Organise l’espace, gère les utilisateurs et consulte les indicateurs autorisés.</p>
                    </article>
                    <article data-landing-reveal class="rounded-2xl border border-white/10 bg-white/[0.06] p-5">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-sky-400/10 text-sky-300">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M3 7h12v11H3zM15 11h3l3 3v4h-6" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><circle cx="7.5" cy="18" r="1.8" stroke="currentColor" stroke-width="1.6"/><circle cx="18" cy="18" r="1.8" stroke="currentColor" stroke-width="1.6"/></svg>
                        </span>
                        <h3 class="mt-5 text-base font-semibold">Magasinier</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-400">Suit les produits, prépare les commandes et enregistre les réceptions.</p>
                    </article>
                    <article data-landing-reveal class="rounded-2xl border border-white/10 bg-white/[0.06] p-5">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-violet-400/10 text-violet-300">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 3h10l4 4v14H5V3Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><path d="M14 3v5h5M8 13h8M8 17h8" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </span>
                        <h3 class="mt-5 text-base font-semibold">Vendeur</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-400">Enregistre les ventes, contrôle les quantités et retrouve les factures.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="px-5 py-20 sm:px-8 sm:py-24 lg:px-10">
            <div class="mx-auto max-w-7xl">
                <div data-landing-reveal class="mx-auto max-w-2xl text-center">
                    <span class="text-xs font-bold uppercase tracking-[0.2em] text-emerald-700">Un parcours simple</span>
                    <h2 class="mt-4 text-3xl font-semibold tracking-tight text-slate-950 sm:text-4xl">De l’inscription au suivi quotidien.</h2>
                    <p class="mt-4 text-base leading-7 text-slate-600">Commencez par créer votre espace, puis organisez progressivement vos opérations.</p>
                </div>

                <div class="mt-12 grid gap-5 md:grid-cols-3">
                    <article data-landing-reveal class="relative rounded-2xl border border-slate-200 bg-white p-6 sm:p-7">
                        <span class="text-sm font-bold tracking-widest text-emerald-700">01</span>
                        <h3 class="mt-4 text-lg font-semibold text-slate-950">Créez votre espace</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-600">Renseignez le nom de votre entreprise et créez le compte de son administrateur. Votre essai d’un mois démarre à l’inscription.</p>
                    </article>
                    <article data-landing-reveal class="relative rounded-2xl border border-slate-200 bg-white p-6 sm:p-7">
                        <span class="text-sm font-bold tracking-widest text-emerald-700">02</span>
                        <h3 class="mt-4 text-lg font-semibold text-slate-950">Mettez en place vos opérations</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-600">Ajoutez vos produits, fournisseurs et clients, puis invitez les personnes qui participeront à la gestion.</p>
                    </article>
                    <article data-landing-reveal class="relative rounded-2xl border border-slate-200 bg-white p-6 sm:p-7">
                        <span class="text-sm font-bold tracking-widest text-emerald-700">03</span>
                        <h3 class="mt-4 text-lg font-semibold text-slate-950">Suivez les mouvements</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-600">Enregistrez les commandes et les ventes. Les réceptions et ventes validées alimentent l’historique de stock.</p>
                    </article>
                </div>
            </div>
        </section>

        <section id="temoignages" data-testimonials class="overflow-x-clip border-t border-slate-200 bg-white px-5 py-16 sm:px-8 sm:py-20 lg:px-10" aria-labelledby="landing-testimonials-title">
            <div class="mx-auto max-w-6xl">
                <div class="flex flex-wrap items-end justify-between gap-5">
                    <div>
                        <h2 id="landing-testimonials-title" class="text-3xl font-semibold tracking-tight text-slate-950 sm:text-4xl">Témoignages</h2>
                        <p id="landing-testimonials-note" class="mt-2 text-sm leading-6 text-slate-600">Exemples fictifs d’utilisation de PharmaGest.</p>
                    </div>
                    <div class="items-center gap-2" data-testimonials-controls hidden>
                        <button type="button" data-testimonials-pause aria-controls="landing-testimonials-list" class="rounded-xl border border-slate-200 px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100">Mettre en pause</button>
                        <button type="button" data-testimonials-prev aria-label="Témoignage précédent" aria-controls="landing-testimonials-list" class="rounded-xl border border-slate-200 px-3 py-2 text-slate-700 hover:bg-slate-100"><span aria-hidden="true">←</span></button>
                        <button type="button" data-testimonials-next aria-label="Témoignage suivant" aria-controls="landing-testimonials-list" class="rounded-xl border border-slate-200 px-3 py-2 text-slate-700 hover:bg-slate-100"><span aria-hidden="true">→</span></button>
                    </div>
                </div>
            </div>

            <div id="landing-testimonials-list" data-testimonials-viewport tabindex="0" role="region" aria-label="Liste défilante des témoignages" aria-describedby="landing-testimonials-note" class="landing-testimonials-viewport mt-6 pb-4">
                <ul class="landing-testimonials-track">
                    @foreach ([
                        'Gestion des stocks' => 'Avant de valider une commande, je vérifie les lots proches de la péremption et ceux que nous pouvons encore vendre.',
                        'Réception des commandes' => 'Quand une livraison arrive en deux fois, je saisis les quantités reçues et je retrouve le reste sur la même commande.',
                        'Vente et facturation' => 'Je retrouve la facture d’origine même après la mise à jour de la fiche du client.',
                        'Suivi des mouvements' => 'Quand une quantité change, je retrouve le lot concerné, le motif et la personne qui a enregistré le mouvement.',
                        'Catalogue fournisseurs' => 'Pour un même produit, je garde les références, prix d’achat et délais de chaque fournisseur.'
                    ] as $role => $quote)
                        <li class="rounded-2xl border border-slate-200 bg-slate-50 p-6 sm:p-7">
                            <figure class="flex h-full flex-col">
                                <blockquote class="flex-1 text-base leading-7 text-slate-900">« {{ $quote }} »</blockquote>
                                <figcaption class="mt-5 border-t border-slate-200 pt-4 text-sm font-semibold text-emerald-700">{{ $role }}</figcaption>
                            </figure>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>

        <section id="forfaits" class="border-y border-slate-100 bg-slate-50/70 px-5 py-20 sm:px-8 sm:py-24 lg:px-10">
            <div class="mx-auto max-w-7xl">
                <div data-landing-reveal class="mx-auto max-w-2xl text-center">
                    <span class="text-xs font-bold uppercase tracking-[0.2em] text-emerald-700">Des offres selon votre activité</span>
                    <h2 class="mt-4 text-3xl font-semibold tracking-tight text-slate-950 sm:text-4xl">Choisissez le rythme qui convient à votre équipe.</h2>
                    <p class="mt-4 text-base leading-7 text-slate-600">Chaque entreprise commence par un mois d’essai. Les capacités et options dépendent du forfait choisi.</p>
                </div>

                @php
                    $displayPlans = $plans->sortBy(fn ($plan) => match ($plan->slug) {
                        'essentiel' => 0,
                        'entreprise' => 1,
                        default => 2,
                    });
                    $planCount = $displayPlans->count();
                    $hasFeaturedPlan = $displayPlans->contains('slug', 'entreprise');
                @endphp
                <div @class([
                    'mx-auto mt-12 grid gap-5 lg:gap-6',
                    'max-w-xl' => $planCount <= 1,
                    'max-w-4xl lg:grid-cols-2' => $planCount === 2,
                    'lg:grid-cols-[minmax(0,0.94fr)_minmax(0,1.12fr)_minmax(0,0.94fr)]' => $planCount === 3 && $hasFeaturedPlan,
                    'lg:grid-cols-3' => $planCount > 3 || ($planCount === 3 && ! $hasFeaturedPlan),
                ])>
                    @forelse ($displayPlans as $plan)
                        <article data-landing-reveal @class([
                            'flex min-w-0 flex-col rounded-2xl border p-6 transition hover:-translate-y-1 hover:border-emerald-200 hover:shadow-xl hover:shadow-emerald-950/[0.05] sm:p-7',
                            'landing-plan-featured border-emerald-200 bg-emerald-50' => $plan->slug === 'entreprise',
                            'border-slate-200 bg-white' => $plan->slug !== 'entreprise',
                            'lg:my-5' => $planCount === 3 && $hasFeaturedPlan && $plan->slug !== 'entreprise',
                            match ($plan->slug) {
                                'croissance' => 'shadow-md',
                                'entreprise' => 'shadow-lg',
                                default => 'shadow-sm',
                            },
                        ])>
                            <div>
                                <h3 @class([
                                    'break-words font-semibold tracking-tight text-slate-950',
                                    match ($plan->slug) {
                                        'croissance' => 'text-2xl',
                                        'entreprise' => 'text-3xl',
                                        default => 'text-xl',
                                    },
                                ])>{{ $plan->name }}</h3>
                                <p class="mt-2 text-sm leading-6 text-slate-600">
                                    @switch($plan->slug)
                                        @case('essentiel') Les outils essentiels pour organiser vos opérations et votre équipe. @break
                                        @case('croissance') Plus de capacité pour accompagner une activité et une équipe en développement. @break
                                        @case('entreprise') Une capacité étendue pour les entreprises aux besoins plus importants. @break
                                        @default Un forfait adapté aux capacités et options affichées ci-dessous.
                                    @endswitch
                                </p>
                            </div>

                            <div class="mt-6 border-y border-slate-100 py-5">
                                @if ($plan->price_fcfa !== null)
                                    <p class="text-3xl font-bold tracking-tight text-slate-950">{{ number_format($plan->price_fcfa, 0, ',', ' ') }} <span class="text-sm font-semibold text-slate-500">FCFA / mois</span></p>
                                @else
                                    <p class="text-xl font-semibold text-slate-900">Tarif à venir</p>
                                @endif
                            </div>

                            <ul class="mt-5 flex-1 space-y-3 text-sm text-slate-700">
                                <li class="flex items-start gap-2.5">
                                    <span class="mt-0.5 text-emerald-700" aria-hidden="true">✓</span>
                                    <span>{{ $plan->user_limit ? 'Jusqu’à '.number_format($plan->user_limit, 0, ',', ' ').' utilisateur'.($plan->user_limit > 1 ? 's' : '') : 'Utilisateurs sans limite définie' }}</span>
                                </li>
                                <li class="flex items-start gap-2.5">
                                    <span class="mt-0.5 text-emerald-700" aria-hidden="true">✓</span>
                                    <span>{{ $plan->product_limit ? 'Jusqu’à '.number_format($plan->product_limit, 0, ',', ' ').' produits' : 'Produits sans limite définie' }}</span>
                                </li>
                                <li class="flex items-start gap-2.5">
                                    <span class="mt-0.5 {{ $plan->kpis_enabled ? 'text-emerald-700' : 'text-slate-400' }}" aria-hidden="true">{{ $plan->kpis_enabled ? '✓' : '—' }}</span>
                                    <span @class(['text-slate-500' => ! $plan->kpis_enabled])>Indicateurs KPI {{ $plan->kpis_enabled ? 'inclus' : 'non inclus' }}</span>
                                </li>
                                <li class="flex items-start gap-2.5">
                                    <span class="mt-0.5 text-emerald-700" aria-hidden="true">✓</span>
                                    <span>Un mois d’essai à la création de l’espace</span>
                                </li>
                            </ul>

                            <a href="{{ route('register') }}" class="mt-7 inline-flex items-center justify-center gap-2 rounded-xl border border-emerald-700 px-4 py-3 text-sm font-semibold text-emerald-800 transition hover:bg-emerald-700 hover:text-white">
                                Créer mon espace
                                <span aria-hidden="true">→</span>
                            </a>
                        </article>
                    @empty
                        <p class="rounded-2xl border border-slate-200 bg-white p-6 text-center text-sm text-slate-600">Les forfaits seront bientôt disponibles.</p>
                    @endforelse
                </div>

                <p class="mt-6 text-center text-xs leading-5 text-slate-500">Après l’essai, vous pouvez demander un forfait depuis votre espace. L’activation est confirmée par l’administration.</p>
            </div>
        </section>

        <section id="questions" class="border-t border-slate-100 bg-slate-50/70 px-5 py-20 sm:px-8 sm:py-24 lg:px-10">
            <div class="mx-auto grid max-w-7xl gap-12 lg:grid-cols-[0.72fr_1.28fr]">
                <div>
                    <span class="text-xs font-bold uppercase tracking-[0.2em] text-emerald-700">Questions fréquentes</span>
                    <h2 class="mt-4 text-3xl font-semibold tracking-tight text-slate-950">Avant de commencer.</h2>
                    <p class="mt-4 text-sm leading-6 text-slate-600">Quelques réponses pour savoir précisément ce que PharmaGest vous permet de faire aujourd’hui.</p>
                </div>

                <div class="space-y-3">
                    <details class="group rounded-2xl border border-slate-200 bg-white p-5 open:border-emerald-200">
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-4 text-sm font-semibold text-slate-900">
                            À qui s’adresse PharmaGest ?
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-slate-100 text-slate-600 transition group-open:rotate-45 group-open:bg-emerald-100 group-open:text-emerald-800" aria-hidden="true">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"><path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                            </span>
                        </summary>
                        <p class="mt-3 pr-8 text-sm leading-6 text-slate-600">PharmaGest est conçu pour les entreprises qui gèrent des produits pharmaceutiques, leurs approvisionnements et leurs ventes auprès de clients professionnels comme les pharmacies et les cliniques.</p>
                    </details>

                    <details class="group rounded-2xl border border-slate-200 bg-white p-5 open:border-emerald-200">
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-4 text-sm font-semibold text-slate-900">
                            Comment le stock est-il mis à jour ?
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-slate-100 text-slate-600 transition group-open:rotate-45 group-open:bg-emerald-100 group-open:text-emerald-800" aria-hidden="true"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"><path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></span>
                        </summary>
                        <p class="mt-3 pr-8 text-sm leading-6 text-slate-600">La réception d’une commande ajoute les quantités reçues. La validation d’une vente vérifie la disponibilité puis enregistre la sortie correspondante. Chaque mouvement est consultable dans l’historique.</p>
                    </details>

                    <details class="group rounded-2xl border border-slate-200 bg-white p-5 open:border-emerald-200">
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-4 text-sm font-semibold text-slate-900">
                            Puis-je donner un accès à mes employés ?
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-slate-100 text-slate-600 transition group-open:rotate-45 group-open:bg-emerald-100 group-open:text-emerald-800" aria-hidden="true"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"><path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></span>
                        </summary>
                        <p class="mt-3 pr-8 text-sm leading-6 text-slate-600">Oui. L’administrateur peut créer des comptes et leur attribuer les rôles disponibles. Chaque compte travaille dans l’espace de son entreprise.</p>
                    </details>

                    <details class="group rounded-2xl border border-slate-200 bg-white p-5 open:border-emerald-200">
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-4 text-sm font-semibold text-slate-900">
                            Que se passe-t-il après l’essai d’un mois ?
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-slate-100 text-slate-600 transition group-open:rotate-45 group-open:bg-emerald-100 group-open:text-emerald-800" aria-hidden="true"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"><path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></span>
                        </summary>
                        <p class="mt-3 pr-8 text-sm leading-6 text-slate-600">Vous pouvez demander votre forfait dans votre espace. L’administration confirme ensuite son activation. Le paiement en ligne n’est pas encore disponible.</p>
                    </details>
                </div>
            </div>
        </section>
        <section class="px-5 py-16 sm:px-8 sm:py-20 lg:px-10" aria-labelledby="landing-cta-title">
            <div data-landing-reveal class="landing-cta mx-auto max-w-5xl rounded-[2rem] border border-transparent bg-emerald-700 px-6 py-10 text-center text-white shadow-xl shadow-emerald-900/15 sm:px-10 sm:py-14">
                <h2 id="landing-cta-title" class="mx-auto max-w-2xl text-2xl font-bold tracking-tight sm:text-4xl">Prêt à mieux voir l’ensemble de votre activité ?</h2>
                <p class="mx-auto mt-4 max-w-xl text-base font-semibold leading-relaxed text-slate-100">Créez l’espace de votre entreprise et découvrez les outils PharmaGest à votre rythme.</p>
                <a href="{{ route('register') }}" class="mt-7 inline-flex items-center justify-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-semibold text-emerald-800 shadow-sm transition hover:-translate-y-0.5 hover:bg-emerald-50 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-emerald-700">
                    Créer mon espace
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
            </div>
        </section>
    </main>

    <footer class="border-t border-slate-200 bg-white">
        <div class="mx-auto flex max-w-7xl flex-col gap-5 px-5 py-7 sm:px-8 md:flex-row md:items-center md:justify-between lg:px-10">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5" aria-label="PharmaGest, accueil">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-700 text-white">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><rect x="3" y="3" width="18" height="18" rx="5" stroke="currentColor" stroke-width="1.5"/></svg>
                </span>
                <span class="text-sm font-bold text-slate-900">PharmaGest</span>
            </a>
            <p class="text-xs text-slate-500">© {{ now()->year }} PharmaGest. La gestion pharmaceutique, plus claire.</p>
            <div class="flex items-center gap-5 text-sm font-medium text-slate-600">
                <a href="{{ route('login') }}" class="transition hover:text-emerald-800">Connexion</a>
                <a href="{{ route('register') }}" class="transition hover:text-emerald-800">Créer un espace</a>
            </div>
        </div>
    </footer>
</body>
</html>
