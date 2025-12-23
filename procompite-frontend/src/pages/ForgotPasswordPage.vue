<template>
  <div class="forgot-password-page">
    <div class="forgot-password-container">
      <q-card class="forgot-password-card">
        <!-- HEADER -->
        <q-card-section class="text-center">
          <img
            src="https://procompite.produce.gob.pe/wp-content/uploads/2025/02/logo_procompie_encabezado2.jpg"
            alt="Logo"
            class="forgot-logo"
          />
          <div class="text-h5 q-mt-md q-mb-md">Recuperar Contraseña</div>
          <div class="text-body1 q-mb-lg">
            Ingresa tu correo electrónico y te enviaremos un enlace para restablecer tu contraseña.
          </div>
        </q-card-section>

        <!-- FORM -->
        <q-card-section>
          <q-form @submit.prevent="onSubmit" class="q-gutter-md">
            <q-input
              v-model="form.email"
              label="Correo electrónico"
              type="email"
              dense
              borderless
              class="underline-input"
              :rules="[
                val => !!val || 'Ingrese un email',
                val => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val) || 'Email inválido'
              ]"
            >
              <template v-slot:prepend>
                <q-icon name="email" />
              </template>
            </q-input>

            <q-btn
              label="Enviar enlace"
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
          <router-link to="/login" class="text-primary text-caption text-decoration-none">
            Volver al inicio de sesión
          </router-link>
        </q-card-section>
      </q-card>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { api } from 'boot/axios'
import { useQuasar } from 'quasar'

const $q = useQuasar()
const form = ref({ email: '' })
const loading = ref(false)

const onSubmit = async () => {
  if (!form.value.email) {
    $q.notify({ type: 'negative', message: 'Debe ingresar un correo electrónico' })
    return
  }
  loading.value = true
  try {
    await api.post('/auth/forgot-password', form.value)
    $q.notify({ type: 'positive', message: 'Se ha enviado un enlace a tu correo electrónico' })
    form.value.email = ''
  } catch (error) {
    $q.notify({
      type: 'negative',
      message: error.response?.data?.message || 'Error al enviar el enlace'
    })
  } finally {
    loading.value = false
  }
}
</script>

<style scoped>
.forgot-password-page {
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
  padding: 20px;
}

.forgot-password-container {
  width: 100%;
  max-width: 400px;
}

.forgot-password-card {
  width: 100%;
  padding: 25px;
  border-radius: 16px;
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.forgot-password-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 12px 28px rgba(0, 0, 0, 0.2);
}

.forgot-logo {
  width: 180px;
  height: auto;
  margin: 0 auto;
}

/* Inputs con línea inferior animada */
.underline-input .q-field__control {
  border-bottom: 2px solid #000;
  border-radius: 0;
  padding: 5px 0;
  transition: border-color 0.3s;
}

.underline-input:focus-within .q-field__control {
  border-bottom: 2px solid #1976d2;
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
  .forgot-password-page {
    padding: 16px;
  }

  .forgot-password-card {
    padding: 20px;
    border-radius: 12px;
  }
}
</style>
