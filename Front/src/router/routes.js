const routes = [
  // Login (pública, sin layout)
  {
    path: '/login',
    component: () => import('pages/PaginaLogin.vue'),
    meta: { public: true },
  },

  // App (protegida, con layout)
  {
    path: '/',
    component: () => import('layouts/LayoutPrincipal.vue'),
    children: [
      { path: '',              component: () => import('pages/PaginaInicio.vue') },
      { path: 'students',     component: () => import('pages/PaginaEstudiantes.vue') },
      { path: 'students/:id', component: () => import('pages/PaginaDetalleEstudiante.vue') },
      { path: 'teachers',     component: () => import('pages/PanelDocentes.vue') },
      { path: 'courses',      component: () => import('pages/PaginaCursos.vue') },
      { path: 'grades',       component: () => import('pages/PaginaCalificaciones.vue') },
      { path: 'attendance',   component: () => import('pages/PaginaAsistencia.vue') },
      { path: 'schedule',     component: () => import('pages/PaginaHorario.vue') },
      { path: 'library',      component: () => import('pages/PaginaBiblioteca.vue') },
      { path: 'reports',      component: () => import('pages/PaginaReportes.vue') },
      { path: 'events',       component: () => import('pages/PaginaEventos.vue') },
      { path: 'settings',     component: () => import('pages/PaginaConfiguracion.vue') },
      { path: 'profile',      component: () => import('pages/PaginaPerfil.vue') },
    ],
  },

  {
    path: '/:catchAll(.*)*',
    component: () => import('pages/PaginaError404.vue'),
    meta: { public: true },
  },
]

export default routes
