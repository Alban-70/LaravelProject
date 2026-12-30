<x-layout>
    <x-slot:title>Accueil</x-slot>

    <section>
        <h1 class="text-3xl font-bold text-green-900">Prenez soin de vos plantes</h1>
        <p class="mt-3 max-w-2xl">
            Consultez le catalogue et les conseils d’entretien, puis créez votre jardin pour suivre l’arrosage de vos plantes.
        </p>
        <div class="mt-6 flex flex-wrap gap-3">
            <a href="/plantes" class="btn">Voir le catalogue</a>
            @if (Auth::check())
                <a href="/jardin" class="btn-outline">Accéder à mon jardin</a>
            @else
                <a href="/register" class="btn-outline">Créer un compte</a>
            @endif
        </div>
    </section>

    <section class="mt-12">
        <h2 class="text-2xl font-bold text-green-900">Dernières plantes ajoutées</h2>

        @if ($plantes->isEmpty())
            <p class="mt-6 rounded bg-white p-6">Aucune plante n’a encore été ajoutée.</p>
        @else
            <div class="mt-6 grid gap-6 md:grid-cols-2">
                @foreach ($plantes as $plante)
                    <x-plante-card :plante="$plante" />
                @endforeach
            </div>
        @endif
    </section>
</x-layout>
