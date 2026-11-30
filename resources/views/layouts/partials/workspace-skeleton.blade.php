@php
    use App\Support\Permissions;

    $user = auth()->user();
    $tables = [
        'ventes.index' => ['columns' => ['number', 'name', 'text', 'number', 'badge', 'actions'], 'toolbar' => (int) $user->can(Permissions::VENTES_CREATE), 'fields' => 4, 'form' => 1, 'lines' => true],
        'commandes.index' => ['columns' => ['number', 'name', 'date', 'badge', 'actions'], 'toolbar' => (int) $user->can(Permissions::COMMANDES_MANAGE), 'fields' => 4, 'form' => 3, 'lines' => true],
        'medicaments.index' => ['columns' => ['name', 'number', 'number', 'date', 'actions'], 'toolbar' => (int) $user->can(Permissions::MEDICAMENTS_MANAGE), 'fields' => 7, 'form' => 8],
        'fournisseurs.index' => ['columns' => ['name', 'text', 'text', 'actions'], 'toolbar' => (int) $user->can(Permissions::FOURNISSEURS_MANAGE), 'fields' => 6, 'form' => 5],
        'clients.index' => ['columns' => ['name', 'badge', 'text', 'actions'], 'toolbar' => (int) $user->can(Permissions::CLIENTS_MANAGE), 'fields' => 4, 'form' => 4],
        'stock.index' => ['columns' => ['name', 'text', 'number', 'number', 'actions'], 'toolbar' => (int) $user->can(Permissions::STOCK_ALERTS) + (int) $user->can(Permissions::STOCK_MOVEMENTS), 'fields' => 4],
        'stock.mouvements' => ['columns' => ['date', 'name', 'badge', 'number', 'text', 'actions'], 'fields' => 5],
        'admin.users.index' => ['columns' => ['identity', 'badge', 'text', 'actions'], 'toolbar' => 1, 'fields' => 3, 'form' => 5],
    ];
    $dashboardCards = collect([
        Permissions::VENTES_VIEW,
        Permissions::MEDICAMENTS_VIEW,
        Permissions::STOCK_VIEW,
        Permissions::STOCK_ALERTS,
        Permissions::COMMANDES_VIEW,
    ])->filter(fn ($permission) => $user->can($permission))->count();
    $layouts = [
        'dashboard' => ['layout' => 'dashboard', 'cards' => $dashboardCards],
        'kpis.index' => ['layout' => 'dashboard', 'cards' => 4],
        'stock.alertes' => ['layout' => 'alerts'],
        'profile.edit' => ['layout' => 'settings'],
        'entreprise.subscription.status' => ['layout' => 'subscription'],
        'entreprise.verification.status' => ['layout' => 'settings'],
    ];
    foreach ($tables as $name => $table) {
        $layouts[$name] = ['layout' => 'table', ...$table];
    }
    $layoutsByPath = [];
    foreach ($layouts as $name => $layout) {
        $layoutsByPath[parse_url(route($name), PHP_URL_PATH)] = $layout;
    }
    $placeholder = 'workspace-placeholder block rounded-md';
@endphp

<div data-workspace-skeleton data-layouts="{{ json_encode($layoutsByPath, JSON_THROW_ON_ERROR) }}" hidden aria-hidden="true"
    class="workspace-skeleton fixed inset-x-0 top-16 bottom-[calc(4rem+env(safe-area-inset-bottom))] z-10 overflow-hidden px-4 pt-5 sm:px-6 lg:bottom-0 lg:left-72 lg:p-8">
    <div data-skeleton-content class="h-full"></div>

    <template data-skeleton-template="table">
        <div class="flex h-full flex-col pt-px pb-3 lg:pb-0">
            <div class="mb-3 flex shrink-0 items-center justify-between gap-2">
                <span class="{{ $placeholder }} h-6 w-32 max-w-[40%]"></span>
                <div class="flex gap-2" data-skeleton-toolbar></div>
            </div>
            <x-pharma.card class="flex min-h-0 flex-col">
                <div class="min-h-0 overflow-hidden">
                    <table class="w-full divide-y divide-slate-100 text-sm">
                        <thead class="bg-slate-50"><tr></tr></thead>
                        <tbody class="divide-y divide-slate-100"></tbody>
                    </table>
                </div>
                <div class="flex shrink-0 items-center justify-between gap-3 border-t border-slate-100 px-4 py-3">
                    <span class="{{ $placeholder }} h-3 w-28"></span>
                    <span class="{{ $placeholder }} h-7 w-24"></span>
                </div>
            </x-pharma.card>
        </div>
    </template>

    <template data-skeleton-template="dashboard">
        <div class="mb-5 space-y-2 lg:mb-8">
            <span class="{{ $placeholder }} h-6 w-44"></span>
            <span class="{{ $placeholder }} h-3 w-72 max-w-full"></span>
        </div>
        <x-pharma.card class="mb-6 space-y-3 p-4 lg:p-5">
            <span class="{{ $placeholder }} h-3 w-28"></span>
            <span class="{{ $placeholder }} h-6 w-60 max-w-full"></span>
        </x-pharma.card>
        <div data-skeleton-cards class="grid grid-cols-2 gap-3 lg:gap-4 xl:grid-cols-4"></div>
        <div class="mt-7 grid gap-6 xl:grid-cols-2">
            @for ($section = 0; $section < 2; $section++)
                <x-pharma.card class="space-y-4 p-5">
                    <span class="{{ $placeholder }} h-5 w-40"></span>
                    @for ($row = 0; $row < 4; $row++)
                        <span class="{{ $placeholder }} h-8 w-full"></span>
                    @endfor
                </x-pharma.card>
            @endfor
        </div>
    </template>

    <template data-skeleton-template="card">
        <x-pharma.card class="space-y-3 p-3 sm:p-5">
            <span class="{{ $placeholder }} h-3 w-28 max-w-full"></span>
            <span class="{{ $placeholder }} h-7 w-20 max-w-full"></span>
            <span class="{{ $placeholder }} h-3 w-24 max-w-full"></span>
        </x-pharma.card>
    </template>

    <template data-skeleton-template="alerts">
        <span class="{{ $placeholder }} mb-5 h-6 w-64 max-w-full lg:mb-8"></span>
        <div class="grid gap-8 lg:grid-cols-2">
            @for ($section = 0; $section < 2; $section++)
                <x-pharma.card class="space-y-3 p-6">
                    <span class="{{ $placeholder }} mb-4 h-4 w-36"></span>
                    @for ($row = 0; $row < 4; $row++)
                        <div class="flex min-h-12 items-center justify-between gap-4 rounded-xl bg-slate-50 px-3">
                            <span class="{{ $placeholder }} h-3 w-40 max-w-[70%]"></span>
                            <span class="{{ $placeholder }} h-3 w-12 shrink-0"></span>
                        </div>
                    @endfor
                </x-pharma.card>
            @endfor
        </div>
    </template>

    <template data-skeleton-template="record">
        <div class="mb-5 space-y-5 lg:mb-8">
            <span class="{{ $placeholder }} h-6 w-52 max-w-full"></span>
            <span class="{{ $placeholder }} h-10 w-32"></span>
        </div>
        <x-pharma.card class="p-5 sm:p-6">
            <div data-skeleton-fields class="grid gap-5 sm:grid-cols-2"></div>
        </x-pharma.card>
    </template>

    <template data-skeleton-template="form">
        <span class="{{ $placeholder }} mb-5 h-6 w-52 max-w-full lg:mb-8"></span>
        <div class="max-w-4xl space-y-5">
            <x-pharma.card class="space-y-5 p-5 sm:p-6">
                <div data-skeleton-fields class="grid gap-5 sm:grid-cols-2"></div>
            </x-pharma.card>
            <div class="flex gap-3">
                <span class="{{ $placeholder }} h-10 w-28"></span>
                <span class="{{ $placeholder }} h-10 w-20"></span>
            </div>
        </div>
    </template>

    <template data-skeleton-template="record-lines">
        <x-pharma.card class="mt-6">
            <div class="grid grid-cols-[2fr_1fr_1fr_1fr] gap-3 bg-slate-50 px-4 py-3">
                @for ($column = 0; $column < 4; $column++)
                    <span class="{{ $placeholder }} h-3 w-12 max-w-full"></span>
                @endfor
            </div>
            <div class="divide-y divide-slate-100">
                @for ($row = 0; $row < 3; $row++)
                    <div class="grid grid-cols-[2fr_1fr_1fr_1fr] gap-3 px-4 py-4">
                        <span class="{{ $placeholder }} h-4 w-36 max-w-full"></span>
                        @for ($column = 0; $column < 3; $column++)
                            <span class="{{ $placeholder }} h-4 w-12 max-w-full"></span>
                        @endfor
                    </div>
                @endfor
            </div>
            <div class="flex justify-end bg-slate-50 px-4 py-3">
                <span class="{{ $placeholder }} h-4 w-28"></span>
            </div>
        </x-pharma.card>
    </template>

    <template data-skeleton-template="field">
        <div class="space-y-2">
            <span class="{{ $placeholder }} h-3 w-24 max-w-full"></span>
            <span class="{{ $placeholder }} data-[control]:h-10 data-[control]:w-full h-4 w-36 max-w-full" data-skeleton-value></span>
        </div>
    </template>

    <template data-skeleton-template="lines">
        <div class="mt-5 space-y-3 rounded-xl border border-slate-200 p-4">
            <span class="{{ $placeholder }} h-4 w-36"></span>
            <div class="grid grid-cols-[2fr_1fr_1fr] gap-3">
                @for ($column = 0; $column < 3; $column++)
                    <span class="{{ $placeholder }} h-9"></span>
                @endfor
            </div>
        </div>
    </template>

    <template data-skeleton-template="settings">
        <span class="{{ $placeholder }} mb-5 h-6 w-40 lg:mb-8"></span>
        <div class="max-w-4xl space-y-5">
            @for ($section = 0; $section < 3; $section++)
                <x-pharma.card class="space-y-4 p-5">
                    <span class="{{ $placeholder }} h-5 w-36"></span>
                    <span class="{{ $placeholder }} h-3 w-64 max-w-full"></span>
                    <span class="{{ $placeholder }} h-10 w-full max-w-md"></span>
                </x-pharma.card>
            @endfor
        </div>
    </template>

    <template data-skeleton-template="subscription">
        <span class="{{ $placeholder }} mb-5 h-6 w-48 lg:mb-8"></span>
        <x-pharma.card class="mb-7 grid gap-4 p-6 sm:grid-cols-2">
            @for ($field = 0; $field < 4; $field++)
                <div class="space-y-2">
                    <span class="{{ $placeholder }} h-3 w-24"></span>
                    <span class="{{ $placeholder }} h-5 w-36 max-w-full"></span>
                </div>
            @endfor
        </x-pharma.card>
        <div class="grid gap-4 lg:grid-cols-3">
            @for ($plan = 0; $plan < 3; $plan++)
                <x-pharma.card class="space-y-4 p-5">
                    <span class="{{ $placeholder }} h-5 w-32"></span>
                    <span class="{{ $placeholder }} h-4 w-36 max-w-full"></span>
                    <span class="{{ $placeholder }} h-10 w-full"></span>
                </x-pharma.card>
            @endfor
        </div>
    </template>
</div>
