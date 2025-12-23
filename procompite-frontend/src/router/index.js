import { createRouter, createWebHistory } from 'vue-router'
import routes from './routes'
import { authGuard } from './guards/auth.guard'

const router = createRouter({
  history: createWebHistory(process.env.BASE_URL),
  routes
})

// Aplicar guard ANTES de que se renderice cualquier ruta
router.beforeEach((to, from, next) => {
  authGuard(to, from, next)
})

export default router
