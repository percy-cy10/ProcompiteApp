<!-- filepath: c:\laragon\www\procompite-app\procompite-frontend\src\components\layout\AppSidebar.vue -->
<template>
  <q-drawer
    v-model="isOpen"
    side="left"
    elevated
    class="app-sidebar"
  >
    <q-list class="app-sidebar__menu">
      <q-item-label header class="app-sidebar__header">
        Menú Principal
      </q-item-label>

      <q-route-tab
        v-for="item in menuItems"
        :key="item.name"
        :to="item.to"
        :icon="item.icon"
        :label="item.label"
        class="app-sidebar__item"
      />
    </q-list>
  </q-drawer>
</template>

<script setup>
import { computed } from 'vue'
// import { useRouter } from 'vue-router'
import { useAuth } from 'src/composables/useAuth'
import { useUIStore } from 'src/stores'

// const router = useRouter()
const { hasRole } = useAuth()
const uiStore = useUIStore()

const isOpen = computed({
  get: () => uiStore.sidebarOpen,
  set: (value) => uiStore.setSidebarOpen(value)
})

const menuItems = computed(() => {
  const items = [
    {
      name: 'dashboard',
      label: 'Dashboard',
      icon: 'dashboard',
      to: { name: 'dashboard' },
      visible: true
    },
    {
      name: 'convocatorias',
      label: 'Convocatorias',
      icon: 'assignment',
      to: { name: 'convocatorias' },
      visible: hasRole('admin') || hasRole('gerente')
    },
    {
      name: 'aeos',
      label: 'Agencias',
      icon: 'apartment',
      to: { name: 'aeos' },
      visible: hasRole('admin')
    },
    {
      name: 'evaluaciones',
      label: 'Evaluaciones',
      icon: 'assessment',
      to: { name: 'evaluaciones' },
      visible: hasRole('admin') || hasRole('evaluador')
    },
    {
      name: 'configuracion',
      label: 'Configuración',
      icon: 'settings',
      to: { name: 'configuracion' },
      visible: hasRole('admin')
    }
  ]

  return items.filter(item => item.visible)
})
</script>

<style scoped lang="scss">
.app-sidebar {
  &__menu {
    padding: 16px 0;
  }

  &__header {
    padding: 16px;
    font-weight: 600;
  }

  &__item {
    margin: 8px 16px;
    border-radius: 8px;
  }
}
</style>
