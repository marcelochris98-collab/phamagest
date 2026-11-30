<x-app-layout>
    <x-slot name="header">Modifier le client</x-slot>
    <form method="POST" action="{{ route('clients.update', $client) }}" class="max-w-3xl">
        @csrf @method('PUT')
        <x-pharma.card class="p-6">@include('clients._form')</x-pharma.card>
        <div class="mt-6 flex gap-3">
            <x-pharma.button type="submit" icon="check">Mettre à jour</x-pharma.button>
            <x-pharma.button :href="route('clients.index')" variant="ghost">Annuler</x-pharma.button>
        </div>
    </form>
    <x-pharma.row-actions class="mt-4" :destroy="route('clients.destroy', $client)"
        confirmation="Supprimer ce client ?" />
</x-app-layout>
