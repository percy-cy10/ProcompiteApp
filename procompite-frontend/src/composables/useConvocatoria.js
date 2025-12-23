import { useConvocatoriaStore } from 'src/stores'
import { computed, ref } from 'vue'

export const useConvocatoria = () => {
  const store = useConvocatoriaStore()
  const searchQuery = ref('')
  const filterStatus = ref('')

  const convocatorias = computed(() => store.convocatorias)
  const selectedConvocatoria = computed(() => store.selectedConvocatoria)
  const loading = computed(() => store.loading)
  const error = computed(() => store.error)
  const pagination = computed(() => store.pagination)
  const total = computed(() => store.total)

  const filteredConvocatorias = computed(() => {
    return convocatorias.value.filter(conv => {
      const matchesSearch = !searchQuery.value ||
        conv.titulo?.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
        conv.descripcion?.toLowerCase().includes(searchQuery.value.toLowerCase())

      const matchesFilter = !filterStatus.value || conv.estado === filterStatus.value

      return matchesSearch && matchesFilter
    })
  })

  const loadAll = async (params = {}) => {
    return await store.fetchAll(params)
  }

  const loadById = async (id) => {
    return await store.fetchById(id)
  }

  const createNew = async (data) => {
    return await store.create(data)
  }

  const updateConvocatoria = async (id, data) => {
    return await store.update(id, data)
  }

  const deleteConvocatoria = async (id) => {
    return await store.remove(id)
  }

  const publishConvocatoria = async (id) => {
    return await store.publish(id)
  }

  const closeConvocatoria = async (id) => {
    return await store.close(id)
  }

  const setSearchQuery = (query) => {
    searchQuery.value = query
  }

  const setFilterStatus = (status) => {
    filterStatus.value = status
  }

  const clearFilters = () => {
    searchQuery.value = ''
    filterStatus.value = ''
  }

  return {
    convocatorias,
    filteredConvocatorias,
    selectedConvocatoria,
    loading,
    error,
    pagination,
    total,
    searchQuery,
    filterStatus,
    loadAll,
    loadById,
    createNew,
    updateConvocatoria,
    deleteConvocatoria,
    publishConvocatoria,
    closeConvocatoria,
    setSearchQuery,
    setFilterStatus,
    clearFilters
  }
}
