<!-- filepath: c:\laragon\www\procompite-app\procompite-frontend\src\components\layout\AppHeader.vue -->
<template>
  <q-header elevated class="app-header">
    <q-toolbar class="app-header__toolbar">
      <q-btn
        flat
        dense
        round
        icon="menu"
        @click="toggleSidebar"
      />

      <q-toolbar-title class="app-header__title">
        <span>ProCompite</span>
      </q-toolbar-title>

      <div class="app-header__actions">
        <q-btn
          flat
          round
          dense
          icon="dark_mode"
          @click="toggleDarkMode"
        />

        <q-btn
          flat
          round
          dense
          icon="notifications"
        >
          <q-badge v-if="notificationCount > 0" floating color="red">
            {{ notificationCount }}
          </q-badge>
          <q-menu anchor="bottom right" self="top right">
            <q-list class="app-header__notifications">
              <q-item v-for="notification in notifications" :key="notification.id">
                <q-item-section>
                  <q-item-label>{{ notification.message }}</q-item-label>
                </q-item-section>
              </q-item>
            </q-list>
          </q-menu>
        </q-btn>

        <q-btn
          flat
          round
          dense
          icon="account_circle"
        >
          <q-menu anchor="bottom right" self="top right">
            <q-list style="min-width: 200px">
              <q-item clickable @click="goToProfile">
                <q-item-section>Perfil</q-item-section>
              </q-item>
              <q-item clickable @click="goToSettings">
                <q-item-section>Configuración</q-item-section>
              </q-item>
              <q-separator />
              <q-item clickable @click="onLogout">
                <q-item-section>Cerrar sesión</q-item-section>
              </q-item>
            </q-list>
          </q-menu>
        </q-btn>
      </div>
    </q-toolbar>
  </q-header>
</template>

<script setup>
import { computed } from 'vue'
import { useRouter } from 'vue-router'
import { useAuth } from 'src/composables/useAuth'
import { useUIStore } from 'src/stores'

const router = useRouter()
const { logout } = useAuth()
const uiStore = useUIStore()

const notificationCount = computed(() => uiStore.notificationCount)
const notifications = computed(() => uiStore.notifications)

const toggleSidebar = () => {
  uiStore.toggleSidebar()
}

const toggleDarkMode = () => {
  uiStore.toggleDarkMode()
}

const goToProfile = () => {
  router.push({ name: 'profile' })
}

const goToSettings = () => {
  router.push({ name: 'configuracion' })
}

const onLogout = async () => {
  await logout()
}
</script>

<style scoped lang="scss">
.app-header {
  background-color: #fff;
  border-bottom: 1px solid #e0e0e0;

  &__toolbar {
    padding: 0 20px;
  }

  &__title {
    font-weight: 600;
    font-size: 18px;
  }

  &__actions {
    display: flex;
    gap: 8px;
  }

  &__notifications {
    max-width: 400px;
    max-height: 400px;
  }
}
</style>
