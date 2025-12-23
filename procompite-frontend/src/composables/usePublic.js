import { ref } from 'vue'
import { publicService } from 'src/api/services'
import { useQuasar } from 'quasar'

/**
 * Composable para gestionar datos públicos
 * Funciona sin autenticación
 * Incluye: Comunicados, AEOs, Ubicaciones
 */

export const usePublic = () => {
  const $q = useQuasar()

  // ==================== ESTADO ====================
  
  const loading = ref(false)
  const comunicados = ref([])
  const aeos = ref([])
  const departamentos = ref([])
  const provincias = ref([])
  const distritos = ref([])
  
  const selectedDepartamento = ref(null)
  const selectedProvincia = ref(null)
  
  // Filtros
  const filtros = ref({
    search: '',
    ubigeo_id: null,
    categoria: '',
    page: 1,
    per_page: 10
  })

  // ==================== COMUNICADOS ====================

  /**
   * Cargar lista de comunicados públicos
   */
  const cargarComunicados = async () => {
    loading.value = true
    try {
      const response = await publicService.getComunicados(filtros.value)
      comunicados.value = response.data.data
      return response.data
    } catch (error) {
      console.error('Error cargando comunicados:', error)
      $q.notify({
        type: 'negative',
        message: 'Error al cargar comunicados',
        position: 'top'
      })
      return null
    } finally {
      loading.value = false
    }
  }

  /**
   * Obtener detalles de un comunicado específico
   */
  const obtenerComunicado = async (id) => {
    try {
      const response = await publicService.getComunicadoById(id)
      return response.data.data
    } catch (error) {
      console.error('Error obteniendo comunicado:', error)
      $q.notify({
        type: 'negative',
        message: 'Error al obtener comunicado',
        position: 'top'
      })
      return null
    }
  }

  /**
   * Obtener comunicados por ubicación
   */
  const cargarComunicadosPorUbigeo = async (ubigeoId) => {
    loading.value = true
    try {
      const response = await publicService.getComunicadosPorUbigeo(ubigeoId, {
        page: filtros.value.page,
        per_page: filtros.value.per_page
      })
      comunicados.value = response.data.data
      return response.data
    } catch (error) {
      console.error('Error cargando comunicados por ubigeo:', error)
      return null
    } finally {
      loading.value = false
    }
  }

  // ==================== AEOs ====================

  /**
   * Cargar lista de AEOs públicos
   */
  const cargarAEOs = async () => {
    loading.value = true
    try {
      const response = await publicService.getAEOs(filtros.value)
      aeos.value = response.data.data
      return response.data
    } catch (error) {
      console.error('Error cargando AEOs:', error)
      $q.notify({
        type: 'negative',
        message: 'Error al cargar AEOs',
        position: 'top'
      })
      return null
    } finally {
      loading.value = false
    }
  }

  /**
   * Obtener detalles de un AEO específico
   */
  const obtenerAEO = async (id) => {
    try {
      const response = await publicService.getAEOById(id)
      return response.data.data
    } catch (error) {
      console.error('Error obteniendo AEO:', error)
      $q.notify({
        type: 'negative',
        message: 'Error al obtener AEO',
        position: 'top'
      })
      return null
    }
  }

  /**
   * Cargar AEOs por ubicación
   */
  const cargarAEOsPorUbigeo = async (ubigeoId) => {
    loading.value = true
    try {
      const response = await publicService.getAEOsPorUbigeo(ubigeoId, {
        page: filtros.value.page,
        per_page: filtros.value.per_page,
        search: filtros.value.search
      })
      aeos.value = response.data.data
      return response.data
    } catch (error) {
      console.error('Error cargando AEOs por ubigeo:', error)
      return null
    } finally {
      loading.value = false
    }
  }

  /**
   * Buscar AEOs
   */
  const buscarAEOs = async (query) => {
    loading.value = true
    try {
      const response = await publicService.getAEOs({
        search: query,
        page: 1,
        per_page: 10
      })
      aeos.value = response.data.data
      return response.data
    } catch (error) {
      console.error('Error buscando AEOs:', error)
      return null
    } finally {
      loading.value = false
    }
  }

  // ==================== UBICACIONES (UBIGEO) ====================

  /**
   * Cargar lista de departamentos
   */
  const cargarDepartamentos = async () => {
    try {
      const response = await publicService.getDepartamentos()
      departamentos.value = response.data.data || []
      return departamentos.value
    } catch (error) {
      console.error('Error cargando departamentos:', error)
      return []
    }
  }

  /**
   * Cargar provincias de un departamento
   */
  const cargarProvincias = async (departamentoId) => {
    if (!departamentoId) {
      provincias.value = []
      return []
    }
    
    try {
      const response = await publicService.getProvincias(departamentoId)
      provincias.value = response.data.data || []
      return provincias.value
    } catch (error) {
      console.error('Error cargando provincias:', error)
      provincias.value = []
      return []
    }
  }

  /**
   * Cargar distritos de una provincia
   */
  const cargarDistritos = async (provinciaId) => {
    if (!provinciaId) {
      distritos.value = []
      return []
    }
    
    try {
      const response = await publicService.getDistritos(provinciaId)
      distritos.value = response.data.data || []
      return distritos.value
    } catch (error) {
      console.error('Error cargando distritos:', error)
      distritos.value = []
      return []
    }
  }

  // ==================== FILTROS Y BÚSQUEDA ====================

  /**
   * Actualizar filtros y recargar datos
   */
  const actualizarFiltros = async (nuevosFiltros, tipo = 'comunicados') => {
    filtros.value = { ...filtros.value, ...nuevosFiltros }
    
    if (tipo === 'comunicados') {
      await cargarComunicados()
    } else if (tipo === 'aeos') {
      await cargarAEOs()
    }
  }

  /**
   * Cambiar página
   */
  const cambiarPagina = async (page, tipo = 'comunicados') => {
    filtros.value.page = page
    
    if (tipo === 'comunicados') {
      await cargarComunicados()
    } else if (tipo === 'aeos') {
      await cargarAEOs()
    }
  }

  /**
   * Limpiar filtros
   */
  const limpiarFiltros = async () => {
    filtros.value = {
      search: '',
      ubigeo_id: null,
      categoria: '',
      page: 1,
      per_page: 10
    }
    selectedDepartamento.value = null
    selectedProvincia.value = null
  }

  // ==================== INICIALIZACIÓN ====================

  /**
   * Inicializar datos (cargar departamentos, etc)
   */
  const inicializar = async () => {
    await cargarDepartamentos()
  }

  return {
    // Estado
    loading,
    comunicados,
    aeos,
    departamentos,
    provincias,
    distritos,
    filtros,
    selectedDepartamento,
    selectedProvincia,
    
    // Comunicados
    cargarComunicados,
    obtenerComunicado,
    cargarComunicadosPorUbigeo,
    
    // AEOs
    cargarAEOs,
    obtenerAEO,
    cargarAEOsPorUbigeo,
    buscarAEOs,
    
    // Ubicaciones
    cargarDepartamentos,
    cargarProvincias,
    cargarDistritos,
    
    // Filtros
    actualizarFiltros,
    cambiarPagina,
    limpiarFiltros,
    
    // Inicialización
    inicializar
  }
}

export default usePublic
