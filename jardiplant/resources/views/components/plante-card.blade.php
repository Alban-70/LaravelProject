@props(['plante'])

<article class="rounded-lg bg-white p-6 shadow-sm">
    <h2 class="text-xl font-semibold text-green-800">
        <a href="/plantes/{{ $plante->id }}" class="hover:underline">{{ $plante->nom }}</a>
    </h2>
    <p class="mt-1 text-sm text-gray-600">{{ $plante->type->nom }}, ajoutée par {{ $plante->user->name }}</p>
    <p class="mt-3 line-clamp-3">{{ $plante->description }}</p>
</article>
