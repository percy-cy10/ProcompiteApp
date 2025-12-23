export default [
  {
    path: 'aeos',
    name: 'aeos',
    component: () => import('pages/aeos/Index.vue'),
    meta: { title: 'Agencias' }
  },
  {
    path: 'aeos/create',
    name: 'aeo-create',
    component: () => import('pages/aeos/Create.vue'),
    meta: { title: 'Crear AEO', roles: ['admin'] }
  },
  {
    path: 'aeos/:id',
    name: 'aeo-show',
    component: () => import('pages/aeos/Show.vue'),
    meta: { title: 'Detalles de AEO' }
  },
  {
    path: 'aeos/:id/edit',
    name: 'aeo-edit',
    component: () => import('pages/aeos/Edit.vue'),
    meta: { title: 'Editar AEO', roles: ['admin'] }
  }
]
