<x-layout>
    <x-slot:title>Ajouter une plante</x-slot>

    <section class="mx-auto max-w-xl rounded-lg bg-white p-6 shadow-sm">
        <h1 class="text-2xl font-bold text-green-900">Ajouter une plante</h1>

        <form method="POST" action="/jardin" class="mt-6 grid gap-4">
            @csrf
            <x-plante-fields :types="$types" />

            <div class="flex items-center gap-4">
                <button type="submit" class="btn">Ajouter la plante</button>
                <a href="/jardin" class="text-green-800 underline">Annuler</a>
            </div>
        </form>
    </section>
</x-layout>
