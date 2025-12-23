<!-- filepath: c:\laragon\www\procompite-app\procompite-frontend\src\components\common\AppCard.vue -->
<template>
  <q-card
    :class="[
      'app-card',
      {
        'app-card--elevated': elevated,
        'app-card--outlined': outlined,
        'app-card--flat': flat
      }
    ]"
  >
    <q-card-section v-if="title || $slots.header" class="app-card__header">
      <slot name="header">
        <div class="text-h6">{{ title }}</div>
        <div v-if="subtitle" class="text-subtitle2 text-grey-7">{{ subtitle }}</div>
      </slot>
    </q-card-section>

    <q-separator v-if="title || $slots.header" />

    <q-card-section class="app-card__body">
      <slot />
    </q-card-section>

    <q-separator v-if="$slots.footer" />

    <q-card-section v-if="$slots.footer" class="app-card__footer">
      <slot name="footer" />
    </q-card-section>
  </q-card>
</template>

<script setup>
defineProps({
  title: {
    type: String,
    default: null
  },
  subtitle: {
    type: String,
    default: null
  },
  elevated: {
    type: Boolean,
    default: false
  },
  outlined: {
    type: Boolean,
    default: true
  },
  flat: {
    type: Boolean,
    default: false
  }
})
</script>

<style scoped lang="scss">
.app-card {
  border-radius: 8px;
  transition: all 0.3s ease;

  &:hover {
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
  }

  &--elevated {
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
  }

  &--outlined {
    border: 1px solid #e0e0e0;
  }

  &--flat {
    background-color: transparent;
    box-shadow: none;
  }

  &__header {
    padding: 20px;
  }

  &__body {
    padding: 20px;
  }

  &__footer {
    padding: 16px 20px;
    background-color: #fafafa;
    display: flex;
    gap: 12px;
    justify-content: flex-end;
  }
}
</style>
