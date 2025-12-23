<template>
  <div class="reset-password-page row justify-center items-center">
    <q-card class="reset-password-card col-12 col-sm-6 col-md-4">
      <q-card-section>
        <div class="text-h5 text-center q-mb-md">Restablecer Contraseña</div>
        <q-form @submit="onSubmit" class="q-gutter-md">
          <q-input
            v-model="form.email"
            label="Correo electrónico"
            type="email"
            required
            :readonly="!!$route.params.token"
          />
          <q-input
            v-model="form.password"
            label="Nueva contraseña"
            type="password"
            required
          />
          <q-input
            v-model="form.password_confirmation"
            label="Confirmar nueva contraseña"
            type="password"
            required
          />
          <div class="text-center">
            <q-btn
              label="Restablecer contraseña"
              type="submit"
              color="primary"
              :loading="loading"
            />
          </div>
        </q-form>
      </q-card-section>
    </q-card>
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
  background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
}
.reset-password-card {
  padding: 20px;
}
</style>
