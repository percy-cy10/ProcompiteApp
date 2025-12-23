<template>
  <div class="login-form-container">
    <!-- LOGO -->
    <div class="text-center q-pa-lg">
      <img
        src="https://procompite.produce.gob.pe/wp-content/uploads/2025/02/logo_procompie_encabezado2.jpg"
        alt="Logo"
        class="login-logo"
      />
      <!-- <p class="text-caption text-grey-7 mt-md">
        Acceso al Sistema PROCOMPITE
      </p> -->
    </div>

    <!-- FORM -->
    <div class="q-pa-md">
      <q-form @submit="onSubmit" class="q-gutter-md">
        <!-- EMAIL -->
        <q-input
          v-model="email"
          label="Correo electrónico"
          type="email"
          dense
          rounded
          :rules="emailRules"
          class="input-field"
        >
          <template #append>
            <q-icon name="email" color="primary" />
          </template>
        </q-input>

        <!-- PASSWORD -->
        <q-input
          v-model="password"
          label="Contraseña"
          :type="showPassword ? 'text' : 'password'"
          dense
          rounded
          :rules="passwordRules"
          class="input-field"
        >
          <template #append>
            <q-icon
              :name="showPassword ? 'visibility_off' : 'visibility'"
              class="cursor-pointer"
              @click="showPassword = !showPassword"
            />
          </template>
        </q-input>

        <!-- ERROR -->
        <div v-if="error" class="text-negative text-center text-body2 mt-md">
          {{ error }}
        </div>

        <!-- BOTÓN INGRESAR -->
        <div class="flex justify-center mt-lg">
          <q-btn
            label="Ingresar"
            type="submit"
            color="primary"
            class="login-btn"
            :loading="loading"
            rounded
            unelevated
          />
        </div>

        <!-- LINK OLVIDÉ CONTRASEÑA -->
        <div class="mt-md text-center">
          <a href="#" class="text-primary text-caption hover:underline" @click.prevent="$emit('forgotPassword')">
            ¿Olvidaste tu contraseña?
          </a>
        </div>

        <!-- LINK REGISTRARSE -->
        <div class="mt-sm text-center">
          <a href="#" class="text-primary text-caption hover:underline" @click.prevent="$emit('register')">
            ¿No tienes cuenta? Regístrate
          </a>
        </div>
      </q-form>
    </div>

    <!-- FOOTER -->
    <div class="q-pa-md text-grey-6 text-caption text-center">
      © 2025 PROCOMPITE • Gobierno Regional de Puno
    </div>
  </div>
</template>

<script setup>
import { ref, defineEmits } from 'vue'
import { useRouter } from 'vue-router'
import { useQuasar } from 'quasar'
import { useAuthStore } from 'src/stores/auth.store'

const router = useRouter()
const $q = useQuasar()
const authStore = useAuthStore()

// Emits
const emit = defineEmits(['success', 'error', 'forgotPassword', 'register'])

// Estados reactivos
const email = ref('')
const password = ref('')
const error = ref('')
const loading = ref(false)
const showPassword = ref(false)

// Reglas de validación
const emailRules = [
  val => !!val || 'Ingrese un email',
  val => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val) || 'Email inválido'
]

const passwordRules = [
  val => !!val || 'Ingrese su contraseña',
  val => val.length >= 6 || 'La contraseña debe tener al menos 6 caracteres'
]

// Función para enviar formulario
const onSubmit = async () => {
  loading.value = true
  error.value = ''

  try {
    // Usar el store de autenticación
    await authStore.login({
      email: email.value,
      password: password.value
    })

    // Mostrar notificación de éxito
    $q.notify({
      type: 'positive',
      message: '¡Bienvenido!',
      position: 'top'
    })

    // Emitir éxito
    emit('success')

    // Redirigir al dashboard
    router.push('/dashboard')
  } catch (err) {
    // Manejar error de autenticación
    error.value = err.response?.data?.message || 'Usuario o contraseña incorrectos'

    // Emitir error
    emit('error', error.value)

    $q.notify({
      type: 'negative',
      message: error.value,
      position: 'top'
    })
  } finally {
    loading.value = false
  }
}
</script>

<style scoped>
.login-form-container {
  width: 100%;
}

/* LOGO */
.login-logo {
  width: 150px;
  opacity: 0.95;
  transition: all 0.3s ease;
}

.login-logo:hover {
  transform: scale(1.05);
}

@media (min-width: 768px) {
  .login-logo {
    width: 200px;
  }
}

/* INPUTS */
.input-field .q-field__control {
  padding: 1rem 1.2rem;
}

.input-field .q-field__native {
  border: none !important;
  background-color: #f5f5f5;
  border-radius: 12px;
  transition: all 0.25s ease;
}

.input-field:focus-within {
  box-shadow: 0 4px 14px rgba(0, 0, 0, 0.12);
}

.input-field {
  margin: 1rem 3rem;
}

/* BOTÓN */
.login-btn {
  width: 100%;
  max-width: 250px;
  font-weight: 600;
  text-transform: uppercase;
  padding: 1rem 0;
  transition: all 0.25s ease;
  box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

.login-btn:hover {
  box-shadow: 0 6px 20px rgba(0,0,0,0.25);
  transform: translateY(-2px);
}

/* MÁRGENES REUTILIZABLES */
.mt-md {
  margin-top: 1rem;
}

.mt-lg {
  margin-top: 2rem;
}

.mt-sm {
  margin-top: 0.5rem;
}

/* LINKS */
.hover\:underline:hover {
  text-decoration: underline;
}

/* RESPONSIVE ADJUSTMENTS */
@media (max-width: 600px) {
  .login-logo {
    width: 120px;
  }

  .login-btn {
    max-width: 100%;
  }
}
</style>
