<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';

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
    type_id: number;
};

const props = defineProps<{
    plante: Plante;
    types: Type[];
}>();

const form = useForm({
    nom: props.plante.nom,
    description: props.plante.description,
    exposition: props.plante.exposition,
    frequence_arrosage: props.plante.frequence_arrosage,
    type_id: props.plante.type_id,
});

function submit(): void {
    form.put(route('jardin.update', props.plante.id));
}
</script>

<template>
    <Head title="Modifier une plante" />

    <main class="min-h-screen bg-green-50 px-6 py-8 text-gray-800">
        <header class="mx-auto flex max-w-5xl items-center justify-between">
            <h1 class="text-2xl font-bold text-green-800">Modifier une plante</h1>
            <Link :href="route('jardin.index')" class="text-green-800 hover:underline">
                Retour à mon jardin
            </Link>
        </header>

        <section class="mx-auto mt-8 max-w-5xl">
            <form @submit.prevent="submit" class="rounded-lg bg-white p-6 shadow-sm">
                <div class="grid gap-4 md:grid-cols-2">
                    <label class="grid gap-1">
                        Nom
                        <input v-model="form.nom" type="text" class="rounded border-gray-300" />
                        <span v-if="form.errors.nom" class="text-sm text-red-600">{{ form.errors.nom }}</span>
                    </label>

                    <label class="grid gap-1">
                        Type
                        <select v-model="form.type_id" class="rounded border-gray-300">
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
                    {{ form.processing ? 'Modification en cours…' : 'Enregistrer les modifications' }}
                </button>
            </form>
        </section>
    </main>
</template>
