import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import { aeoService } from 'src/api/services'

export const useAEOStore = defineStore('aeo', () => {
  const aeos = ref([])
  const selectedAEO = ref(null)
  const loading = ref(false)
  const error = ref(null)
  const pagination = ref({
    page: 1,
    limit: 10,
    total: 0
  })

  const total = computed(() => aeos.value.length)
  const hasAEOs = computed(() => total.value > 0)

  const fetchAll = async (params = {}) => {
    loading.value = true
    error.value = null

    try {
      const response = await aeoService.getAll({
        page: pagination.value.page,
        limit: pagination.value.limit,
        ...params
      })

      aeos.value = response.data.data
      pagination.value.total = response.data.total
    } catch (err) {
      error.value = err.response?.data?.message || 'Error al cargar AEOs'
    } finally {
      loading.value = false
    }
  }

  const fetchById = async (id) => {
    loading.value = true
    error.value = null

    try {
      const response = await aeoService.getById(id)
      selectedAEO.value = response.data
      return response.data
    } catch (err) {
      error.value = err.response?.data?.message || 'Error al cargar AEO'
    } finally {
      loading.value = false
    }
  }

  const fetchByConvocatoria = async (convocatoriaId = {}) => {
    loading.value = true
    error.value = null

    try {
      const response = await aeoService.getByConvocatoria(convocatoriaId)
      aeos.value = response.data.data || response.data
      pagination.value.total = response.data.total || response.data.length
    } catch (err) {
      error.value = err.response?.data?.message || 'Error al cargar AEOs de la convocatoria'
    } finally {
      loading.value = false
    }
  }

  const create = async (data) => {
    loading.value = true
    error.value = null

    try {
      const response = await aeoService.create(data)
      aeos.value.push(response.data)
      return response.data
    } catch (err) {
      error.value = err.response?.data?.message || 'Error al crear AEO'
      throw err
    } finally {
      loading.value = false
    }
  }

  const update = async (id, data) => {
    loading.value = true
    error.value = null

    try {
      const response = await aeoService.update(id, data)
      const index = aeos.value.findIndex(a => a.id === id)
      if (index !== -1) {
        aeos.value[index] = response.data
      }
      selectedAEO.value = response.data
      return response.data
    } catch (err) {
      error.value = err.response?.data?.message || 'Error al actualizar AEO'
      throw err
    } finally {
      loading.value = false
    }
  }

  const remove = async (id) => {
    loading.value = true
    error.value = null

    try {
      await aeoService.delete(id)
      aeos.value = aeos.value.filter(a => a.id !== id)
      if (selectedAEO.value?.id === id) {
        selectedAEO.value = null
      }
    } catch (err) {
      error.value = err.response?.data?.message || 'Error al eliminar AEO'
      throw err
    } finally {
      loading.value = false
    }
  }

  const clearError = () => {
    error.value = null
  }

  const reset = () => {
    aeos.value = []
    selectedAEO.value = null
    error.value = null
  }

  return {
    aeos,
    selectedAEO,
    loading,
    error,
    pagination,
    total,
    hasAEOs,
    fetchAll,
    fetchById,
    fetchByConvocatoria,
    create,
    update,
    remove,
    clearError,
    reset
  }
})
