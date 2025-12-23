<template>
  <router-view />
</template>

<script setup>
import { onMounted } from 'vue'
import { useAuthStore } from 'src/stores'

console.log('App.vue cargando...')

const authStore = useAuthStore()

console.log('AuthStore cargado:', authStore)
console.log('isAuthenticated:', authStore.isAuthenticated)

onMounted(async () => {
  console.log('App.vue montado')
  if (authStore.isAuthenticated) {
    console.log('Usuario autenticado, inicializando...')
    try {
      await authStore.initializeAuth()
      console.log('Auth inicializado exitosamente')
    } catch (error) {
      console.error('Error inicializando auth:', error)
      authStore.logout()
    }
  } else {
    console.log('Usuario no autenticado')
  }
})
</script>
