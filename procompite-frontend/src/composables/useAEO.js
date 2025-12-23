import { useAEOStore } from 'src/stores'
import { computed, ref } from 'vue'

export const useAEO = () => {
  const store = useAEOStore()
  const searchQuery = ref('')
  const filterStatus = ref('')

  const aeos = computed(() => store.aeos)
  const selectedAEO = computed(() => store.selectedAEO)
  const loading = computed(() => store.loading)
  const error = computed(() => store.error)
  const pagination = computed(() => store.pagination)
  const total = computed(() => store.total)

  const filteredAEOs = computed(() => {
    return aeos.value.filter(aeo => {
      const matchesSearch = !searchQuery.value ||
        aeo.nombre?.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
        aeo.ruc?.includes(searchQuery.value)

      const matchesFilter = !filterStatus.value || aeo.estado === filterStatus.value

      return matchesSearch && matchesFilter
    })
  })

  const loadAll = async (params = {}) => {
    return await store.fetchAll(params)
  }

  const loadById = async (id) => {
    return await store.fetchById(id)
  }

  const loadByConvocatoria = async (convocatoriaId, params = {}) => {
    return await store.fetchByConvocatoria(convocatoriaId, params)
  }

  const createNew = async (data) => {
    return await store.create(data)
  }

  const updateAEO = async (id, data) => {
    return await store.update(id, data)
  }

  const deleteAEO = async (id) => {
    return await store.remove(id)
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
    aeos,
    filteredAEOs,
    selectedAEO,
    loading,
    error,
    pagination,
    total,
    searchQuery,
    filterStatus,
    loadAll,
    loadById,
    loadByConvocatoria,
    createNew,
    updateAEO,
    deleteAEO,
    setSearchQuery,
    setFilterStatus,
    clearFilters
  }
}
