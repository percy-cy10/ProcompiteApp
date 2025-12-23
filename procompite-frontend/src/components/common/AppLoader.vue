<!-- filepath: c:\laragon\www\procompite-app\procompite-frontend\src\components\common\AppLoader.vue -->
<template>
  <div class="app-loader" :class="{ 'app-loader--fullscreen': fullscreen }">
    <div class="app-loader__content">
      <q-spinner
        :color="color"
        :size="size"
      />
      <p v-if="message" class="app-loader__message">{{ message }}</p>
    </div>
  </div>
</template>

<script setup>
defineProps({
  message: {
    type: String,
    default: null
  },
  color: {
    type: String,
    default: 'primary'
  },
  size: {
    type: String,
    default: '50px'
  },
  fullscreen: {
    type: Boolean,
    default: false
  }
})
</script>

<style scoped lang="scss">
.app-loader {
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 40px;

  &--fullscreen {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: rgba(255, 255, 255, 0.8);
    z-index: 9999;
  }

  &__content {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 16px;
  }

  &__message {
    margin: 0;
    font-size: 14px;
    color: #666;
  }
}
</style>
