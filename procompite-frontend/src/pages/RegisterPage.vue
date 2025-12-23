<template>
  <div class="register-page">
    <div class="register-container">
      <q-card class="register-card">
        <!-- HEADER -->
        <q-card-section class="text-center q-pa-lg">
          <img
            src="https://procompite.produce.gob.pe/wp-content/uploads/2025/02/logo_procompie_encabezado2.jpg"
            alt="Logo"
            class="register-logo"
          />
          <div class="text-h5 q-mt-md q-mb-md">Crear una cuenta</div>
        </q-card-section>

        <!-- FORM -->
        <q-card-section>
          <q-form @submit.prevent="onSubmit" class="q-gutter-md">
            <div class="row q-col-gutter-md">
              <div class="col-12 col-sm-6">
                <q-input
                  v-model="form.name"
                  label="Nombre completo"
                  dense
                  borderless
                  class="custom-input"
                  required
                />
              </div>
              <div class="col-12 col-sm-6">
                <q-input
                  v-model="form.email"
                  label="Correo electrónico"
                  type="email"
                  dense
                  borderless
                  class="custom-input"
                  required
                />
              </div>
              <div class="col-12 col-sm-6">
                <q-input
                  v-model="form.password"
                  label="Contraseña"
                  type="password"
                  dense
                  borderless
                  class="custom-input"
                  required
                />
              </div>
              <div class="col-12 col-sm-6">
                <q-input
                  v-model="form.password_confirmation"
                  label="Confirmar contraseña"
                  type="password"
                  dense
                  borderless
                  class="custom-input"
                  required
                />
              </div>
            </div>

            <q-btn
              label="Registrarse"
              type="submit"
              color="primary"
              rounded
              unelevated
              :loading="loading"
              class="full-width-btn q-mt-md"
            />
          </q-form>
        </q-card-section>

        <!-- FOOTER -->
        <q-card-section class="text-center q-pt-none">
          <p>
            ¿Ya tienes una cuenta?
            <router-link to="/login" class="text-primary text-decoration-none">
              Inicia Sesión
            </router-link>
          </p>
        </q-card-section>
      </q-card>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { api } from 'boot/axios'
import { useRouter } from 'vue-router'
import { useQuasar } from 'quasar'

const router = useRouter()
const $q = useQuasar()

const form = ref({
  name: '',
  email: '',
  password: '',
  password_confirmation: ''
})

const loading = ref(false)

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
    await api.post('/auth/register', form.value)
    $q.notify({
      type: 'positive',
      message: 'Registro exitoso. Por favor, inicia sesión.'
    })
    router.push('/login')
  } catch (error) {
    $q.notify({
      type: 'negative',
      message: error.response?.data?.message || 'Error en el registro'
    })
  } finally {
    loading.value = false
  }
}
</script>

<style scoped>
.register-page {
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
  padding: 20px;
}

.register-container {
  width: 100%;
  max-width: 600px;
}

.register-card {
  width: 100%;
  padding: 25px;
  border-radius: 16px;
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.register-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 12px 28px rgba(0, 0, 0, 0.2);
}

.register-logo {
  width: 180px;
  height: auto;
  margin: 0 auto;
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

/* Botón full-width con efecto hover */
.full-width-btn {
  width: 100%;
  font-weight: 600;
  font-size: 1rem;
  transition: background 0.3s, box-shadow 0.3s;
}

.full-width-btn:hover {
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
}

/* Enlace footer */
.text-decoration-none:hover {
  text-decoration: underline;
}

/* Responsive para pantallas pequeñas */
@media (max-width: 600px) {
  .register-page {
    padding: 16px;
  }

  .register-card {
    padding: 20px;
    border-radius: 12px;
  }
}
</style>
