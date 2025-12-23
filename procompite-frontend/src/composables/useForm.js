// src/composables/useForm.js
import { reactive, toRefs } from 'vue'

export const useForm = (initialData = {}) => {
  // Crear objeto reactivo para formData
  const state = reactive({
    formData: { ...initialData },
    errors: {},
    touched: {}
  })

  const setFieldTouched = (field) => {
    state.touched[field] = true
  }

  const setFieldError = (field, message) => {
    state.errors[field] = message
  }

  const validate = (schema) => {
    if (!schema) return true

    try {
      // Usar JSON.parse(JSON.stringify()) para obtener objeto plano
      const plainData = JSON.parse(JSON.stringify(state.formData))
      schema.parse(plainData)

      // Limpiar errores
      Object.keys(state.errors).forEach(key => {
        delete state.errors[key]
      })

      return true
    } catch (validationError) {
      // Limpiar errores previos
      Object.keys(state.errors).forEach(key => {
        delete state.errors[key]
      })

      // Agregar nuevos errores
      if (validationError.errors) {
        validationError.errors.forEach(err => {
          const field = err.path[0]
          state.errors[field] = err.message
        })
      }

      return false
    }
  }

  const resetForm = () => {
    Object.keys(state.formData).forEach(key => {
      state.formData[key] = initialData[key] || ''
    })
    Object.keys(state.errors).forEach(key => {
      delete state.errors[key]
    })
    Object.keys(state.touched).forEach(key => {
      delete state.touched[key]
    })
  }

  // Devolver referencias reactivas
  return {
    ...toRefs(state),
    setFieldTouched,
    setFieldError,
    validate,
    resetForm
  }
}
