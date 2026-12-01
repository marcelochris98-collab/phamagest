<x-app-layout>
    <x-slot name="header">Stock · {{ $medicament->nom }}</x-slot>

    <x-pharma.record-details :back="route('stock.index')" :fields="[
        'Quantité en stock' => $medicament->quantite_stock,
        'Seuil d’alerte' => $medicament->seuil_alerte,
        'Quantité vendable' => (int) $medicament->quantite_vendable,
        'Fournisseur' => $medicament->fournisseur?->nom,
    ]">
        <x-slot name="actions">
            @can(\App\Support\Permissions::MEDICAMENTS_MANAGE)
                <x-pharma.row-actions :edit="route('medicaments.edit', $medicament)"
                    :destroy="route('medicaments.destroy', $medicament)" confirmation="Supprimer ce médicament du catalogue ?" />
            @endcan
        </x-slot>
    </x-pharma.record-details>
    <x-pharma.card class="mt-6 p-5">
        <h2 class="mb-3 font-semibold">Lots en stock</h2>
        <ul class="space-y-2">
            @forelse ($medicament->lots->sortBy('date_peremption') as $lot)
                <li class="flex flex-wrap items-center justify-between gap-2 rounded-xl bg-slate-50 px-3 py-2 text-sm">
                    <span>Lot {{ $lot->numero }} · {{ $lot->quantite }} unité(s)</span>
                    <span @class(['text-rose-800' => $lot->date_peremption?->isBefore(today()), 'text-slate-600' => ! $lot->date_peremption?->isBefore(today())])>
                        {{ $lot->date_peremption?->format('d/m/Y') ?? 'Date inconnue' }}
                        @if ($lot->date_peremption?->isBefore(today())) · Expiré @endif
                    </span>
                </li>
            @empty
                <li class="text-sm text-slate-500">Aucun lot enregistré.</li>
            @endforelse
        </ul>
    </x-pharma.card>
    @can(\App\Support\Permissions::MEDICAMENTS_MANAGE)
        <x-pharma.card class="mt-6 p-5">
            <h2 class="mb-3 font-semibold">Ajustement du stock</h2>
            <form method="POST" action="{{ route('stock.ajustements.store', $medicament) }}" class="space-y-3"
                x-data="{ lot: @js((string) old('lot_id', '')), type: @js(old('type', 'inventaire')) }">
                @csrf
                <input type="hidden" name="operation" value="{{ old('operation', (string) \Illuminate\Support\Str::uuid()) }}">
                <div class="grid gap-3 sm:grid-cols-3">
                    <label class="text-sm">Type d’ajustement
                        <select name="type" x-model="type" class="mt-1 w-full rounded-lg border-slate-200">
                            <option value="inventaire">Inventaire</option><option value="perte">Perte ou retrait</option>
                        </select>
                    </label>
                    <label class="text-sm">Lot
                        <select name="lot_id" x-model="lot" class="mt-1 w-full rounded-lg border-slate-200">
                            <option value="">Enregistrer un nouveau lot</option>
                            @foreach ($medicament->lots as $lot)
                                <option value="{{ $lot->id }}">{{ $lot->numero }} · {{ $lot->quantite }} unités</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="text-sm">
                        <span x-text="type === 'perte' ? 'Quantité à retirer' : 'Quantité comptée'">Quantité comptée</span>
                        <input type="number" name="quantite" min="0" required value="{{ old('quantite') }}" class="mt-1 w-full rounded-lg border-slate-200">
                    </label>
                    <label class="text-sm" x-show="!lot && type === 'inventaire'">Numéro du nouveau lot
                        <input name="numero" :disabled="!!lot || type === 'perte'" value="{{ old('numero') }}" maxlength="100" class="mt-1 w-full rounded-lg border-slate-200">
                    </label>
                    <label class="text-sm" x-show="!lot && type === 'inventaire'">Date de péremption
                        <input type="date" name="date_peremption" :disabled="!!lot || type === 'perte'" value="{{ old('date_peremption') }}" class="mt-1 w-full rounded-lg border-slate-200">
                    </label>
                    <label class="text-sm">Motif
                        <input name="motif" required maxlength="230" value="{{ old('motif') }}" class="mt-1 w-full rounded-lg border-slate-200">
                    </label>
                </div>
                <x-pharma.button type="submit" icon="check">Enregistrer l’ajustement</x-pharma.button>
            </form>
        </x-pharma.card>
    @endcan
</x-app-layout>
