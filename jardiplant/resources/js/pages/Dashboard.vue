<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, Link } from '@inertiajs/vue3';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: '/dashboard',
    },
];
</script>

<template>
    <Head title="Dashboard" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex flex-col gap-4 p-4">
            <h1 class="text-2xl font-semibold">Bienvenue dans Jardi Plant</h1>
            <p>Consultez et gérez les plantes de votre jardin personnel.</p>
            <div>
                <Link
                    :href="route('jardin.index')"
                    class="inline-block rounded bg-green-700 px-4 py-2 text-white hover:bg-green-800"
                >
                    Accéder à mon jardin
                </Link>
            </div>
        </div>
    </AppLayout>
</template>
