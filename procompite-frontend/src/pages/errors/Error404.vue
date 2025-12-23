<!-- eslint-disable vue/multi-word-component-names -->
<template>
  <div class="error404-page">
    <div class="error404-page__content">
      <q-icon name="error_outline" size="120px" color="negative" />
      <h1 class="text-h2 q-mt-lg">404</h1>
      <p class="text-h5 text-grey-7">Página no encontrada</p>
      <p class="text-subtitle1 q-mt-md text-grey-6">
        La página que buscas no existe o ha sido movida.
      </p>

      <div class="error404-page__actions q-mt-lg">
        <q-btn
          color="primary"
          label="Volver al inicio"
          @click="goHome"
        />
        <q-btn
          flat
          color="primary"
          label="Volver atrás"
          @click="goBack"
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

const goBack = () => {
  router.go(-1)
}
</script>

<style scoped lang="scss">
.error404-page {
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

