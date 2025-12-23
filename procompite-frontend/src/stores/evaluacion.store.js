// src/stores/evaluacion.store.js (sin tilde)
import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import { evaluacionService } from 'src/api/services'

export const useEvaluacionStore = defineStore('evaluacion', () => {
  const evaluaciones = ref([])
  const selectedEvaluacion = ref(null)
  const loading = ref(false)
  const error = ref(null)
  const pagination = ref({
    page: 1,
    limit: 10,
    total: 0
  })

  const total = computed(() => evaluaciones.value.length)
  const hasEvaluaciones = computed(() => total.value > 0)

  const fetchAll = async (params = {}) => {
    loading.value = true
    error.value = null

    try {
      const response = await evaluacionService.getAll({
        page: pagination.value.page,
        limit: pagination.value.limit,
        ...params
      })

      evaluaciones.value = response.data.data
      pagination.value.total = response.data.total
    } catch (err) {
      error.value = err.response?.data?.message || 'Error al cargar evaluaciones'
    } finally {
      loading.value = false
    }
  }

  const fetchById = async (id) => {
    loading.value = true
    error.value = null

    try {
      const response = await evaluacionService.getById(id)
      selectedEvaluacion.value = response.data
      return response.data
    } catch (err) {
      error.value = err.response?.data?.message || 'Error al cargar evaluación'
    } finally {
      loading.value = false
    }
  }

  const create = async (data) => {
    loading.value = true
    error.value = null

    try {
      const response = await evaluacionService.create(data)
      evaluaciones.value.push(response.data)
      return response.data
    } catch (err) {
      error.value = err.response?.data?.message || 'Error al crear evaluación'
      throw err
    } finally {
      loading.value = false
    }
  }

  const update = async (id, data) => {
    loading.value = true
    error.value = null

    try {
      const response = await evaluacionService.update(id, data)
      const index = evaluaciones.value.findIndex(e => e.id === id)
      if (index !== -1) {
        evaluaciones.value[index] = response.data
      }
      selectedEvaluacion.value = response.data
      return response.data
    } catch (err) {
      error.value = err.response?.data?.message || 'Error al actualizar evaluación'
      throw err
    } finally {
      loading.value = false
    }
  }

  const remove = async (id) => {
    loading.value = true
    error.value = null

    try {
      await evaluacionService.delete(id)
      evaluaciones.value = evaluaciones.value.filter(e => e.id !== id)
      if (selectedEvaluacion.value?.id === id) {
        selectedEvaluacion.value = null
      }
    } catch (err) {
      error.value = err.response?.data?.message || 'Error al eliminar evaluación'
      throw err
    } finally {
      loading.value = false
    }
  }

  const submitEvaluation = async (aeoId, evaluacionData) => {
    loading.value = true
    error.value = null

    try {
      const response = await evaluacionService.submitEvaluation(aeoId, evaluacionData)
      evaluaciones.value.push(response.data)
      return response.data
    } catch (err) {
      error.value = err.response?.data?.message || 'Error al enviar evaluación'
      throw err
    } finally {
      loading.value = false
    }
  }

  const clearError = () => {
    error.value = null
  }

  const reset = () => {
    evaluaciones.value = []
    selectedEvaluacion.value = null
    error.value = null
  }

  return {
    evaluaciones,
    selectedEvaluacion,
    loading,
    error,
    pagination,
    total,
    hasEvaluaciones,
    fetchAll,
    fetchById,
    create,
    update,
    remove,
    submitEvaluation,
    clearError,
    reset
  }
})
