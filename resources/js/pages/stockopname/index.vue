<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/vue3';


const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Stock Opname',
        href: '/stockopname',
    },
];
</script>

<template>
    <Head title="stockopname" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="p-4">
           test 1 2 3
        </div>
    </AppLayout>
</template>
