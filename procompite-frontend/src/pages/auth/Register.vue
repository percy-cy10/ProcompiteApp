<!-- eslint-disable vue/multi-word-component-names -->
<template>
  <app-card class="register-page">
    <template #header>
      <div class="text-center">
        <q-icon name="person_add" size="48px" color="primary" />
        <h1 class="text-h4 q-mt-md">ProCompite</h1>
        <p class="text-subtitle2 text-grey-7">Crear una cuenta</p>
      </div>
    </template>

    <app-form
      submit-label="Registrarse"
      :loading="loading"
      @submit="onSubmit"
      @cancel="onCancel"
    >
      <q-input
        v-model="formData.nombre"
        outlined
        label="Nombre"
        :error="!!errors.nombre"
        :error-message="errors.nombre"
        @blur="() => setFieldTouched('nombre')"
      />

      <q-input
        v-model="formData.email"
        outlined
        label="Email"
        type="email"
        :error="!!errors.email"
        :error-message="errors.email"
        @blur="() => setFieldTouched('email')"
      />

      <q-input
        v-model="formData.password"
        outlined
        label="Contraseña"
        type="password"
        :error="!!errors.password"
        :error-message="errors.password"
        @blur="() => setFieldTouched('password')"
      />

      <q-input
        v-model="formData.password_confirmation"
        outlined
        label="Confirmar Contraseña"
        type="password"
        :error="!!errors.password_confirmation"
        :error-message="errors.password_confirmation"
        @blur="() => setFieldTouched('password_confirmation')"
      />

      <q-checkbox v-model="acceptTerms" label="Acepto los términos y condiciones" />

      <div v-if="error" class="q-mt-md">
        <q-banner class="bg-negative text-white">
          {{ error }}
        </q-banner>
      </div>

      <div class="register-page__footer">
        <p class="text-caption">
          ¿Ya tienes cuenta?
          <router-link to="/auth/login" class="register-page__link">
            Inicia sesión aquí
          </router-link>
        </p>
      </div>
    </app-form>
  </app-card>
</template>

<script setup>
import { useForm } from 'src/composables/useForm'
import { useAuth } from 'src/composables/useAuth'
import { registerSchema } from 'src/utils/validators/auth.validators'
import { useNotification } from 'src/utils/plugins/notifications.plugin'
import { useRouter } from 'vue-router'
import { ref } from 'vue'
import AppCard from 'src/components/common/AppCard.vue'
import AppForm from 'src/components/common/AppForm.vue'

const router = useRouter()
const { register, loading, error } = useAuth()
const { notify } = useNotification()

const acceptTerms = ref(false)

const {
  formData,
  errors,
  setFieldTouched,
  validate,
  resetForm
} = useForm({
  nombre: '',
  email: '',
  password: '',
  password_confirmation: ''
})

const onSubmit = async () => {
  if (!validate(registerSchema)) {
    return
  }

  if (!acceptTerms.value) {
    notify({
      type: 'warning',
      message: 'Debes aceptar los términos y condiciones'
    })
    return
  }

  try {
    await register(formData)
    notify({
      type: 'positive',
      message: 'Cuenta creada correctamente'
    })

    await router.push({ name: 'dashboard' })
  } catch  {
    notify({
      type: 'negative',
      message: 'Error al registrarse'
    })
  }
}

const onCancel = () => {
  resetForm()
}
</script>

<style scoped lang="scss">
.register-page {
  max-width: 450px;

  &__footer {
    text-align: center;
  }

  &__link {
    color: #1976d2;
    text-decoration: none;

    &:hover {
      text-decoration: underline;
    }
  }
}
</style>

