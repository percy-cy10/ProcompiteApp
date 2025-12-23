const routes = [
  // Ruta raíz - IndexPage como página principal pública
  {
    path: '/',
    component: () => import('layouts/AuthLayout.vue'),
    meta: { requiresAuth: false },
    children: [
      {
        path: '',
        name: 'home',
        component: () => import('pages/IndexPage.vue'),
        meta: { title: 'Inicio - PROCOMPITE', requiresAuth: false }
      },
      {
        path: 'login',
        name: 'login',
        component: () => import('pages/LoginPage.vue'),
        meta: { title: 'Iniciar Sesión', requiresAuth: false }
      },
      {
        path: 'register',
        name: 'register',
        component: () => import('pages/RegisterPage.vue'),
        meta: { title: 'Registrarse', requiresAuth: false }
      },
      {
        path: 'forgot-password',
        name: 'forgot-password',
        component: () => import('pages/ForgotPasswordPage.vue'),
        meta: { title: 'Recuperar Contraseña', requiresAuth: false }
      },
      {
        path: 'reset-password/:token',
        name: 'reset-password',
        component: () => import('pages/ResetPasswordPage.vue'),
        meta: { title: 'Restablecer Contraseña', requiresAuth: false }
      }
    ]
  },

  // Rutas protegidas (Dashboard)
  {
    path: '/dashboard',
    component: () => import('layouts/MainLayout.vue'),
    meta: { requiresAuth: true },
    children: [
      {
        path: '',
        name: 'dashboard',
        component: () => import('pages/DashboardPage.vue'),
        meta: { title: 'Dashboard', requiresAuth: true }
      },
      {
        path: 'profile',
        name: 'profile',
        component: () => import('pages/ProfilePage.vue'),
        meta: { title: 'Mi Perfil', requiresAuth: true }
      },

      // Convocatorias
      {
        path: 'convocatorias',
        name: 'convocatorias.index',
        component: () => import('pages/convocatorias/ConvocatoriasPage.vue'),
        meta: { title: 'Convocatorias', requiresAuth: true }
      },
      {
        path: 'convocatorias/nueva',
        name: 'convocatorias.create',
        component: () => import('pages/convocatorias/ConvocatoriaFormPage.vue'),
        meta: { title: 'Nueva Convocatoria', requiresAuth: true, requiresPermission: 'convocatorias.create' }
      },
      {
        path: 'convocatorias/calendario',
        name: 'convocatorias.calendario',
        component: () => import('pages/convocatorias/ConvocatoriaCalendarPage.vue'),
        meta: { title: 'Calendario de Convocatorias', requiresAuth: true }
      },
      {
        path: 'convocatorias/:id',
        name: 'convocatorias.show',
        component: () => import('pages/convocatorias/ConvocatoriaDetailPage.vue'),
        meta: { title: 'Detalle Convocatoria', requiresAuth: true }
      },
      {
        path: 'convocatorias/:id/editar',
        name: 'convocatorias.edit',
        component: () => import('pages/convocatorias/ConvocatoriaFormPage.vue'),
        meta: { title: 'Editar Convocatoria', requiresAuth: true, requiresPermission: 'convocatorias.edit' }
      },
      {
        path: 'convocatorias/:id/publicar',
        name: 'convocatorias.publish',
        component: () => import('pages/convocatorias/ConvocatoriaPublishPage.vue'),
        meta: { title: 'Publicar Convocatoria', requiresAuth: true }
      },

      // Comunicados
      {
        path: 'comunicados',
        name: 'comunicados.index',
        component: () => import('pages/comunicados/ComunicadosPage.vue'),
        meta: { title: 'Comunicados', requiresAuth: true }
      },
      {
        path: 'comunicados/nuevo',
        name: 'comunicados.create',
        component: () => import('pages/comunicados/ComunicadoFormPage.vue'),
        meta: { title: 'Nuevo Comunicado', requiresAuth: true }
      },
      {
        path: 'comunicados/:id',
        name: 'comunicados.show',
        component: () => import('pages/comunicados/ComunicadoDetailPage.vue'),
        meta: { title: 'Detalle Comunicado', requiresAuth: true }
      },
      {
        path: 'comunicados/:id/editar',
        name: 'comunicados.edit',
        component: () => import('pages/comunicados/ComunicadoFormPage.vue'),
        meta: { title: 'Editar Comunicado', requiresAuth: true }
      },
      {
        path: 'comunicados/:id/publicar',
        name: 'comunicados.publish',
        component: () => import('pages/comunicados/ComunicadoPublishPage.vue'),
        meta: { title: 'Publicar Comunicado', requiresAuth: true }
      },

      // Resultados
      {
        path: 'resultados',
        name: 'resultados.index',
        component: () => import('pages/resultados/ResultadosPage.vue'),
        meta: { title: 'Resultados', requiresAuth: true }
      },
      {
        path: 'resultados/nuevo',
        name: 'resultados.create',
        component: () => import('pages/resultados/ResultadoFormPage.vue'),
        meta: { title: 'Nuevo Resultado', requiresAuth: true }
      },
      {
        path: 'resultados/ranking',
        name: 'resultados.ranking',
        component: () => import('pages/resultados/ResultadosRankingPage.vue'),
        meta: { title: 'Ranking de Resultados', requiresAuth: true }
      },
      {
        path: 'resultados/exportar',
        name: 'resultados.exportar',
        component: () => import('pages/resultados/ResultadosExportarPage.vue'),
        meta: { title: 'Exportar Resultados', requiresAuth: true }
      },
      {
        path: 'resultados/:id',
        name: 'resultados.show',
        component: () => import('pages/resultados/ResultadoDetailPage.vue'),
        meta: { title: 'Detalle Resultado', requiresAuth: true }
      },
      {
        path: 'resultados/:id/editar',
        name: 'resultados.edit',
        component: () => import('pages/resultados/ResultadoFormPage.vue'),
        meta: { title: 'Editar Resultado', requiresAuth: true }
      },

      // AEO
      {
        path: 'aeo',
        name: 'aeo.index',
        component: () => import('pages/aeo/AEOPage.vue'),
        meta: { title: 'AEOs', requiresAuth: true }
      },
      {
        path: 'aeo/nuevo',
        name: 'aeo.create',
        component: () => import('pages/aeo/AEOFormPage.vue'),
        meta: { title: 'Nuevo AEO', requiresAuth: true }
      },
      {
        path: 'aeo/asignacion',
        name: 'aeo.asignacion',
        component: () => import('pages/aeo/AEOAsignacionPage.vue'),
        meta: { title: 'Asignación de AEOs', requiresAuth: true }
      },
      {
        path: 'aeo/:id',
        name: 'aeo.show',
        component: () => import('pages/aeo/AEODetailPage.vue'),
        meta: { title: 'Detalle AEO', requiresAuth: true }
      },
      {
        path: 'aeo/:id/editar',
        name: 'aeo.edit',
        component: () => import('pages/aeo/AEOFormPage.vue'),
        meta: { title: 'Editar AEO', requiresAuth: true }
      },

      // Evaluaciones
      {
        path: 'evaluaciones',
        name: 'evaluaciones.index',
        component: () => import('pages/evaluaciones/EvaluacionesPage.vue'),
        meta: { title: 'Evaluaciones', requiresAuth: true }
      },
      {
        path: 'evaluaciones/nueva',
        name: 'evaluaciones.create',
        component: () => import('pages/evaluaciones/EvaluacionFormPage.vue'),
        meta: { title: 'Nueva Evaluación', requiresAuth: true }
      },
      {
        path: 'evaluaciones/asignadas',
        name: 'evaluaciones.asignadas',
        component: () => import('pages/evaluaciones/EvaluacionesAsignadasPage.vue'),
        meta: { title: 'Evaluaciones Asignadas', requiresAuth: true }
      },
      {
        path: 'evaluaciones/:id',
        name: 'evaluaciones.show',
        component: () => import('pages/evaluaciones/EvaluacionDetailPage.vue'),
        meta: { title: 'Detalle Evaluación', requiresAuth: true }
      },
      {
        path: 'evaluaciones/:id/editar',
        name: 'evaluaciones.edit',
        component: () => import('pages/evaluaciones/EvaluacionFormPage.vue'),
        meta: { title: 'Editar Evaluación', requiresAuth: true }
      },

      // Planes de Negocio
      {
        path: 'planes',
        name: 'planes.index',
        component: () => import('pages/planes/PlanesNegocioPage.vue'),
        meta: { title: 'Planes de Negocio', requiresAuth: true }
      },
      {
        path: 'planes/mis-planes',
        name: 'planes.mios',
        component: () => import('pages/planes/MisPlanesPage.vue'),
        meta: { title: 'Mis Planes', requiresAuth: true }
      },
      {
        path: 'planes/evaluar',
        name: 'planes.evaluar',
        component: () => import('pages/planes/PlanesEvaluarPage.vue'),
        meta: { title: 'Planes a Evaluar', requiresAuth: true }
      },
      {
        path: 'planes/:id',
        name: 'planes.show',
        component: () => import('pages/planes/PlanNegocioDetailPage.vue'),
        meta: { title: 'Detalle Plan', requiresAuth: true }
      },
      {
        path: 'planes/:id/editar',
        name: 'planes.edit',
        component: () => import('pages/planes/PlanNegocioFormPage.vue'),
        meta: { title: 'Editar Plan', requiresAuth: true }
      },

      // Reportes
      {
        path: 'reportes',
        name: 'reportes.index',
        component: () => import('pages/reportes/ReportesPage.vue'),
        meta: { title: 'Reportes', requiresAuth: true }
      },
      {
        path: 'reportes/estadisticas',
        name: 'reportes.estadisticas',
        component: () => import('pages/reportes/ReporteEstadisticasPage.vue'),
        meta: { title: 'Estadísticas', requiresAuth: true }
      },
      {
        path: 'reportes/analitica',
        name: 'reportes.analitica',
        component: () => import('pages/reportes/ReporteAnaliticaPage.vue'),
        meta: { title: 'Analítica', requiresAuth: true }
      },
      {
        path: 'reportes/personalizado',
        name: 'reportes.personalizado',
        component: () => import('pages/reportes/ReportePersonalizadoPage.vue'),
        meta: { title: 'Reporte Personalizado', requiresAuth: true }
      },

      // Configuraciones
      {
        path: 'configuraciones/usuarios',
        name: 'configuracion.usuarios',
        component: () => import('pages/configuraciones/UsuariosPage.vue'),
        meta: { title: 'Usuarios', requiresAuth: true, requiresPermission: 'users.view' }
      },
      {
        path: 'configuraciones/usuarios/nuevo',
        name: 'configuracion.usuarios.create',
        component: () => import('pages/configuraciones/UsuarioFormPage.vue'),
        meta: { title: 'Nuevo Usuario', requiresAuth: true, requiresPermission: 'users.create' }
      },
      {
        path: 'configuraciones/usuarios/:id/editar',
        name: 'configuracion.usuarios.edit',
        component: () => import('pages/configuraciones/UsuarioFormPage.vue'),
        meta: { title: 'Editar Usuario', requiresAuth: true, requiresPermission: 'users.edit' }
      },
      {
        path: 'configuraciones/roles',
        name: 'configuracion.roles',
        component: () => import('pages/configuraciones/RolesPage.vue'),
        meta: { title: 'Roles y Permisos', requiresAuth: true, requiresPermission: 'roles.view' }
      },
      {
        path: 'configuraciones/roles/nuevo',
        name: 'configuracion.roles.create',
        component: () => import('pages/configuraciones/RolFormPage.vue'),
        meta: { title: 'Nuevo Rol', requiresAuth: true, requiresPermission: 'roles.create' }
      },
      {
        path: 'configuraciones/sistema',
        name: 'configuracion.sistema',
        component: () => import('pages/configuraciones/SistemaPage.vue'),
        meta: { title: 'Configuración del Sistema', requiresAuth: true, requiresPermission: 'config.view' }
      },
      {
        path: 'configuraciones/parametros',
        name: 'configuracion.parametros',
        component: () => import('pages/configuraciones/ParametrosPage.vue'),
        meta: { title: 'Parámetros del Sistema', requiresAuth: true }
      },
      {
        path: 'configuraciones/auditoria',
        name: 'configuracion.auditoria',
        component: () => import('pages/configuraciones/AuditoriaPage.vue'),
        meta: { title: 'Auditoría', requiresAuth: true }
      },
      {
        path: 'configuraciones/ubigeo',
        name: 'configuracion.ubigeo',
        component: () => import('pages/ubigeo/UbigeoPage.vue'),
        meta: { title: 'Ubigeo', requiresAuth: true }
      },
      {
        path: 'configuraciones/ubigeo/importar',
        name: 'configuracion.ubigeo.import',
        component: () => import('pages/ubigeo/UbigeoImportPage.vue'),
        meta: { title: 'Importar Ubigeo', requiresAuth: true }
      }
    ]
  },

  // Página 404
  {
    path: '/:catchAll(.*)*',
    name: 'not-found',
    component: () => import('pages/ErrorNotFound.vue'),
    meta: { title: 'Página no encontrada' }
  }
]

export default routes
