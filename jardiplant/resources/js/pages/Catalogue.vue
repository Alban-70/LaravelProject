<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';

type Conseil = {
    id: number;
    contenu: string;
    user_id: number;
};

type Plante = {
    id: number;
    nom: string;
    description: string;
    exposition: string;
    frequence_arrosage: string;
    user: {
        name: string;
    };
    type: {
        nom: string;
    };
    conseils: Conseil[];
};

defineProps<{
    plantes: Plante[];
}>();

function deleteConseil(id: number): void {
    if (window.confirm('Voulez-vous vraiment supprimer ce conseil ?')) {
        router.delete(route('conseils.destroy', id));
    }
}
</script>

<template>
    <Head title="Catalogue des plantes" />

    <main class="min-h-screen bg-green-50 px-6 py-8 text-gray-800">
        <header class="mx-auto flex max-w-5xl items-center justify-between">
            <Link href="/" class="text-2xl font-bold text-green-800">Jardi Plant</Link>

            <nav class="flex gap-4">
                <template v-if="$page.props.auth.user">
                    <Link :href="route('jardin.index')" class="text-green-800 hover:underline">
                        Mon jardin
                    </Link>
                    <Link :href="route('conseils.create')" class="text-green-800 hover:underline">
                        Ajouter un conseil
                    </Link>
                    <Link
                        :href="route('logout')"
                        method="post"
                        as="button"
                        class="text-green-800 hover:underline"
                    >
                        Déconnexion
                    </Link>
                </template>
                <template v-else>
                    <Link href="/login" class="text-green-800 hover:underline">Connexion</Link>
                    <Link href="/register" class="text-green-800 hover:underline">Inscription</Link>
                </template>
            </nav>
        </header>

        <section class="mx-auto mt-12 max-w-5xl">
            <h1 class="text-3xl font-bold text-green-900">Catalogue des plantes</h1>
            <p class="mt-2 text-gray-600">Découvrez les plantes et les conseils de jardinage.</p>

            <p v-if="plantes.length === 0" class="mt-8 rounded bg-white p-6">
                Aucune plante n'est disponible pour le moment.
            </p>

            <div v-else class="mt-8 grid gap-6 md:grid-cols-2">
                <article
                    v-for="plante in plantes"
                    :key="plante.id"
                    class="rounded-lg bg-white p-6 shadow-sm"
                >
                    <h2 class="text-xl font-semibold text-green-800">{{ plante.nom }}</h2>
                    <p class="mt-1 text-sm text-gray-600">
                        <strong>Ajoutée par :</strong> {{ plante.user.name }}
                    </p>
                    <p class="mt-3">{{ plante.description }}</p>
                    <p class="mt-3"><strong>Type :</strong> {{ plante.type.nom }}</p>
                    <p><strong>Exposition :</strong> {{ plante.exposition }}</p>
                    <p><strong>Arrosage :</strong> {{ plante.frequence_arrosage }}</p>

                    <div class="mt-4">
                        <h3 class="font-semibold">Conseils</h3>
                        <ul v-if="plante.conseils.length > 0" class="mt-2 list-inside list-disc">
                            <li v-for="conseil in plante.conseils" :key="conseil.id" class="mb-2">
                                {{ conseil.contenu }}
                                <span
                                    v-if="$page.props.auth.user && conseil.user_id === $page.props.auth.user.id"
                                    class="ml-3 inline-flex gap-3"
                                >
                                    <Link
                                        :href="route('conseils.edit', conseil.id)"
                                        class="text-green-800 hover:underline"
                                    >
                                        Modifier
                                    </Link>
                                    <button
                                        type="button"
                                        class="text-red-700 hover:underline"
                                        @click="deleteConseil(conseil.id)"
                                    >
                                        Supprimer
                                    </button>
                                </span>
                            </li>
                        </ul>
                        <p v-else class="mt-2 text-gray-600">Aucun conseil pour cette plante.</p>
                    </div>
                </article>
            </div>
        </section>
    </main>
</template>
