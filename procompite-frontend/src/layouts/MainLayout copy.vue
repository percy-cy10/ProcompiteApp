<template>
  <q-layout view="hHh LpR fFf">
    <!-- HEADER -->
    <q-header elevated class="bg-primary text-white">
      <q-toolbar>
        <q-btn flat round dense icon="menu" @click="toggleLeftDrawer" />
        <q-toolbar-title>
          <div class="row items-center">
            <img
              src="https://procompite.produce.gob.pe/wp-content/uploads/2025/02/logo_procompie_encabezado2.jpg"
              alt="Logo ProCompite"
              class="header-logo q-mr-md"
            />
            <span>PROCOMPITE Dashboard</span>
          </div>
        </q-toolbar-title>
        <q-space />

        <!-- Usuario -->
        <div class="text-body2 q-mr-md">
          {{ user?.name || 'Usuario' }}
          <div class="text-caption">{{ user?.role || 'Rol' }}</div>
        </div>

        <!-- Notificaciones -->
        <q-btn flat round dense icon="notifications">
          <q-badge v-if="notifications > 0" color="red" floating>{{ notifications }}</q-badge>
        </q-btn>

        <!-- Perfil -->
        <q-btn flat round dense>
          <q-avatar size="32px">
            <q-icon v-if="!user?.avatar" name="person" />
            <img v-else :src="user.avatar" alt="Avatar">
          </q-avatar>
          <q-menu>
            <q-list style="min-width: 200px">
              <q-item clickable v-close-popup>
                <q-item-section avatar>
                  <q-icon name="person" />
                </q-item-section>
                <q-item-section>
                  <q-item-label>Mi Perfil</q-item-label>
                  <q-item-label caption>{{ user?.email }}</q-item-label>
                </q-item-section>
              </q-item>
              <q-separator />
              <q-item clickable v-close-popup @click="logout">
                <q-item-section avatar>
                  <q-icon name="logout" />
                </q-item-section>
                <q-item-section>Cerrar Sesión</q-item-section>
              </q-item>
            </q-list>
          </q-menu>
        </q-btn>
      </q-toolbar>
    </q-header>

    <!-- DRAWER -->
    <q-drawer v-model="leftDrawerOpen" side="left" bordered :width="280" show-if-above>
      <q-scroll-area class="fit">
        <q-list padding>
          <!-- Dashboard -->
          <q-item clickable :to="{ name: 'dashboard' }" exact active-class="active-menu-item">
            <q-item-section avatar>
              <q-icon name="dashboard" />
            </q-item-section>
            <q-item-section>
              <q-item-label>Dashboard</q-item-label>
            </q-item-section>
          </q-item>

          <q-separator class="q-my-md" />

          <!-- Convocatorias -->
          <q-expansion-item icon="list" label="Convocatorias" default-opened>
            <q-item clickable :to="{ name: 'convocatorias' }" exact>
              <q-item-section avatar>
                <q-icon name="list_alt" />
              </q-item-section>
              <q-item-section>
                <q-item-label>Todas</q-item-label>
              </q-item-section>
            </q-item>
            <q-item v-if="hasPermission('convocatorias.create')" clickable :to="{ name: 'convocatorias.nueva' }">
              <q-item-section avatar>
                <q-icon name="add_circle" />
              </q-item-section>
              <q-item-section>
                <q-item-label>Nueva</q-item-label>
              </q-item-section>
            </q-item>
          </q-expansion-item>

          <!-- AEO -->
          <q-item clickable :to="{ name: 'aeo' }">
            <q-item-section avatar>
              <q-icon name="people" />
            </q-item-section>
            <q-item-section>
              <q-item-label>AEO</q-item-label>
            </q-item-section>
          </q-item>

          <!-- Evaluación -->
          <q-item clickable :to="{ name: 'evaluacion' }">
            <q-item-section avatar>
              <q-icon name="grading" />
            </q-item-section>
            <q-item-section>
              <q-item-label>Evaluación</q-item-label>
            </q-item-section>
          </q-item>

          <q-separator class="q-my-md" />

          <!-- Configuración solo admin -->
          <q-expansion-item v-if="isAdmin" icon="settings" label="Configuración">
            <q-item clickable :to="{ name: 'configuracion.usuarios' }">
              <q-item-section avatar>
                <q-icon name="manage_accounts" />
              </q-item-section>
              <q-item-section>
                <q-item-label>Usuarios</q-item-label>
              </q-item-section>
            </q-item>
            <q-item clickable :to="{ name: 'configuracion.sistema' }">
              <q-item-section avatar>
                <q-icon name="tune" />
              </q-item-section>
              <q-item-section>
                <q-item-label>Sistema</q-item-label>
              </q-item-section>
            </q-item>
          </q-expansion-item>

          <q-separator class="q-my-md" />

          <!-- Ayuda -->
          <q-item clickable>
            <q-item-section avatar>
              <q-icon name="help" />
            </q-item-section>
            <q-item-section>
              <q-item-label>Ayuda</q-item-label>
            </q-item-section>
          </q-item>
        </q-list>
      </q-scroll-area>
    </q-drawer>

    <!-- PÁGINA -->
    <q-page-container>
      <router-view />
    </q-page-container>
  </q-layout>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from 'src/stores/auth.store'
import { useQuasar } from 'quasar'

const router = useRouter()
const authStore = useAuthStore()
const $q = useQuasar()

const leftDrawerOpen = ref(false)
const notifications = ref(0)

const user = computed(() => authStore.user)
const isAdmin = computed(() => authStore.isAdmin)

const hasPermission = (permission) => {
  return authStore.hasPermission(permission)
}

const toggleLeftDrawer = () => {
  leftDrawerOpen.value = !leftDrawerOpen.value
}

const logout = async () => {
  $q.dialog({
    title: 'Cerrar Sesión',
    message: '¿Estás seguro de que deseas cerrar sesión?',
    cancel: true,
    persistent: true
  }).onOk(async () => {
    try {
      // Mostrar loading
      $q.loading.show({
        message: 'Cerrando sesión...'
      })

      // Ejecutar logout
      await authStore.logout()

      // Mostrar notificación
      $q.notify({
        type: 'positive',
        message: 'Sesión cerrada correctamente',
        position: 'top',
        timeout: 2000
      })

      // Redirigir al login
      router.push({ name: 'login' })
    } catch (error) {
      console.error('Error al cerrar sesión:', error)
      $q.notify({
        type: 'negative',
        message: 'Error al cerrar sesión',
        position: 'top'
      })
    } finally {
      $q.loading.hide()
    }
  })
}

// Cargar notificaciones
onMounted(() => {
  // TODO: reemplazar con API real
  notifications.value = 3
})
</script>

<style scoped>
.header-logo {
  height: 32px;
  max-width: 120px;
  object-fit: contain;
}

.active-menu-item {
  background-color: rgba(25, 118, 210, 0.1);
  color: #1976d2;
  border-left: 4px solid #1976d2;
}

.q-drawer {
  background-color: #f8f9fa;
}

.q-item {
  border-radius: 8px;
  margin: 4px 8px;
}

.q-item:hover {
  background-color: rgba(0, 0, 0, 0.05);
}

.q-expansion-item__content .q-item {
  padding-left: 56px;
}
</style>
