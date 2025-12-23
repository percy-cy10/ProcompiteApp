<template>
  <div class="profile-page">
    <div class="text-h4 q-mb-md">Mi Perfil</div>

    <div class="row q-col-gutter-lg">
      <!-- Información del usuario -->
      <div class="col-12 col-md-4">
        <q-card>
          <q-card-section>
            <div class="text-center q-mb-md">
              <q-avatar size="100px" color="primary" text-color="white">
                {{ userInitials }}
              </q-avatar>
              <div class="text-h6 q-mt-sm">{{ user.name }}</div>
              <div class="text-caption">{{ user.email }}</div>
              <q-chip :label="user.role.display_name" color="primary" text-color="white" />
            </div>
            <q-list separator>
              <q-item>
                <q-item-section avatar>
                  <q-icon name="person" />
                </q-item-section>
                <q-item-section>
                  <q-item-label>Nombre</q-item-label>
                  <q-item-label caption>{{ user.name }}</q-item-label>
                </q-item-section>
              </q-item>
              <q-item>
                <q-item-section avatar>
                  <q-icon name="email" />
                </q-item-section>
                <q-item-section>
                  <q-item-label>Correo electrónico</q-item-label>
                  <q-item-label caption>{{ user.email }}</q-item-label>
                </q-item-section>
              </q-item>
              <q-item>
                <q-item-section avatar>
                  <q-icon name="badge" />
                </q-item-section>
                <q-item-section>
                  <q-item-label>Rol</q-item-label>
                  <q-item-label caption>{{ user.role.display_name }}</q-item-label>
                </q-item-section>
              </q-item>
            </q-list>
          </q-card-section>
        </q-card>
      </div>

      <!-- Editar perfil -->
      <div class="col-12 col-md-8">
        <q-card>
          <q-card-section>
            <div class="text-h6">Editar Perfil</div>
            <q-form @submit="onSubmit" class="q-gutter-md q-mt-md">
              <q-input
                v-model="form.name"
                label="Nombre completo"
                required
              />
              <q-input
                v-model="form.email"
                label="Correo electrónico"
                type="email"
                required
              />
              <q-input
                v-model="form.current_password"
                label="Contraseña actual (para confirmar cambios)"
                type="password"
              />
              <q-input
                v-model="form.new_password"
                label="Nueva contraseña (dejar en blanco para no cambiar)"
                type="password"
              />
              <q-input
                v-model="form.new_password_confirmation"
                label="Confirmar nueva contraseña"
                type="password"
              />
              <div class="text-right">
                <q-btn
                  label="Guardar cambios"
                  type="submit"
                  color="primary"
                  :loading="loading"
                />
              </div>
            </q-form>
          </q-card-section>
        </q-card>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useAuthStore } from 'src/stores/auth.store'
import { useQuasar } from 'quasar'

const authStore = useAuthStore()
const $q = useQuasar()

const user = computed(() => authStore.user)

const userInitials = computed(() => {
  if (!user.value?.name) return ''
  return user.value.name
    .split(' ')
    .map(n => n[0])
    .join('')
    .toUpperCase()
    .substring(0, 2)
})

const form = ref({
  name: '',
  email: '',
  current_password: '',
  new_password: '',
  new_password_confirmation: ''
})

const loading = ref(false)

onMounted(() => {
  if (user.value) {
    form.value.name = user.value.name
    form.value.email = user.value.email
  }
})

const onSubmit = async () => {
  if (form.value.new_password && form.value.new_password !== form.value.new_password_confirmation) {
    $q.notify({
      type: 'negative',
      message: 'Las contraseñas no coinciden'
    })
    return
  }

  loading.value = true
  try {
    // Llamada a la API para actualizar el perfil
    // await api.put('/auth/profile', form.value)
    $q.notify({
      type: 'positive',
      message: 'Perfil actualizado con éxito'
    })
    // Actualizar el store si es necesario
  } catch (error) {
    $q.notify({
      type: 'negative',
      message: error.response?.data?.message || 'Error al actualizar el perfil'
    })
  } finally {
    loading.value = false
  }
}
</script>

<style scoped>
.profile-page {
  padding: 20px;
}
</style>
