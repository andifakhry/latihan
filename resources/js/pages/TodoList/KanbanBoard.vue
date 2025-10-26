<script setup lang="ts">
import { ref } from 'vue'
import { Head } from '@inertiajs/vue3'
import AppLayout from '@/layouts/AppLayout.vue'
import { type BreadcrumbItem } from '@/types'
import KanbanColumn from './kanbancolumn.vue'

// Interface untuk task
interface Task {
  id: number
  title: string
  description?: string
  deadline?: string
  expanded?: boolean
}

// Breadcrumb
const breadcrumbs: BreadcrumbItem[] = [
  { title: 'To-Do List', href: '/todolist' },
]

// State tiap kolom
const todoTasks = ref<Task[]>([
  { id: 1, title: 'Belajar Laravel', description: '', deadline: '', expanded: false },
])
const inProgressTasks = ref<Task[]>([])
const inRenewTasks = ref<Task[]>([])
const doneTasks = ref<Task[]>([])

// 🔹 Tambah task baru ke kolom To Do
function addTask(task: { title: string; deadline?: string }) {
  todoTasks.value.push({
    id: Date.now(),
    title: task.title,
    description: '',
    deadline: task.deadline || '',
    expanded: false,
  })
}

// 🔹 Hapus task berdasarkan kolom
function deleteTask({ column, id }: { column: string; id: number }) {
  const map: Record<string, typeof todoTasks.value> = {
    todo: todoTasks.value,
    inProgress: inProgressTasks.value,
    inRenew: inRenewTasks.value,
    done: doneTasks.value,
  }
  const list = map[column]
  const index = list.findIndex(t => t.id === id)
  if (index !== -1) list.splice(index, 1)
}

// 🔹 Pindahkan task ke kolom berikut
function moveTask({ column, id }: { column: string; id: number }) {
  const map: Record<string, typeof todoTasks.value> = {
    todo: todoTasks.value,
    inProgress: inProgressTasks.value,
    inRenew: inRenewTasks.value,
    done: doneTasks.value,
  }

  const order = ['todo', 'inProgress', 'inRenew', 'done']
  const current = map[column]
  const nextIndex = order.indexOf(column) + 1
  const next = order[nextIndex] ? map[order[nextIndex]] : null

  if (!next) return
  const idx = current.findIndex(t => t.id === id)
  if (idx !== -1) {
    const task = JSON.parse(JSON.stringify(current.splice(idx, 1)[0]))
    next.push(task)
  }
}

// 🔹 Update data task (jika diedit)
function updateTask(task: Task) {
  // Bisa dikembangkan nanti jika ingin simpan ke backend
}
</script>

<template>
  <Head title="To-Do List" />

  <AppLayout :breadcrumbs="breadcrumbs">
    <div class="p-6 flex gap-4 overflow-x-auto">
      <!-- Column: To Do -->
      <KanbanColumn
        title="To Do"
        color="gray"
        column-key="todo"
        :tasks="todoTasks"
        is-addable
        @add-task="addTask"
        @move="moveTask"
        @delete="deleteTask"
        @update-task="updateTask"
      />

      <!-- Column: In Progress -->
      <KanbanColumn
        title="In Progress"
        color="yellow"
        column-key="inProgress"
        :tasks="inProgressTasks"
        @move="moveTask"
        @delete="deleteTask"
        @update-task="updateTask"
      />

      <!-- Column: In Renew -->
      <KanbanColumn
        title="In Renew"
        color="blue"
        column-key="inRenew"
        :tasks="inRenewTasks"
        @move="moveTask"
        @delete="deleteTask"
        @update-task="updateTask"
      />

      <!-- Column: Done -->
      <KanbanColumn
        title="Done"
        color="green"
        column-key="done"
        :tasks="doneTasks"
        is-last-column
        @delete="deleteTask"
        @update-task="updateTask"
      />
    </div>
  </AppLayout>
</template>
