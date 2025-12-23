<template>
  <div class="login-page">
    <div class="login-container">
      <!-- FORM CARD -->
      <div class="card-form">
        <div class="text-center logo-container">
          <img
            src="https://procompite.produce.gob.pe/wp-content/uploads/2025/02/logo_procompie_encabezado2.jpg"
            alt="Logo"
            class="login-logo"
          />
        </div>

        <q-form @submit.prevent="handleSubmit" class="form-fields">
          <!-- EMAIL -->
          <q-input
            v-model="email"
            label="Correo electrónico"
            type="email"
            dense
            borderless
            :rules="[
              val => !!val || 'Ingrese un email',
              val => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val) || 'Email inválido'
            ]"
            class="custom-input"
          >
            <template v-slot:prepend>
              <q-icon name="email" />
            </template>
          </q-input>

          <!-- PASSWORD -->
          <q-input
            v-model="password"
            label="Contraseña"
            :type="showPassword ? 'text' : 'password'"
            dense
            borderless
            :rules="[
              val => !!val || 'Ingrese su contraseña',
              val => val.length >= 6 || 'Mínimo 6 caracteres'
            ]"
            class="custom-input"
          >
            <template v-slot:prepend>
              <q-icon name="lock" />
            </template>
            <template v-slot:append>
              <q-icon
                :name="showPassword ? 'visibility_off' : 'visibility'"
                class="cursor-pointer"
                @click="showPassword = !showPassword"
              />
            </template>
          </q-input>

          <!-- ERROR -->
          <div v-if="generalError" class="text-negative text-center text-body2">
            {{ generalError }}
          </div>

          <!-- BOTÓN INGRESAR -->
          <q-btn
            label="Ingresar"
            type="submit"
            color="primary"
            class="login-btn"
            :loading="loading"
            rounded
            unelevated
            no-caps
          />

          <!-- ENLACES -->
          <div class="links text-center">
            <router-link to="/forgot-password" class="text-primary text-caption text-decoration-none">
              ¿Olvidaste tu contraseña?
            </router-link>
            <br />
            <router-link to="/register" class="text-primary text-caption text-decoration-none">
              ¿No tienes cuenta? Regístrate
            </router-link>
          </div>
        </q-form>
      </div>

      <!-- FOOTER -->
      <div class="footer text-grey-6 text-caption text-center">
        © {{ new Date().getFullYear() }} PROCOMPITE • Gobierno Regional de Puno
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useQuasar } from 'quasar'
import { useAuthStore } from 'src/stores/auth.store'

const $q = useQuasar()
const router = useRouter()
const authStore = useAuthStore()

const email = ref('')
const password = ref('')
const showPassword = ref(false)
const loading = ref(false)
const generalError = ref('')

const handleSubmit = async () => {
  generalError.value = ''

  if (!email.value || !password.value) {
    generalError.value = 'Debe completar todos los campos'
    return
  }

  loading.value = true
  try {
    await authStore.login({ email: email.value, password: password.value })

    $q.notify({ type: 'positive', message: '¡Bienvenido!', position: 'top', timeout: 2000 })

    router.push({ name: 'dashboard' })
  } catch  {
    generalError.value =  'Usuario o contraseña incorrectos'
    $q.notify({ type: 'negative', message: generalError.value, position: 'top', timeout: 2000 })
  } finally {
    loading.value = false
  }
}
</script>

<style scoped>
/* Contenedor principal para centrar */
.login-page {
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
  padding: 20px;
}

/* Contenedor interno para control de ancho */
.login-container {
  width: 100%;
  max-width: 400px;
}

.logo-container {
  padding: 20px 0;
}

.login-logo {
  width: 220px;
  height: auto;
}

.card-form {
  background: white;
  border-radius: 16px;
  padding: 30px 30px;
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
  margin-bottom: 20px;
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.card-form:hover {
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

.login-btn {
  width: 100%;
  padding: 12px;
  font-weight: 600;
  font-size: 1rem;
  margin-top: 20px;
  transition: background 0.3s, box-shadow 0.3s;
}

.login-btn:hover {
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
}

.links {
  margin-top: 15px;
}

.text-decoration-none {
  text-decoration: none;
}

.text-decoration-none:hover {
  text-decoration: underline;
}

.footer {
  margin-top: 20px;
  color: #666;
}

/* Responsive para pantallas pequeñas */
@media (max-width: 600px) {
  .login-page {
    padding: 16px;
  }

  .card-form {
    padding: 25px 16px;
    border-radius: 12px;
  }

  .login-logo {
    width: 180px;
  }
}
</style>
