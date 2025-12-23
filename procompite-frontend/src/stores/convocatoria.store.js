import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import { convocatoriaService } from 'src/api/services'

export const useConvocatoriaStore = defineStore('convocatoria', () => {
  const convocatorias = ref([])
  const selectedConvocatoria = ref(null)
  const loading = ref(false)
  const error = ref(null)
  const pagination = ref({
    page: 1,
    limit: 10,
    total: 0
  })

  const total = computed(() => convocatorias.value.length)
  const hasConvocatorias = computed(() => total.value > 0)

  const fetchAll = async (params = {}) => {
    loading.value = true
    error.value = null

    try {
      const response = await convocatoriaService.getAll({
        page: pagination.value.page,
        limit: pagination.value.limit,
        ...params
      })

      convocatorias.value = response.data.data
      pagination.value.total = response.data.total
    } catch (err) {
      error.value = err.response?.data?.message || 'Error al cargar convocatorias'
    } finally {
      loading.value = false
    }
  }

  const fetchById = async (id) => {
    loading.value = true
    error.value = null

    try {
      const response = await convocatoriaService.getById(id)
      selectedConvocatoria.value = response.data
      return response.data
    } catch (err) {
      error.value = err.response?.data?.message || 'Error al cargar convocatoria'
    } finally {
      loading.value = false
    }
  }

  const create = async (data) => {
    loading.value = true
    error.value = null

    try {
      const response = await convocatoriaService.create(data)
      convocatorias.value.push(response.data)
      return response.data
    } catch (err) {
      error.value = err.response?.data?.message || 'Error al crear convocatoria'
      throw err
    } finally {
      loading.value = false
    }
  }

  const update = async (id, data) => {
    loading.value = true
    error.value = null

    try {
      const response = await convocatoriaService.update(id, data)
      const index = convocatorias.value.findIndex(c => c.id === id)
      if (index !== -1) {
        convocatorias.value[index] = response.data
      }
      selectedConvocatoria.value = response.data
      return response.data
    } catch (err) {
      error.value = err.response?.data?.message || 'Error al actualizar convocatoria'
      throw err
    } finally {
      loading.value = false
    }
  }

  const remove = async (id) => {
    loading.value = true
    error.value = null

    try {
      await convocatoriaService.delete(id)
      convocatorias.value = convocatorias.value.filter(c => c.id !== id)
    } catch (err) {
      error.value = err.response?.data?.message || 'Error al eliminar convocatoria'
      throw err
    } finally {
      loading.value = false
    }
  }

  const publish = async (id) => {
    try {
      const response = await convocatoriaService.publish(id)
      const index = convocatorias.value.findIndex(c => c.id === id)
      if (index !== -1) {
        convocatorias.value[index] = response.data
      }
      return response.data
    } catch (err) {
      error.value = err.response?.data?.message || 'Error al publicar convocatoria'
      throw err
    }
  }

  const close = async (id) => {
    try {
      const response = await convocatoriaService.close(id)
      const index = convocatorias.value.findIndex(c => c.id === id)
      if (index !== -1) {
        convocatorias.value[index] = response.data
      }
      return response.data
    } catch (err) {
      error.value = err.response?.data?.message || 'Error al cerrar convocatoria'
      throw err
    }
  }

  const clearError = () => {
    error.value = null
  }

  const reset = () => {
    convocatorias.value = []
    selectedConvocatoria.value = null
    error.value = null
  }

  return {
    convocatorias,
    selectedConvocatoria,
    loading,
    error,
    pagination,
    total,
    hasConvocatorias,
    fetchAll,
    fetchById,
    create,
    update,
    remove,
    publish,
    close,
    clearError,
    reset
  }
})
