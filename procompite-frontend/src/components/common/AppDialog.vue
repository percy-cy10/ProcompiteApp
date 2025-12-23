<!-- filepath: c:\laragon\www\procompite-app\procompite-frontend\src\components\common\AppDialog.vue -->
<template>
  <q-dialog
    v-model="isOpen"
    :persistent="persistent"
    @hide="onHide"
  >
    <q-card class="app-dialog">
      <q-card-section class="app-dialog__header">
        <div class="text-h6">{{ title }}</div>
        <q-space />
        <q-btn icon="close" flat round dense @click="onClose" />
      </q-card-section>

      <q-separator />

      <q-card-section class="app-dialog__body">
        <slot />
      </q-card-section>

      <q-separator v-if="$slots.footer" />

      <q-card-section v-if="$slots.footer" class="app-dialog__footer">
        <slot name="footer" />
      </q-card-section>
    </q-card>
  </q-dialog>
</template>

<script setup>
import { ref, watch } from 'vue'

const props = defineProps({
  modelValue: {
    type: Boolean,
    default: false
  },
  title: {
    type: String,
    required: true
  },
  persistent: {
    type: Boolean,
    default: false
  }
})

const emit = defineEmits(['update:modelValue', 'close'])

const isOpen = ref(props.modelValue)

watch(() => props.modelValue, (newVal) => {
  isOpen.value = newVal
})

watch(isOpen, (newVal) => {
  emit('update:modelValue', newVal)
})

const onClose = () => {
  isOpen.value = false
  emit('close')
}

const onHide = () => {
  emit('update:modelValue', false)
}
</script>

<style scoped lang="scss">
.app-dialog {
  min-width: 400px;
  max-width: 600px;

  &__header {
    display: flex;
    align-items: center;
    gap: 12px;
  }

  &__body {
    padding: 24px;
  }

  &__footer {
    display: flex;
    gap: 12px;
    justify-content: flex-end;
  }
}
</style>
