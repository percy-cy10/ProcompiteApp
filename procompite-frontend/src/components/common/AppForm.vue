<!-- filepath: c:\laragon\www\procompite-app\procompite-frontend\src\components\common\AppForm.vue -->
<template>
  <form class="app-form" @submit.prevent="onSubmit">
    <div class="app-form__body">
      <slot />
    </div>

    <div class="app-form__actions">
      <q-btn
        v-if="showCancel"
        outline
        color="grey-7"
        label="Cancelar"
        @click="onCancel"
      />
      <q-btn
        type="submit"
        :color="submitColor"
        :label="submitLabel"
        :loading="loading"
        :disable="disabled"
      />
    </div>
  </form>
</template>

<script setup>
defineProps({
  submitLabel: {
    type: String,
    default: 'Guardar'
  },
  submitColor: {
    type: String,
    default: 'primary'
  },
  showCancel: {
    type: Boolean,
    default: true
  },
  loading: {
    type: Boolean,
    default: false
  },
  disabled: {
    type: Boolean,
    default: false
  }
})

const emit = defineEmits(['submit', 'cancel'])

const onSubmit = () => {
  emit('submit')
}

const onCancel = () => {
  emit('cancel')
}
</script>

<style scoped lang="scss">
.app-form {
  display: flex;
  flex-direction: column;
  gap: 24px;

  &__body {
    display: grid;
    gap: 16px;
  }

  &__actions {
    display: flex;
    gap: 12px;
    justify-content: flex-end;
    padding-top: 16px;
    border-top: 1px solid #e0e0e0;
  }
}
</style>
