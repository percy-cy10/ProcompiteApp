import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import { configuracionService } from 'src/api/services'

export const useConfiguracionStore = defineStore('configuracion', () => {
  const configuraciones = ref([])
  const selectedConfiguracion = ref(null)
  const settings = ref({})
  const loading = ref(false)
  const error = ref(null)
  const pagination = ref({
    page: 1,
    limit: 10,
    total: 0
  })

  const total = computed(() => configuraciones.value.length)
  const hasConfiguraciones = computed(() => total.value > 0)

  const fetchAll = async (params = {}) => {
    loading.value = true
    error.value = null

    try {
      const response = await configuracionService.getAll({
        page: pagination.value.page,
        limit: pagination.value.limit,
        ...params
      })

      configuraciones.value = response.data.data
      pagination.value.total = response.data.total
    } catch (err) {
      error.value = err.response?.data?.message || 'Error al cargar configuraciones'
    } finally {
      loading.value = false
    }
  }

  const fetchById = async (id) => {
    loading.value = true
    error.value = null

    try {
      const response = await configuracionService.getById(id)
      selectedConfiguracion.value = response.data
      return response.data
    } catch (err) {
      error.value = err.response?.data?.message || 'Error al cargar configuración'
    } finally {
      loading.value = false
    }
  }

  const fetchSettings = async () => {
    loading.value = true
    error.value = null

    try {
      const response = await configuracionService.getSettings()
      settings.value = response.data
      return response.data
    } catch (err) {
      error.value = err.response?.data?.message || 'Error al cargar configuraciones'
    } finally {
      loading.value = false
    }
  }

  const create = async (data) => {
    loading.value = true
    error.value = null

    try {
      const response = await configuracionService.create(data)
      configuraciones.value.push(response.data)
      return response.data
    } catch (err) {
      error.value = err.response?.data?.message || 'Error al crear configuración'
      throw err
    } finally {
      loading.value = false
    }
  }

  const update = async (id, data) => {
    loading.value = true
    error.value = null

    try {
      const response = await configuracionService.update(id, data)
      const index = configuraciones.value.findIndex(c => c.id === id)
      if (index !== -1) {
        configuraciones.value[index] = response.data
      }
      selectedConfiguracion.value = response.data
      return response.data
    } catch (err) {
      error.value = err.response?.data?.message || 'Error al actualizar configuración'
      throw err
    } finally {
      loading.value = false
    }
  }

  const remove = async (id) => {
    loading.value = true
    error.value = null

    try {
      await configuracionService.delete(id)
      configuraciones.value = configuraciones.value.filter(c => c.id !== id)
      if (selectedConfiguracion.value?.id === id) {
        selectedConfiguracion.value = null
      }
    } catch (err) {
      error.value = err.response?.data?.message || 'Error al eliminar configuración'
      throw err
    } finally {
      loading.value = false
    }
  }

  const clearError = () => {
    error.value = null
  }

  const reset = () => {
    configuraciones.value = []
    selectedConfiguracion.value = null
    settings.value = {}
    error.value = null
  }

  return {
    configuraciones,
    selectedConfiguracion,
    settings,
    loading,
    error,
    pagination,
    total,
    hasConfiguraciones,
    fetchAll,
    fetchById,
    fetchSettings,
    create,
    update,
    remove,
    clearError,
    reset
  }
})
