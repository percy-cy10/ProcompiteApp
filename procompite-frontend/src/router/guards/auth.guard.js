import { useAuthStore } from 'src/stores/auth.store'

export const authGuard = (to, from, next) => {
  const authStore = useAuthStore()

  // Rutas públicas que NO requieren autenticación
  const publicRoutes = ['home', 'login', 'register', 'forgot-password', 'reset-password', 'not-found']

  // Si la ruta es pública, SIEMPRE permitir acceso
  if (publicRoutes.includes(to.name)) {
    next()
    return
  }

  // Si la ruta NO es pública y NO está autenticado, redirigir a login
  if (!authStore.isAuthenticated && to.meta.requiresAuth) {
    console.warn(`Acceso denegado a ${to.name}. Redirigiendo a login...`)
    next({ name: 'login' })
    return
  }

  // Si está autenticado y trata de ir a login/register, redirigir al dashboard
  if (authStore.isAuthenticated && (to.name === 'login' || to.name === 'register')) {
    next({ name: 'dashboard' })
    return
  }

  next()
}
