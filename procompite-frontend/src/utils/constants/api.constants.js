// src/utils/constants/api.constants.js
export const API_ENDPOINTS = {
  AUTH: '/auth',
  CONVOCATORIAS: '/convocatorias',
  AEOS: '/aeos',
  EVALUACIONES: '/evaluaciones',
  PLANES_NEGOCIO: '/planes-negocio',
  COMUNICADOS: '/comunicados',
  RESULTADOS: '/resultados',
  CONFIGURACION: '/configuracion',
  USUARIOS: '/usuarios',
  UBIGEO: '/ubigeo',
  REPORTES: '/reportes',
  DASHBOARD: '/dashboard',
  AGENTES_ECONOMICOS: '/agentes-economicos'
}

export const API_BASE_URL = import.meta.env.VITE_API_BASE_URL || 'http://localhost:8000/api/v1'
