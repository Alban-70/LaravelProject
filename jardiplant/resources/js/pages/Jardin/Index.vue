<script setup lang="ts">
import { Head, Link, router, useForm } from '@inertiajs/vue3';

type Type = {
    id: number;
    nom: string;
};

type Plante = {
    id: number;
    nom: string;
    description: string;
    exposition: string;
    frequence_arrosage: string;
    type: Type;
};

defineProps<{
    plantes: Plante[];
    types: Type[];
}>();

const form = useForm({
    nom: '',
    description: '',
    exposition: '',
    frequence_arrosage: '',
    type_id: 0,
});

function submit(): void {
    form.post(route('jardin.store'), {
        onSuccess: () => form.reset(),
    });
}

function deletePlant(id: number): void {
    if (window.confirm('Voulez-vous vraiment supprimer cette plante ?')) {
        router.delete(route('jardin.destroy', id));
    }
}
</script>

<template>
    <Head title="Mon jardin" />

    <main class="min-h-screen bg-green-50 px-6 py-8 text-gray-800">
        <header class="mx-auto flex max-w-5xl items-center justify-between">
            <h1 class="text-2xl font-bold text-green-800">Mon jardin</h1>
            <Link href="/" class="text-green-800 hover:underline">Retour au catalogue</Link>
        </header>

        <section class="mx-auto mt-8 max-w-5xl">
            <form @submit.prevent="submit" class="rounded-lg bg-white p-6 shadow-sm">
                <h2 class="text-xl font-semibold text-green-900">Ajouter une plante</h2>

                <div class="mt-4 grid gap-4 md:grid-cols-2">
                    <label class="grid gap-1">
                        Nom
                        <input v-model="form.nom" type="text" class="rounded border-gray-300" />
                        <span v-if="form.errors.nom" class="text-sm text-red-600">{{ form.errors.nom }}</span>
                    </label>

                    <label class="grid gap-1">
                        Type
                        <select v-model="form.type_id" class="rounded border-gray-300">
                            <option :value="0" disabled>Choisir un type</option>
                            <option v-for="type in types" :key="type.id" :value="type.id">
                                {{ type.nom }}
                            </option>
                        </select>
                        <span v-if="form.errors.type_id" class="text-sm text-red-600">
                            {{ form.errors.type_id }}
                        </span>
                    </label>

                    <label class="grid gap-1 md:col-span-2">
                        Description
                        <textarea v-model="form.description" rows="3" class="rounded border-gray-300" />
                        <span v-if="form.errors.description" class="text-sm text-red-600">
                            {{ form.errors.description }}
                        </span>
                    </label>

                    <label class="grid gap-1">
                        Exposition
                        <input v-model="form.exposition" type="text" class="rounded border-gray-300" />
                        <span v-if="form.errors.exposition" class="text-sm text-red-600">
                            {{ form.errors.exposition }}
                        </span>
                    </label>

                    <label class="grid gap-1">
                        Fréquence d’arrosage
                        <input v-model="form.frequence_arrosage" type="text" class="rounded border-gray-300" />
                        <span v-if="form.errors.frequence_arrosage" class="text-sm text-red-600">
                            {{ form.errors.frequence_arrosage }}
                        </span>
                    </label>
                </div>

                <button
                    type="submit"
                    :disabled="form.processing"
                    class="mt-5 rounded bg-green-700 px-4 py-2 text-white hover:bg-green-800 disabled:opacity-50"
                >
                    {{ form.processing ? 'Ajout en cours…' : 'Ajouter la plante' }}
                </button>

                <p v-if="form.recentlySuccessful" class="mt-3 text-green-700">
                    La plante a été ajoutée à votre jardin.
                </p>
            </form>

            <section class="mt-8">
                <h2 class="text-xl font-semibold text-green-900">Mes plantes</h2>

                <p v-if="plantes.length === 0" class="mt-4 rounded bg-white p-6">
                    Votre jardin ne contient pas encore de plante.
                </p>

                <div v-else class="mt-4 grid gap-6 md:grid-cols-2">
                    <article
                        v-for="plante in plantes"
                        :key="plante.id"
                        class="rounded-lg bg-white p-6 shadow-sm"
                    >
                        <h3 class="text-lg font-semibold text-green-800">{{ plante.nom }}</h3>
                        <p class="mt-2">{{ plante.description }}</p>
                        <p class="mt-2"><strong>Type :</strong> {{ plante.type.nom }}</p>
                        <p><strong>Exposition :</strong> {{ plante.exposition }}</p>
                        <p><strong>Arrosage :</strong> {{ plante.frequence_arrosage }}</p>
                        <div class="mt-4 flex gap-3">
                            <Link
                                :href="route('jardin.edit', plante.id)"
                                class="text-green-800 hover:underline"
                            >
                                Modifier
                            </Link>
                            <button
                                type="button"
                                class="text-red-700 hover:underline"
                                @click="deletePlant(plante.id)"
                            >
                                Supprimer
                            </button>
                        </div>
                    </article>
                </div>
            </section>
        </section>
    </main>
</template>
