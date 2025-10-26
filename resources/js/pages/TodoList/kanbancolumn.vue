<script setup lang="ts">
import { ref } from 'vue'
import Draggable from 'vuedraggable'
import KanbanCard from './kanbancard.vue'

// Props dari parent
const props = defineProps<{
  title: string
  color: string // gray, yellow, blue, green
  columnKey: string
  tasks: {
    id: number
    title: string
    description?: string
    deadline?: string
    expanded?: boolean
  }[]
  isLastColumn?: boolean
  isAddable?: boolean
}>()

const emit = defineEmits(['move', 'delete', 'update-task', 'add-task'])

// Input untuk kolom “To Do”
const newTask = ref('')
const newDeadline = ref('')

function addTask() {
  if (!newTask.value.trim()) return
  emit('add-task', {
    title: newTask.value,
    deadline: newDeadline.value
  })
  newTask.value = ''
  newDeadline.value = ''
}
</script>

<template>
  <div :class="`bg-${color}-100 rounded-md w-auto p-4 flex-shrink-0`">
    <h2 class="font-bold mb-2">{{ title }}</h2>

    <!-- Input hanya muncul jika isAddable true -->
    <div v-if="isAddable" class="flex gap-2 mb-4">
      <input
        v-model="newTask"
        @keyup.enter="addTask"
        type="text"
        placeholder="Tambah task baru..."
        class="flex-1 p-2 border rounded-md"
      />
      <input
        v-model="newDeadline"
        @keyup.enter="addTask"
        type="date"
        class="p-2 border rounded-md"
      />
      <button
        @click="addTask"
        class="px-3 py-2 bg-blue-500 text-white rounded-md"
      >
        Tambah
      </button>
    </div>

    <!-- Draggable container -->
    <Draggable
      v-model="props.tasks"
      :group="'tasks'"
      item-key="id"
      class="min-h-[200px]"
    >
      <template #item="{ element }">
        <KanbanCard
          :task="element"
          :column-key="props.columnKey"
          :is-last-column="props.isLastColumn ?? false"
          @move="emit('move', $event)"
          @delete="emit('delete', $event)"
          @update-task="emit('update-task', $event)"
        />
      </template>
    </Draggable>
  </div>
</template>
