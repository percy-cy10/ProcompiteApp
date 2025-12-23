import { createPinia } from 'pinia'
import { useAuthStore } from './auth.store.js'
import { useConvocatoriaStore } from './convocatoria.store.js'
import { useAEOStore } from './aeo.store.js'
import { useEvaluacionStore } from './evaluacion.store.js'
import { useConfiguracionStore } from './configuracion.store.js'
import { useUIStore } from './ui.store.js'

// Create Pinia instance
const pinia = createPinia()

// Named exports for individual stores
export {
  useAuthStore,
  useConvocatoriaStore,
  useAEOStore,
  useEvaluacionStore,
  useConfiguracionStore,
  useUIStore
}

// Default export as required by Quasar boot file
export default pinia
