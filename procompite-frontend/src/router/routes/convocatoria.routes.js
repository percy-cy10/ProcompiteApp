export default [
  {
    path: 'convocatorias',
    name: 'convocatorias',
    component: () => import('pages/convocatorias/Index.vue'),
    meta: { title: 'Convocatorias', roles: ['admin', 'gerente'] }
  },
  {
    path: 'convocatorias/create',
    name: 'convocatoria-create',
    component: () => import('pages/convocatorias/Create.vue'),
    meta: { title: 'Crear Convocatoria', roles: ['admin', 'gerente'] }
  },
  {
    path: 'convocatorias/:id',
    name: 'convocatoria-show',
    component: () => import('pages/convocatorias/Show.vue'),
    meta: { title: 'Detalles de Convocatoria' }
  },
  {
    path: 'convocatorias/:id/edit',
    name: 'convocatoria-edit',
    component: () => import('pages/convocatorias/Edit.vue'),
    meta: { title: 'Editar Convocatoria', roles: ['admin', 'gerente'] }
  }
]
