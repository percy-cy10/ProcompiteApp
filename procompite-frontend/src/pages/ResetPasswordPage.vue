<template>
  <div class="reset-password-page">
    <div class="container">
      <q-card class="reset-password-card">
        <q-card-section>
          <div class="text-h5 text-center q-mb-md">Restablecer Contraseña</div>
          <q-form @submit="onSubmit" class="q-gutter-md">
            <q-input
              v-model="form.email"
              label="Correo electrónico"
              type="email"
              required
              :readonly="!!$route.params.token"
              dense
              borderless
              class="custom-input"
            />
            <q-input
              v-model="form.password"
              label="Nueva contraseña"
              type="password"
              required
              dense
              borderless
              class="custom-input"
            />
            <q-input
              v-model="form.password_confirmation"
              label="Confirmar nueva contraseña"
              type="password"
              required
              dense
              borderless
              class="custom-input"
            />
            <div class="text-center">
              <q-btn
                label="Restablecer contraseña"
                type="submit"
                color="primary"
                :loading="loading"
                rounded
                unelevated
              />
            </div>
          </q-form>
        </q-card-section>
      </q-card>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { api } from 'boot/axios'
import { useRoute, useRouter } from 'vue-router'
import { useQuasar } from 'quasar'

const $q = useQuasar()
const route = useRoute()
const router = useRouter()

const form = ref({
  token: '',
  email: '',
  password: '',
  password_confirmation: ''
})

const loading = ref(false)

onMounted(() => {
  form.value.token = route.params.token
})

const onSubmit = async () => {
  if (form.value.password !== form.value.password_confirmation) {
    $q.notify({
      type: 'negative',
      message: 'Las contraseñas no coinciden'
    })
    return
  }

  loading.value = true
  try {
    await api.post('/auth/reset-password', form.value)
    $q.notify({
      type: 'positive',
      message: 'Contraseña restablecida con éxito'
    })
    router.push('/login')
  } catch (error) {
    $q.notify({
      type: 'negative',
      message: error.response?.data?.message || 'Error al restablecer la contraseña'
    })
  } finally {
    loading.value = false
  }
}
</script>

<style scoped>
.reset-password-page {
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
}

.container {
  width: 100%;
  max-width: 400px;
  padding: 0 16px;
}

.reset-password-card {
  width: 100%;
  padding: 24px;
  border-radius: 12px;
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.reset-password-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 12px 28px rgba(0, 0, 0, 0.2);
}

/* Estilos para inputs con borde inferior */
.custom-input :deep(.q-field__control) {
  border-bottom: 2px solid #e0e0e0 !important;
  border-radius: 0;
  padding: 5px 0;
  transition: border-color 0.3s ease;
}

.custom-input :deep(.q-field__control:hover) {
  border-bottom: 2px solid #1976d2 !important;
}

.custom-input :deep(.q-field--focused .q-field__control) {
  border-bottom: 2px solid #1976d2 !important;
}

.custom-input :deep(.q-field__native) {
  padding: 0 !important;
}

/* Para pantallas muy pequeñas */
@media (max-width: 600px) {
  .reset-password-card {
    padding: 16px;
    border-radius: 8px;
  }

  .container {
    padding: 0 12px;
  }
}
</style>
