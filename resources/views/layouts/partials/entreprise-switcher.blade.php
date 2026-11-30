<form method="POST" action="{{ route('entreprise.active') }}" class="flex items-center gap-2">
    @csrf
    <label for="{{ $selectId }}" class="sr-only">Espace entreprise</label>
    <select id="{{ $selectId }}" name="entreprise_id"
        class="min-w-0 max-w-48 rounded-xl border-slate-300 py-2 text-sm text-slate-700 shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
        @foreach ($availableEntreprises as $entreprise)
            <option value="{{ $entreprise->id }}" @selected($activeEntreprise->id === $entreprise->id)>{{ $entreprise->nom }}</option>
        @endforeach
    </select>
    <button type="submit" class="rounded-xl border border-slate-200 px-3 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-slate-900">
        Changer
    </button>
</form>
