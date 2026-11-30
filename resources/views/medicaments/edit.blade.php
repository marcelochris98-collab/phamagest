<x-app-layout>
    <x-slot name="header">Modifier le médicament</x-slot>
    <form method="POST" action="{{ route('medicaments.update', $medicament) }}" class="max-w-3xl">
        @csrf @method('PUT')
        <x-pharma.card class="p-6">@include('medicaments._form')</x-pharma.card>
        <div class="mt-6 flex gap-3">
            <x-pharma.button type="submit" icon="check">Mettre à jour</x-pharma.button>
            <x-pharma.button :href="route('medicaments.index')" variant="ghost">Annuler</x-pharma.button>
        </div>
    </form>
    <x-pharma.row-actions class="mt-4" :destroy="route('medicaments.destroy', $medicament)"
        confirmation="Supprimer ce médicament ?" />
</x-app-layout>
