<template>
  <div class="login-form-container">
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
          class="underline-input"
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
          class="underline-input"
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
.login-form-container {
  max-width: 400px;
  margin: 0 auto;
  padding: 30px 20px;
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
  padding: 30px 20px;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
}

.underline-input .q-field__control {
  border-bottom: 21px solid #000000; /* línea oscura */
  border-radius: 0;
  padding: 5px 0;
}

.underline-input:focus-within .q-field__control {
  border-bottom: 2px solid #1976d2; /* color al enfocar */
}


.login-btn {
  width: 100%;
  padding: 12px;
  font-weight: 600;
  font-size: 1rem;
  margin-top: 20px;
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
}
</style>
