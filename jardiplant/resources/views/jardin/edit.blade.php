<x-layout>
    <x-slot:title>Modifier {{ $plante->nom }}</x-slot>

    <section class="mx-auto max-w-xl rounded-lg bg-white p-6 shadow-sm">
        <h1 class="text-2xl font-bold text-green-900">Modifier {{ $plante->nom }}</h1>

        <form method="POST" action="/jardin/{{ $plante->id }}" class="mt-6 grid gap-4">
            @csrf
            @method('PUT')
            <x-plante-fields :types="$types" :plante="$plante" />

            <div class="flex items-center gap-4">
                <button type="submit" class="btn">Enregistrer</button>
                <a href="/jardin" class="text-green-800 underline">Annuler</a>
            </div>
        </form>
    </section>
</x-layout>
