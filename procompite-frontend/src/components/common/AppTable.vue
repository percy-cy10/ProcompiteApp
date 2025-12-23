<!-- src/components/common/AppTable.vue -->
<template>
  <q-table
    :rows="rows"
    :columns="columns"
    :loading="loading"
    :pagination="localPagination"
    @update:pagination="onPaginationUpdate"
    :selected="localSelected"
    @update:selected="onSelectedUpdate"
    selection="multiple"
    :row-key="rowKey"
    :filter="filter"
  >
    <!-- Slots aquí -->
    <template v-slot:body-cell-actions="props">
      <q-td :props="props">
        <slot name="actions" :row="props.row"></slot>
      </q-td>
    </template>

    <template v-slot:top>
      <slot name="top"></slot>
    </template>

    <template v-slot:bottom>
      <slot name="bottom"></slot>
    </template>
  </q-table>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
  rows: {
    type: Array,
    default: () => []
  },
  columns: {
    type: Array,
    default: () => []
  },
  loading: {
    type: Boolean,
    default: false
  },
  pagination: {
    type: Object,
    default: () => ({ page: 1, rowsPerPage: 10 })
  },
  selected: {
    type: Array,
    default: () => []
  },
  rowKey: {
    type: String,
    default: 'id'
  },
  filter: {
    type: [String, Object],
    default: ''
  }
})

const emit = defineEmits(['update:pagination', 'update:selected'])

// Use computed properties to avoid direct prop mutation
const localPagination = computed({
  get: () => props.pagination,
  set: (value) => emit('update:pagination', value)
})

const localSelected = computed({
  get: () => props.selected,
  set: (value) => emit('update:selected', value)
})

// Or use methods to handle updates
const onPaginationUpdate = (value) => {
  emit('update:pagination', value)
}

const onSelectedUpdate = (value) => {
  emit('update:selected', value)
}
</script>
