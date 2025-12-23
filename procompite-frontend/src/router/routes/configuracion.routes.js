export default [
  {
    path: 'configuracion',
    name: 'configuracion',
    component: () => import('pages/configuraciones/Index.vue'),
    meta: { title: 'Configuración', roles: ['admin'] }
  }
]
