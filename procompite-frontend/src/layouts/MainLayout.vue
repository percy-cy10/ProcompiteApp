<template>
  <q-layout view="hHh LpR fFf" class="dashboard-layout">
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
        </div>

        <!-- Notificaciones -->
        <q-btn flat round dense icon="notifications" @click="showNotifications">
          <q-badge v-if="notifications > 0" color="red" floating>{{ notifications }}</q-badge>
        </q-btn>

        <!-- Perfil -->
        <q-btn flat round dense>
          <q-avatar size="32px">
            <q-icon v-if="!user?.avatar" name="person" />
            <img v-else :src="user.avatar" alt="Avatar" />
          </q-avatar>
          <q-menu>
            <q-list style="min-width: 200px">
              <q-item clickable v-close-popup @click="goToProfile">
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
    <q-drawer
      v-model="leftDrawerOpen"
      side="left"
      bordered
      :width="280"
      show-if-above
      :breakpoint="768"
    >
      <q-scroll-area class="fit drawer-scroll-area">
        <div class="q-pa-sm">
          <!-- Información del usuario -->
          <div class="user-info q-pa-md text-center">
            <q-avatar size="60px" class="q-mb-sm">
              <q-icon v-if="!user?.avatar" name="person" size="40px" />
              <img v-else :src="user.avatar" alt="Avatar" />
            </q-avatar>
            <div class="text-h6">{{ user?.name || 'Usuario' }}</div>
            <div class="text-caption text-grey-7">{{ user?.role || 'Administrador' }}</div>
          </div>

          <q-separator class="q-my-sm" />

          <!-- Menú principal -->
          <q-list padding>
            <!-- Dashboard -->
            <q-item
              clickable
              :to="{ name: 'dashboard' }"
              exact
              active-class="active-menu-item"
              class="q-mb-xs"
            >
              <q-item-section avatar><q-icon name="dashboard" /></q-item-section>
              <q-item-section><q-item-label>Dashboard</q-item-label></q-item-section>
            </q-item>

            <q-separator class="q-my-md" />



            <!-- Comunicados -->
            <q-expansion-item
              icon="announcement"
              label="Comunicados"
              class="menu-expansion"
            >
              <q-list class="q-pl-md">
                <q-item
                  clickable
                  :to="{ name: 'comunicados.index' }"
                  active-class="active-submenu-item"
                  dense
                >
                  <q-item-section avatar><q-icon name="list_alt" size="xs" /></q-item-section>
                  <q-item-section><q-item-label>Todos los Comunicados</q-item-label></q-item-section>
                </q-item>
                <q-item
                  clickable
                  :to="{ name: 'comunicados.create' }"
                  active-class="active-submenu-item"
                  dense
                >
                  <q-item-section avatar><q-icon name="add_circle" size="xs" /></q-item-section>
                  <q-item-section><q-item-label>Nuevo Comunicado</q-item-label></q-item-section>
                </q-item>
                <!-- <q-item
                  clickable
                  :to="{ name: 'comunicados.importantes' }"
                  active-class="active-submenu-item"
                  dense
                >
                  <q-item-section avatar><q-icon name="priority_high" size="xs" /></q-item-section>
                  <q-item-section><q-item-label>Comunicados Importantes</q-item-label></q-item-section>
                </q-item> -->
              </q-list>
            </q-expansion-item>

            <!-- Resultados -->
            <q-expansion-item
              icon="bar_chart"
              label="Resultados"
              class="menu-expansion"
            >
              <q-list class="q-pl-md">
                <q-item
                  clickable
                  :to="{ name: 'resultados.index' }"
                  active-class="active-submenu-item"
                  dense
                >
                  <q-item-section avatar><q-icon name="list_alt" size="xs" /></q-item-section>
                  <q-item-section><q-item-label>Todos los Resultados</q-item-label></q-item-section>
                </q-item>
                <!-- <q-item
                  clickable
                  :to="{ name: 'resultados.create' }"
                  active-class="active-submenu-item"
                  dense
                >
                  <q-item-section avatar><q-icon name="add_circle" size="xs" /></q-item-section>
                  <q-item-section><q-item-label>Publicar Resultado</q-item-label></q-item-section>
                </q-item>
                <q-item
                  clickable
                  :to="{ name: 'resultados.pendientes' }"
                  active-class="active-submenu-item"
                  dense
                >
                  <q-item-section avatar><q-icon name="pending" size="xs" /></q-item-section>
                  <q-item-section><q-item-label>Resultados Pendientes</q-item-label></q-item-section>
                </q-item> -->
              </q-list>
            </q-expansion-item>

            <!-- AEO -->
            <q-item
              clickable
              :to="{ name: 'aeo.index' }"
              active-class="active-menu-item"
              class="q-mb-xs"
            >
              <q-item-section avatar><q-icon name="groups" /></q-item-section>
              <q-item-section><q-item-label>Gestión de AEO</q-item-label></q-item-section>
            </q-item>

            <!-- Evaluación -->
            <q-item
              clickable
              :to="{ name: 'evaluaciones.index' }"
              active-class="active-menu-item"
              class="q-mb-xs"
            >
              <q-item-section avatar><q-icon name="grading" /></q-item-section>
              <q-item-section><q-item-label>Evaluación de Proyectos</q-item-label></q-item-section>
            </q-item>


            <!-- Convocatorias -->
            <q-expansion-item
              icon="description"
              label="Convocatorias"
              default-opened
              class="menu-expansion"
            >
              <q-list class="q-pl-md">
                <q-item
                  clickable
                  :to="{ name: 'convocatorias.index' }"
                  active-class="active-submenu-item"
                  dense
                >
                  <q-item-section avatar><q-icon name="list_alt" size="xs" /></q-item-section>
                  <q-item-section><q-item-label>Todas las Convocatorias</q-item-label></q-item-section>
                </q-item>
                <!-- <q-item
                  clickable
                  :to="{ name: 'convocatorias.create' }"
                  active-class="active-submenu-item"
                  dense
                >
                  <q-item-section avatar><q-icon name="add_circle" size="xs" /></q-item-section>
                  <q-item-section><q-item-label>Nueva Convocatoria</q-item-label></q-item-section>
                </q-item>
                <q-item
                  clickable
                  :to="{ name: 'convocatorias.activas' }"
                  active-class="active-submenu-item"
                  dense
                >
                  <q-item-section avatar><q-icon name="play_circle" size="xs" /></q-item-section>
                  <q-item-section><q-item-label>Convocatorias Activas</q-item-label></q-item-section>
                </q-item>
                <q-item
                  clickable
                  :to="{ name: 'convocatorias.finalizadas' }"
                  active-class="active-submenu-item"
                  dense
                >
                  <q-item-section avatar><q-icon name="check_circle" size="xs" /></q-item-section>
                  <q-item-section><q-item-label>Convocatorias Finalizadas</q-item-label></q-item-section>
                </q-item> -->
              </q-list>
            </q-expansion-item>

            <q-separator class="q-my-md" />

            <!-- Configuración -->
            <q-expansion-item
              icon="settings"
              label="Configuración"
              class="menu-expansion"
            >
              <q-list class="q-pl-md">
                <q-item
                  clickable
                  :to="{ name: 'configuracion.usuarios' }"
                  active-class="active-submenu-item"
                  dense
                >
                  <q-item-section avatar><q-icon name="manage_accounts" size="xs" /></q-item-section>
                  <q-item-section><q-item-label>Gestión de Usuarios</q-item-label></q-item-section>
                </q-item>
                <q-item
                  clickable
                  :to="{ name: 'configuracion.roles' }"
                  active-class="active-submenu-item"
                  dense
                >
                  <q-item-section avatar><q-icon name="admin_panel_settings" size="xs" /></q-item-section>
                  <q-item-section><q-item-label>Roles y Permisos</q-item-label></q-item-section>
                </q-item>
                <q-item
                  clickable
                  :to="{ name: 'configuracion.sistema' }"
                  active-class="active-submenu-item"
                  dense
                >
                  <q-item-section avatar><q-icon name="tune" size="xs" /></q-item-section>
                  <q-item-section><q-item-label>Configuración del Sistema</q-item-label></q-item-section>
                </q-item>
                <q-item
                  clickable
                  :to="{ name: 'reportes.index' }"
                  active-class="active-submenu-item"
                  dense
                >
                  <q-item-section avatar><q-icon name="summarize" size="xs" /></q-item-section>
                  <q-item-section><q-item-label>Reportes y Estadísticas</q-item-label></q-item-section>
                </q-item>
              </q-list>
            </q-expansion-item>

            <q-separator class="q-my-md" />

            <!-- Ayuda -->
            <q-item
              clickable
              :to="{ name: 'ayuda.index' }"
              class="q-mb-xs"
            >
              <q-item-section avatar><q-icon name="help" /></q-item-section>
              <q-item-section><q-item-label>Centro de Ayuda</q-item-label></q-item-section>
            </q-item>

            <!-- Documentación -->
            <q-item
              clickable
              :to="{ name: 'documentacion.index' }"
              class="q-mb-xs"
            >
              <q-item-section avatar><q-icon name="menu_book" /></q-item-section>
              <q-item-section><q-item-label>Documentación</q-item-label></q-item-section>
            </q-item>
          </q-list>
        </div>
      </q-scroll-area>

      <!-- Versión del sistema -->
      <div class="version-info q-pa-sm text-center text-grey-7">
        <div class="text-caption">Sistema PROCOMPITE</div>
        <div class="text-caption">Versión 2.0.1</div>
      </div>
    </q-drawer>

    <!-- PÁGINA PRINCIPAL -->
    <q-page-container>
      <q-page class="q-pa-md">
        <router-view />
      </q-page>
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

const leftDrawerOpen = ref(true)
const notifications = ref(5)

const user = computed(() => ({
  name: 'Admin PROCOMPITE',
  email: 'admin@procompite.gob.pe',
  role: 'Administrador',
  avatar: null
}))

const toggleLeftDrawer = () => (leftDrawerOpen.value = !leftDrawerOpen.value)

const showNotifications = () => {
  $q.notify({
    message: 'Tienes 5 notificaciones pendientes',
    color: 'info',
    position: 'top',
    timeout: 2000
  })
}

const goToProfile = () => {
  router.push({ name: 'perfil' })
}

const logout = async () => {
  $q.dialog({
    title: 'Cerrar Sesión',
    message: '¿Estás seguro de que deseas cerrar sesión?',
    cancel: true,
    persistent: true
  }).onOk(async () => {
    try {
      $q.loading.show({ message: 'Cerrando sesión...' })
      await authStore.logout()
      $q.notify({ type: 'positive', message: 'Sesión cerrada correctamente', position: 'top', timeout: 2000 })
      router.push({ name: 'home' })
    } catch (error) {
      console.error('Error al cerrar sesión:', error)
      $q.notify({ type: 'negative', message: 'Error al cerrar sesión', position: 'top' })
    } finally {
      $q.loading.hide()
    }
  })
}

onMounted(() => {
  // Cargar notificaciones iniciales
  notifications.value = 5
})
</script>

<style scoped>
.dashboard-layout {
  min-height: 100vh;
  background-color: #f5f5f5;
}

.header-logo {
  height: 32px;
  max-width: 120px;
  object-fit: contain;
}

/* Estilos para el drawer */
.drawer-scroll-area {
  height: calc(100% - 60px);
}

.user-info {
  background: linear-gradient(135deg, #1976d2 0%, #0d47a1 100%);
  color: white;
  border-radius: 8px;
  margin: 8px;
}

/* Estilos para menú activo */
.active-menu-item {
  background-color: rgba(25, 118, 210, 0.1) !important;
  color: #1976d2 !important;
  border-left: 4px solid #1976d2;
  font-weight: 600;
}

.active-submenu-item {
  background-color: rgba(25, 118, 210, 0.05) !important;
  color: #1976d2 !important;
}

/* Estilos para expansión del menú */
.menu-expansion :deep(.q-expansion-item__container) {
  border-radius: 8px;
  margin: 4px 0;
}

.menu-expansion :deep(.q-expansion-item__content) {
  background-color: rgba(0, 0, 0, 0.02);
  border-radius: 0 0 8px 8px;
}

.menu-expansion :deep(.q-item) {
  min-height: 36px;
  padding: 8px 16px;
}

.menu-expansion :deep(.q-item__section--avatar) {
  min-width: 32px;
}

/* Estilos para items del menú */
.q-item {
  border-radius: 8px;
  margin: 2px 8px;
  transition: all 0.3s ease;
}

.q-item:hover {
  background-color: rgba(0, 0, 0, 0.05);
}

/* Versión del sistema */
.version-info {
  background-color: rgba(0, 0, 0, 0.03);
  border-top: 1px solid rgba(0, 0, 0, 0.1);
}

/* Responsive */
@media (max-width: 768px) {
  .header-logo {
    max-width: 90px;
  }

  .q-toolbar-title span {
    font-size: 1rem;
  }

  .user-info {
    padding: 12px;
  }

  .user-info .text-h6 {
    font-size: 1rem;
  }
}
</style>
