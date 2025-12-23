import { ref, computed } from 'vue'

export const useTable = (initialData = []) => {
  const data = ref(initialData)
  const selectedRows = ref([])
  const sortBy = ref('')
  const sortDirection = ref('asc')
  const currentPage = ref(1)
  const pageSize = ref(10)
  const searchQuery = ref('')

  const filteredData = computed(() => {
    let result = data.value

    if (searchQuery.value) {
      result = result.filter(item =>
        Object.values(item).some(value =>
          String(value).toLowerCase().includes(searchQuery.value.toLowerCase())
        )
      )
    }

    return result
  })

  const sortedData = computed(() => {
    if (!sortBy.value) return filteredData.value

    const sorted = [...filteredData.value]
    sorted.sort((a, b) => {
      const aValue = a[sortBy.value]
      const bValue = b[sortBy.value]

      if (aValue < bValue) return sortDirection.value === 'asc' ? -1 : 1
      if (aValue > bValue) return sortDirection.value === 'asc' ? 1 : -1
      return 0
    })

    return sorted
  })

  const paginatedData = computed(() => {
    const start = (currentPage.value - 1) * pageSize.value
    const end = start + pageSize.value
    return sortedData.value.slice(start, end)
  })

  const totalPages = computed(() => {
    return Math.ceil(filteredData.value.length / pageSize.value)
  })

  const totalItems = computed(() => filteredData.value.length)

  const hasNextPage = computed(() => currentPage.value < totalPages.value)

  const hasPreviousPage = computed(() => currentPage.value > 1)

  const isAllSelected = computed(() => {
    return paginatedData.value.length > 0 &&
      selectedRows.value.length === paginatedData.value.length
  })

  const toggleRowSelection = (rowId) => {
    const index = selectedRows.value.indexOf(rowId)
    if (index > -1) {
      selectedRows.value.splice(index, 1)
    } else {
      selectedRows.value.push(rowId)
    }
  }

  const toggleSelectAll = () => {
    if (isAllSelected.value) {
      selectedRows.value = []
    } else {
      selectedRows.value = paginatedData.value.map(row => row.id)
    }
  }

  const clearSelection = () => {
    selectedRows.value = []
  }

  const sort = (field) => {
    if (sortBy.value === field) {
      sortDirection.value = sortDirection.value === 'asc' ? 'desc' : 'asc'
    } else {
      sortBy.value = field
      sortDirection.value = 'asc'
    }
  }

  const setData = (newData) => {
    data.value = newData
    currentPage.value = 1
    selectedRows.value = []
  }

  const search = (query) => {
    searchQuery.value = query
    currentPage.value = 1
  }

  const goToPage = (page) => {
    if (page >= 1 && page <= totalPages.value) {
      currentPage.value = page
    }
  }

  const nextPage = () => {
    if (hasNextPage.value) {
      currentPage.value++
    }
  }

  const previousPage = () => {
    if (hasPreviousPage.value) {
      currentPage.value--
    }
  }

  const setPageSize = (size) => {
    pageSize.value = size
    currentPage.value = 1
  }

  return {
    data,
    selectedRows,
    sortBy,
    sortDirection,
    currentPage,
    pageSize,
    searchQuery,
    filteredData,
    sortedData,
    paginatedData,
    totalPages,
    totalItems,
    hasNextPage,
    hasPreviousPage,
    isAllSelected,
    toggleRowSelection,
    toggleSelectAll,
    clearSelection,
    sort,
    setData,
    search,
    goToPage,
    nextPage,
    previousPage,
    setPageSize
  }
}
