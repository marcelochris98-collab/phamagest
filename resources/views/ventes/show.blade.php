<x-app-layout>
    <x-slot name="header">Vente #{{ $vente->id }}</x-slot>

    <div class="mb-6 flex flex-wrap gap-3">
        @if ($vente->statut === \App\Enums\VenteStatut::Brouillon)
            @can(\App\Support\Permissions::VENTES_VALIDATE)
                <form method="POST" action="{{ route('ventes.validate', $vente) }}" onsubmit="return confirm('Valider cette vente et déduire le stock ?')">
                    @csrf
                    <x-pharma.button type="submit" icon="check">Valider la vente</x-pharma.button>
                </form>
            @endcan
            @can(\App\Support\Permissions::VENTES_CREATE)
                <x-pharma.row-actions :edit="route('ventes.edit', $vente)"
                    :destroy="route('ventes.destroy', $vente)" confirmation="Supprimer ce brouillon ?" />
            @endcan
        @endif
        @if ($vente->statut === \App\Enums\VenteStatut::Validee)
            @can(\App\Support\Permissions::VENTES_INVOICE)
                <x-pharma.button :href="route('ventes.invoice', $vente)" icon="download" data-no-page-loader>Télécharger facture PDF</x-pharma.button>
            @endcan
        @endif
        <x-pharma.button :href="route('ventes.index')" variant="ghost" icon="back">Retour</x-pharma.button>
    </div>

    <x-pharma.card class="p-6 mb-6">
        <dl class="grid gap-4 sm:grid-cols-2 text-sm">
            <div><dt class="text-slate-500">Client</dt><dd class="font-medium">{{ $vente->facture['client']['nom'] ?? $vente->client->nom }}</dd></div>
            <div><dt class="text-slate-500">Vendeur</dt><dd>{{ $vente->facture['vendeur'] ?? $vente->user->name }}</dd></div>
            <div><dt class="text-slate-500">Statut</dt><dd>
                @php $vc = match($vente->statut->value) { 'validee' => 'emerald', 'annulee' => 'red', default => 'slate' }; @endphp
                <x-pharma.badge :color="$vc">{{ $vente->statut->label() }}</x-pharma.badge>
            </dd></div>
            <div><dt class="text-slate-500">Date</dt><dd>{{ $vente->date_vente->format('d/m/Y H:i') }}</dd></div>
        </dl>
    </x-pharma.card>

    <x-pharma.card class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-100 text-sm">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-4 py-3 text-left">Médicament</th>
                    <th class="px-4 py-3 text-left">Quantité</th>
                    <th class="px-4 py-3 text-left">Prix unit.</th>
                    <th class="px-4 py-3 text-right">Total ligne</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($vente->items as $item)
                    <tr>
                        <td class="px-4 py-3">{{ $vente->facture['lignes'][$loop->index]['nom'] ?? $item->medicament->nom }}</td>
                        <td class="px-4 py-3">{{ $item->quantite }}</td>
                        <td class="px-4 py-3">{{ \App\Support\Montant::afficher($item->prix_unitaire) }} F</td>
                        <td class="px-4 py-3 text-right font-medium">{{ \App\Support\Montant::afficher(\App\Support\Montant::total([$item->only(['quantite', 'prix_unitaire'])])) }} F</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="bg-emerald-50 font-bold text-emerald-900">
                    <td colspan="3" class="px-4 py-3 text-right">Total</td>
                    <td class="px-4 py-3 text-right">{{ \App\Support\Montant::afficher($vente->total) }} FCFA</td>
                </tr>
            </tfoot>
        </table>
    </x-pharma.card>
    @if ($vente->statut === \App\Enums\VenteStatut::Validee)
        <x-pharma.card class="mt-6 space-y-4 p-5">
            <h2 class="font-semibold">Retours</h2>
            @foreach ($vente->items as $item)
                @php
                    $reliquat = $item->quantite - $item->retours->sum('quantite');
                    $originLots = $item->mouvements
                        ->filter(fn ($move) => $move->type === \App\Enums\MouvementStockType::Sortie && $move->lot && ! $move->lot->date_peremption?->isBefore(today()))
                        ->groupBy('stock_lot_id');
                @endphp
                <section class="rounded-xl border border-slate-200 p-3">
                    <h3 class="text-sm font-medium">{{ $vente->facture['lignes'][$loop->index]['nom'] ?? $item->medicament->nom }}</h3>
                    @foreach ($item->retours as $retour)
                        <p class="mt-2 text-sm text-slate-600">
                            {{ $retour->quantite }} unité(s) · {{ \App\Support\Montant::afficher($retour->montant) }} FCFA · {{ $retour->motif }}
                            · {{ $retour->lot ? 'Réintégré au lot '.$retour->lot->numero : 'Sans réintégration' }}
                        </p>
                    @endforeach
                    @can(\App\Support\Permissions::VENTES_VALIDATE)
                        @if ($reliquat > 0)
                            <form method="POST" action="{{ route('ventes.retours.store', $vente) }}" class="mt-3 space-y-3">
                                @csrf
                                <input type="hidden" name="operation" value="{{ (string) \Illuminate\Support\Str::uuid() }}">
                                <input type="hidden" name="item_id" value="{{ $item->id }}">
                                <div class="grid gap-3 sm:grid-cols-3">
                                    <label class="text-sm">Quantité (max. {{ $reliquat }})
                                        <input type="number" name="quantite" required min="1" max="{{ $reliquat }}" class="mt-1 w-full rounded-lg border-slate-200">
                                    </label>
                                    <label class="text-sm">Réintégration au stock
                                        <select name="lot_id" class="mt-1 w-full rounded-lg border-slate-200">
                                            <option value="">Sans réintégration</option>
                                            @foreach ($originLots as $lotId => $moves)
                                                @if ($moves->sum('quantite') > $item->retours->where('stock_lot_id', $lotId)->sum('quantite'))
                                                    <option value="{{ $lotId }}">Lot {{ $moves->first()->lot->numero }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </label>
                                    <label class="text-sm">Motif
                                        <input name="motif" required maxlength="230" class="mt-1 w-full rounded-lg border-slate-200">
                                    </label>
                                </div>
                                <x-pharma.button type="submit" variant="secondary">Enregistrer le retour</x-pharma.button>
                            </form>
                        @endif
                    @endcan
                </section>
            @endforeach
        </x-pharma.card>
    @endif
</x-app-layout>
