<template>
  <q-layout view="hHh lpR fFf" class="auth-layout">
    <q-page-container class="auth-layout__container">
      <router-view />
    </q-page-container>
  </q-layout>
</template>

<script setup>
// Layout básico para páginas públicas
</script>

<style scoped lang="scss">
.auth-layout {
  &__container {
    min-height: 100vh;
  }
}
</style>
