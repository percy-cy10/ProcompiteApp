<!-- filepath: c:\laragon\www\procompite-app\procompite-frontend\src\components\layout\AuthLayout.vue -->
<template>
  <q-layout view="hHh lpR fFf" class="auth-layout">
    <q-page-container class="auth-layout__container">
      <div class="auth-layout__background">
        <div class="auth-layout__shape auth-layout__shape--1"></div>
        <div class="auth-layout__shape auth-layout__shape--2"></div>
        <div class="auth-layout__shape auth-layout__shape--3"></div>
      </div>

      <div class="auth-layout__content">
        <router-view />
      </div>
    </q-page-container>
  </q-layout>
</template>

<script setup>
</script>

<style scoped lang="scss">
.auth-layout {
  &__container {
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 100vh;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  }

  &__background {
    position: absolute;
    width: 100%;
    height: 100%;
    overflow: hidden;
  }

  &__shape {
    position: absolute;
    border-radius: 50%;
    opacity: 0.1;

    &--1 {
      width: 300px;
      height: 300px;
      background-color: #fff;
      top: -50px;
      left: -50px;
    }

    &--2 {
      width: 200px;
      height: 200px;
      background-color: #fff;
      bottom: -30px;
      right: -30px;
    }

    &--3 {
      width: 150px;
      height: 150px;
      background-color: #fff;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
    }
  }

  &__content {
    position: relative;
    z-index: 10;
    width: 100%;
    max-width: 500px;
    padding: 40px 20px;
  }
}
</style>
