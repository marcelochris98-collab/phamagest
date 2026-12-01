<x-app-layout>
    <x-slot name="header">{{ $medicament->nom }}</x-slot>

    <x-pharma.record-details :back="route('medicaments.index')" :fields="[
        'DCI' => $medicament->dci,
        'Forme' => $medicament->forme,
        'Dosage' => $medicament->dosage,
        'Fournisseur' => $medicament->fournisseur?->nom,
        'Quantité en stock' => $medicament->quantite_stock,
        'Seuil d’alerte' => $medicament->seuil_alerte,
    ]">
        <x-slot name="actions">
            @can(\App\Support\Permissions::MEDICAMENTS_MANAGE)
                <x-pharma.row-actions :edit="route('medicaments.edit', $medicament)"
                    :destroy="route('medicaments.destroy', $medicament)" confirmation="Supprimer ce médicament ?" />
            @endcan
        </x-slot>
    </x-pharma.record-details>
    <x-pharma.card class="mt-6 p-5">
        <h2 class="mb-3 font-semibold">Références fournisseurs</h2>
        <ul class="space-y-2">
            @forelse ($medicament->fournisseurs as $supplier)
                <li class="flex flex-wrap items-center justify-between gap-2 rounded-xl bg-slate-50 p-3 text-sm">
                    <div>
                        <p class="font-medium">{{ $supplier->nom }}</p>
                        <p class="text-slate-600">{{ $supplier->pivot->reference ?? 'Sans référence' }}
                            @if ($supplier->pivot->prix_achat !== null) · {{ \App\Support\Montant::afficher($supplier->pivot->prix_achat) }} FCFA @endif
                            @if ($supplier->pivot->delai_jours !== null) · {{ $supplier->pivot->delai_jours }} j @endif
                        </p>
                    </div>
                    @can(\App\Support\Permissions::MEDICAMENTS_MANAGE)
                        <x-pharma.row-actions :destroy="route('medicaments.fournisseurs.destroy', [$medicament, $supplier])"
                            destroy-label="Retirer la référence" confirmation="Retirer cette référence fournisseur ?" />
                    @endcan
                </li>
            @empty
                <li class="text-sm text-slate-500">Aucune référence fournisseur.</li>
            @endforelse
        </ul>
        @can(\App\Support\Permissions::MEDICAMENTS_MANAGE)
            @if ($fournisseurs->isNotEmpty())
                <form method="POST" action="{{ route('medicaments.fournisseurs.store', $medicament) }}" class="mt-5 space-y-3">
                    @csrf
                    <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
                        <label class="text-sm">Fournisseur
                            <select name="fournisseur_id" required class="mt-1 w-full rounded-lg border-slate-200">
                                @foreach ($fournisseurs as $f)
                                    <option value="{{ $f->id }}" @selected(old('fournisseur_id') == $f->id)>{{ $f->nom }}</option>
                                @endforeach
                            </select>
                        </label>
                        <label class="text-sm">Référence <input name="reference" maxlength="100" value="{{ old('reference') }}" class="mt-1 w-full rounded-lg border-slate-200"></label>
                        <label class="text-sm">Prix d’achat (FCFA) <input type="number" name="prix_achat" min="0" step="0.01" value="{{ old('prix_achat') }}" class="mt-1 w-full rounded-lg border-slate-200"></label>
                        <label class="text-sm">Délai (jours) <input type="number" name="delai_jours" min="0" max="3650" value="{{ old('delai_jours') }}" class="mt-1 w-full rounded-lg border-slate-200"></label>
                    </div>
                    <x-pharma.button type="submit" icon="check">Enregistrer la référence</x-pharma.button>
                </form>
            @endif
        @endcan
    </x-pharma.card>
</x-app-layout>
