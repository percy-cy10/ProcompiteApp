<template>
  <q-layout view="hHh LpR fFf">
    <q-page-container>
      <div class="auth-layout bg-grey-2">
        <div class="row justify-center items-center full-height full-width">
          <div class="col-12 col-sm-8 col-md-6 col-lg-4">
            <q-card class="auth-card q-pa-md" flat bordered>
              <router-view />
            </q-card>
          </div>
        </div>
      </div>
    </q-page-container>
  </q-layout>
</template>

<script setup>
// No se necesita lógica adicional para AuthLayout
</script>

<style scoped>
.auth-layout {
  min-height: 100vh;
}

.auth-card {
  border-radius: 12px;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
}

@media (max-width: 600px) {
  .auth-card {
    box-shadow: none;
    border: none;
  }
}
</style>
