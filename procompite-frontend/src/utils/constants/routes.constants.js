export const PUBLIC_ROUTES = [
  'login',
  'register'
]

export const PROTECTED_ROUTES = [
  'dashboard',
  'convocatorias',
  'convocatoria-create',
  'convocatoria-edit',
  'convocatoria-show',
  'aeos',
  'aeo-create',
  'aeo-edit',
  'aeo-show',
  'evaluaciones',
  'configuracion'
]

export const ROUTE_PERMISSIONS = {
  'convocatorias': ['admin', 'gerente'],
  'convocatoria-create': ['admin', 'gerente'],
  'convocatoria-edit': ['admin', 'gerente'],
  'aeos': ['admin'],
  'aeo-create': ['admin'],
  'aeo-edit': ['admin'],
  'evaluaciones': ['admin', 'evaluador'],
  'configuracion': ['admin']
}

export const ROUTE_PATHS = {
  LOGIN: '/auth/login',
  REGISTER: '/auth/register',
  DASHBOARD: '/',
  CONVOCATORIAS: '/convocatorias',
  CONVOCATORIA_CREATE: '/convocatorias/create',
  CONVOCATORIA_EDIT: (id) => `/convocatorias/${id}/edit`,
  CONVOCATORIA_SHOW: (id) => `/convocatorias/${id}`,
  AEOS: '/aeos',
  AEO_CREATE: '/aeos/create',
  AEO_EDIT: (id) => `/aeos/${id}/edit`,
  AEO_SHOW: (id) => `/aeos/${id}`,
  EVALUACIONES: '/evaluaciones',
  CONFIGURACION: '/configuracion'
}
