<!-- eslint-disable vue/multi-word-component-names -->
<!-- filepath: c:\laragon\www\procompite-app\procompite-frontend\src\pages\errors\Error500.vue -->
<template>
  <div class="error500-page">
    <div class="error500-page__content">
      <q-icon name="warning" size="120px" color="warning" />
      <h1 class="text-h2 q-mt-lg">500</h1>
      <p class="text-h5 text-grey-7">Error del servidor</p>
      <p class="text-subtitle1 q-mt-md text-grey-6">
        Algo salió mal. Intenta de nuevo más tarde.
      </p>

      <div class="error500-page__actions q-mt-lg">
        <q-btn
          color="primary"
          label="Volver al inicio"
          @click="goHome"
        />
        <q-btn
          flat
          color="primary"
          label="Contactar soporte"
          @click="contactSupport"
        />
      </div>
    </div>
  </div>
</template>

<script setup>
import { useRouter } from 'vue-router'

const router = useRouter()

const goHome = () => {
  router.push({ name: 'dashboard' })
}

const contactSupport = () => {
  window.location.href = 'mailto:support@procompite.com'
}
</script>

<style scoped lang="scss">
.error500-page {
  display: flex;
  align-items: center;
  justify-content: center;
  min-height: calc(100vh - 140px);

  &__content {
    text-align: center;
    padding: 40px 20px;
  }

  &__actions {
    display: flex;
    gap: 12px;
    justify-content: center;
  }
}
</style>

