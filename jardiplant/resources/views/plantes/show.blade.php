<x-layout>
    <x-slot:title>{{ $plante->nom }}</x-slot>

    <a href="/plantes" class="text-green-800 underline">Retour au catalogue</a>

    <article class="mt-4 rounded-lg bg-white p-6 shadow-sm">
        <h1 class="text-3xl font-bold text-green-900">{{ $plante->nom }}</h1>
        <p class="mt-1 text-sm text-gray-600">Ajoutée par {{ $plante->user->name }}</p>
        <p class="mt-4 whitespace-pre-line">{{ $plante->description }}</p>

        <dl class="mt-6 grid gap-4 sm:grid-cols-3">
            <div>
                <dt class="text-sm text-gray-600">Type</dt>
                <dd class="font-semibold">{{ $plante->type->nom }}</dd>
            </div>
            <div>
                <dt class="text-sm text-gray-600">Exposition</dt>
                <dd class="font-semibold">{{ $plante->exposition }}</dd>
            </div>
            <div>
                <dt class="text-sm text-gray-600">Arrosage</dt>
                <dd class="font-semibold">{{ $plante->frequence_arrosage }}</dd>
            </div>
        </dl>

        @can('manage-plante', $plante)
            <div class="mt-6 flex gap-4">
                <a href="/jardin/{{ $plante->id }}/edit" class="text-green-800 underline">Modifier</a>
                <form method="POST" action="/jardin/{{ $plante->id }}" onsubmit="return confirm('Voulez-vous vraiment supprimer cette plante et ses conseils ?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-700 underline">Supprimer</button>
                </form>
            </div>
        @endcan
    </article>

    <section class="mt-8">
        <h2 class="text-2xl font-bold text-green-900">Conseils</h2>

        @if ($plante->conseils->isEmpty())
            <p class="mt-4 rounded bg-white p-6">Aucun conseil pour cette plante.</p>
        @else
            <ul class="mt-4 grid gap-4">
                @foreach ($plante->conseils as $conseil)
                    <li class="rounded-lg bg-white p-6 shadow-sm">
                        <p class="whitespace-pre-line">{{ $conseil->contenu }}</p>
                        <p class="mt-2 text-sm text-gray-600">Par {{ $conseil->user->name }}</p>

                        @can('manage-conseil', $conseil)
                            <div class="mt-3 flex gap-4">
                                <a href="/conseils/{{ $conseil->id }}/edit" class="text-green-800 underline">Modifier</a>
                                <form method="POST" action="/conseils/{{ $conseil->id }}" onsubmit="return confirm('Voulez-vous vraiment supprimer ce conseil ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-700 underline">Supprimer</button>
                                </form>
                            </div>
                        @endcan
                    </li>
                @endforeach
            </ul>
        @endif

        @if (Auth::check())
            <form method="POST" action="/conseils" class="mt-6 grid gap-4 rounded-lg bg-white p-6 shadow-sm">
                @csrf
                <input type="hidden" name="plante_id" value="{{ $plante->id }}">

                <div>
                    <label for="contenu">Partager un conseil</label>
                    <textarea name="contenu" id="contenu" rows="3" class="field" required>{{ old('contenu') }}</textarea>
                    @error('contenu')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <button type="submit" class="btn">Publier</button>
                </div>
            </form>
        @else
            <p class="mt-6"><a href="/login" class="text-green-800 underline">Connectez-vous</a> pour partager un conseil.</p>
        @endif
    </section>
</x-layout>
