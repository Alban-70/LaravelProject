<x-layout>
    <x-slot:title>Catalogue</x-slot>

    <h1 class="text-3xl font-bold text-green-900">Catalogue des plantes</h1>

    <form method="GET" action="/plantes" class="mt-6 flex flex-wrap items-end gap-3">
        <div>
            <label for="type">Type de plante</label>
            <select name="type" id="type" class="field">
                <option value="">Tous les types</option>
                @foreach ($types as $type)
                    <option value="{{ $type->id }}" @if ($type->id === $typeId) selected @endif>{{ $type->nom }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn">Filtrer</button>
    </form>

    @if ($plantes->isEmpty())
        <p class="mt-8 rounded bg-white p-6">Aucune plante ne correspond à votre recherche.</p>
    @else
        <div class="mt-8 grid gap-6 md:grid-cols-2">
            @foreach ($plantes as $plante)
                <x-plante-card :plante="$plante" />
            @endforeach
        </div>
    @endif
</x-layout>
