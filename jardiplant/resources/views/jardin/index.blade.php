<x-layout>
    <x-slot:title>Mon jardin</x-slot>

    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-3xl font-bold text-green-900">Mon jardin</h1>
        <a href="/jardin/create" class="btn">Ajouter une plante</a>
    </div>

    @if ($plantes->isEmpty())
        <p class="mt-8 rounded bg-white p-6">Votre jardin ne contient pas encore de plante.</p>
    @else
        <div class="mt-8 grid gap-6 md:grid-cols-2">
            @foreach ($plantes as $plante)
                <article class="rounded-lg bg-white p-6 shadow-sm">
                    <h2 class="text-xl font-semibold text-green-800">
                        <a href="/plantes/{{ $plante->id }}" class="hover:underline">{{ $plante->nom }}</a>
                    </h2>
                    <p class="mt-1 text-sm text-gray-600">{{ $plante->type->nom }}</p>
                    <p class="mt-3">Arrosage : <strong>{{ $plante->frequence_arrosage }}</strong></p>
                    <p>Exposition : <strong>{{ $plante->exposition }}</strong></p>

                    <div class="mt-4 flex gap-4">
                        <a href="/jardin/{{ $plante->id }}/edit" class="text-green-800 underline">Modifier</a>
                        <form method="POST" action="/jardin/{{ $plante->id }}" onsubmit="return confirm('Voulez-vous vraiment supprimer cette plante et ses conseils ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-700 underline">Supprimer</button>
                        </form>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</x-layout>
