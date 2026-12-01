<x-app-layout>
    <x-slot name="header">Commande #{{ $commande->id }}</x-slot>

    <div class="mb-6 flex flex-wrap gap-3">
        @if ($commande->statut === \App\Enums\CommandeStatut::EnAttente && ! $commande->items->contains(fn ($item) => $item->quantite_recue > 0))
            @can(\App\Support\Permissions::COMMANDES_MANAGE)
                <x-pharma.row-actions :edit="route('commandes.edit', $commande)" />
                <form method="POST" action="{{ route('commandes.cancel', $commande) }}" onsubmit="return confirm('Annuler cette commande ?')">
                    @csrf
                    <x-pharma.button type="submit" variant="danger" icon="cancel">Annuler</x-pharma.button>
                </form>
            @endcan
        @endif
        @if ($commande->statut !== \App\Enums\CommandeStatut::Livree && ! $commande->items->contains(fn ($item) => $item->quantite_recue > 0))
            @can(\App\Support\Permissions::COMMANDES_MANAGE)
                <x-pharma.row-actions :destroy="route('commandes.destroy', $commande)" confirmation="Supprimer cette commande ?" />
            @endcan
        @endif
        <x-pharma.button :href="route('commandes.index')" variant="ghost" icon="back">Retour</x-pharma.button>
    </div>

    <x-pharma.card class="p-6 mb-6">
        <dl class="grid gap-4 sm:grid-cols-2 text-sm">
            <div><dt class="text-slate-500">Fournisseur</dt><dd class="font-medium">{{ $commande->fournisseur->nom }}</dd></div>
            <div><dt class="text-slate-500">Statut</dt><dd>
                @php $sc = match($commande->statut->value) { 'livree' => 'emerald', 'annulee' => 'red', default => 'amber' }; @endphp
                <x-pharma.badge :color="$sc">{{ $commande->statut === \App\Enums\CommandeStatut::EnAttente && $commande->items->sum('quantite_recue') > 0 ? 'Partiellement réceptionnée' : $commande->statut->label() }}</x-pharma.badge>
            </dd></div>
            <div><dt class="text-slate-500">Date commande</dt><dd>{{ $commande->date_commande->format('d/m/Y') }}</dd></div>
            <div><dt class="text-slate-500">Livraison prévue</dt><dd>{{ $commande->date_livraison_prevue?->format('d/m/Y') ?? '—' }}</dd></div>
        </dl>
    </x-pharma.card>

    <x-pharma.card class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-100 text-sm">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-4 py-3 text-left">Médicament</th>
                    <th class="px-4 py-3 text-left">Commandé</th>
                    <th class="px-4 py-3 text-left">Reçu</th>
                    <th class="px-4 py-3 text-left">Reliquat</th>
                    <th class="px-4 py-3 text-left">Prix unit.</th>
                    <th class="px-4 py-3 text-right">Total</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @php $total = 0; @endphp
                @foreach ($commande->items as $item)
                    @php $line = $item->quantite * $item->prix_unitaire; $total += $line; @endphp
                    <tr>
                        <td class="px-4 py-3">{{ $item->medicament->nom }}</td>
                        <td class="px-4 py-3">{{ $item->quantite }}</td>
                        <td class="px-4 py-3">{{ $item->quantite_recue }}</td>
                        <td class="px-4 py-3">{{ $item->quantite - $item->quantite_recue }}</td>
                        <td class="px-4 py-3">{{ number_format($item->prix_unitaire, 0, ',', ' ') }} F</td>
                        <td class="px-4 py-3 text-right font-medium">{{ number_format($line, 0, ',', ' ') }} F</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="bg-slate-50 font-semibold">
                    <td colspan="5" class="px-4 py-3 text-right">Total</td>
                    <td class="px-4 py-3 text-right">{{ number_format($total, 0, ',', ' ') }} FCFA</td>
                </tr>
            </tfoot>
        </table>
    </x-pharma.card>
    @if ($commande->items->contains(fn ($item) => $item->receptions->isNotEmpty()))
        <x-pharma.card class="mt-6 p-5">
            <h2 class="mb-3 font-semibold">Historique des réceptions</h2>
            <ul class="space-y-2 text-sm">
                @foreach ($commande->items as $item)
                    @foreach ($item->receptions as $reception)
                        <li class="flex flex-wrap items-center justify-between gap-2 rounded-xl bg-slate-50 p-3">
                            <div>
                                <p>{{ $item->medicament->nom }} · {{ $reception->quantite }} reçue(s)</p>
                                <p class="text-slate-600">Lot {{ $reception->lot?->numero ?? '—' }} · {{ $reception->date->format('d/m/Y H:i') }}
                                    @if ($reception->auteur) · {{ $reception->auteur->name }} @endif
                                </p>
                            </div>
                            @can(\App\Support\Permissions::STOCK_MOVEMENTS)
                                <x-pharma.row-actions :show="route('stock.mouvements.show', $reception)" />
                            @endcan
                        </li>
                    @endforeach
                @endforeach
            </ul>
        </x-pharma.card>
    @endif

    @if ($commande->statut === \App\Enums\CommandeStatut::EnAttente)
        @can(\App\Support\Permissions::COMMANDES_RECEIVE)
            <x-pharma.card class="mt-6 p-5">
                <h2 class="mb-3 font-semibold">Enregistrer une réception</h2>
                <p class="mb-4 text-sm text-slate-600">Indiquez les quantités effectivement reçues. Pour répartir une ligne sur plusieurs lots, enregistrez une réception par lot.</p>
                <form method="POST" action="{{ route('commandes.receive', $commande) }}" class="space-y-4">
                    @csrf
                    <input type="hidden" name="operation" value="{{ old('operation', (string) \Illuminate\Support\Str::uuid()) }}">
                    @foreach ($commande->items as $item)
                        @if ($item->quantite_recue < $item->quantite)
                            <fieldset class="grid gap-3 rounded-xl border border-slate-200 p-3 sm:grid-cols-3">
                                <legend class="px-1 text-sm font-medium">{{ $item->medicament->nom }} ({{ $item->quantite - $item->quantite_recue }} restantes)</legend>
                                <label class="text-sm">Quantité reçue
                                    <input type="number" name="receptions[{{ $item->id }}][quantite]" min="0" max="{{ $item->quantite - $item->quantite_recue }}" value="{{ old('receptions.'.$item->id.'.quantite') }}" class="mt-1 w-full rounded-lg border-slate-200">
                                </label>
                                <label class="text-sm">Numéro de lot
                                    <input name="receptions[{{ $item->id }}][numero]" maxlength="100" value="{{ old('receptions.'.$item->id.'.numero') }}" class="mt-1 w-full rounded-lg border-slate-200">
                                </label>
                                <label class="text-sm">Péremption
                                    <input type="date" name="receptions[{{ $item->id }}][date_peremption]" value="{{ old('receptions.'.$item->id.'.date_peremption') }}" class="mt-1 w-full rounded-lg border-slate-200">
                                </label>
                            </fieldset>
                        @endif
                    @endforeach
                    <x-pharma.button type="submit" icon="check">Enregistrer la réception</x-pharma.button>
                </form>
            </x-pharma.card>
        @endcan
    @endif
</x-app-layout>
