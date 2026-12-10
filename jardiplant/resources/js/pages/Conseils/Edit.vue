<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';

type Plante = {
    id: number;
    nom: string;
};

type Conseil = {
    id: number;
    plante_id: number;
    contenu: string;
};

const props = defineProps<{
    conseil: Conseil;
    plantes: Plante[];
}>();

const form = useForm({
    plante_id: props.conseil.plante_id,
    contenu: props.conseil.contenu,
});

function submit(): void {
    form.put(route('conseils.update', props.conseil.id));
}
</script>

<template>
    <Head title="Modifier un conseil" />

    <main class="min-h-screen bg-green-50 px-6 py-8 text-gray-800">
        <header class="mx-auto flex max-w-3xl items-center justify-between">
            <h1 class="text-2xl font-bold text-green-800">Modifier un conseil</h1>
            <Link href="/" class="text-green-800 hover:underline">Retour au catalogue</Link>
        </header>

        <section class="mx-auto mt-8 max-w-3xl rounded-lg bg-white p-6 shadow-sm">
            <form @submit.prevent="submit" class="grid gap-4">
                <label class="grid gap-1">
                    Plante concernée
                    <select v-model="form.plante_id" class="rounded border-gray-300">
                        <option v-for="plante in plantes" :key="plante.id" :value="plante.id">
                            {{ plante.nom }}
                        </option>
                    </select>
                    <span v-if="form.errors.plante_id" class="text-sm text-red-600">
                        {{ form.errors.plante_id }}
                    </span>
                </label>

                <label class="grid gap-1">
                    Votre conseil
                    <textarea v-model="form.contenu" rows="5" class="rounded border-gray-300" />
                    <span v-if="form.errors.contenu" class="text-sm text-red-600">
                        {{ form.errors.contenu }}
                    </span>
                </label>

                <div class="flex gap-4">
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="rounded bg-green-700 px-4 py-2 text-white hover:bg-green-800 disabled:opacity-50"
                    >
                        {{ form.processing ? 'Modification en cours…' : 'Enregistrer les modifications' }}
                    </button>
                    <Link href="/" class="self-center text-green-800 hover:underline">Annuler</Link>
                </div>
            </form>
        </section>
    </main>
</template>
