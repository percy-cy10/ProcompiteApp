export default [
  {
    path: 'evaluaciones',
    name: 'evaluaciones',
    component: () => import('src/pages/evaluaciones/EvaluacionesIndex.vue'),
    meta: { title: 'Evaluaciones', roles: ['admin', 'evaluador'] }
  }
]
