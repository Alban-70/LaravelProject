<x-layout>
    <x-slot:title>Modifier un conseil</x-slot>

    <section class="mx-auto max-w-xl rounded-lg bg-white p-6 shadow-sm">
        <h1 class="text-2xl font-bold text-green-900">Modifier mon conseil sur {{ $conseil->plante->nom }}</h1>

        <form method="POST" action="/conseils/{{ $conseil->id }}" class="mt-6 grid gap-4">
            @csrf
            @method('PUT')

            <div>
                <label for="contenu">Votre conseil</label>
                <textarea name="contenu" id="contenu" rows="4" class="field" required>{{ old('contenu', $conseil->contenu) }}</textarea>
                @error('contenu')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-4">
                <button type="submit" class="btn">Enregistrer</button>
                <a href="/plantes/{{ $conseil->plante_id }}" class="text-green-800 underline">Annuler</a>
            </div>
        </form>
    </section>
</x-layout>
