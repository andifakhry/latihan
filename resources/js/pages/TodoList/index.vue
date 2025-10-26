<script lang="ts">
import AppLayout from '@/layouts/AppLayout.vue'
import { Head } from '@inertiajs/vue3'
import { type BreadcrumbItem } from '@/types'
import KanbanBoard from './kanbanboard.vue'


const breadcrumbs: BreadcrumbItem[] = [
  { title: 'To-do List',
    href: '/todolist'
  }
]
</script>
<template>
  <head tittle="To-do List" />
  <AppLayout :breadcrumbs="breadcrumbs"
  >
<KanbanBoard />
</AppLayout>
</template>