import { useAuthStore } from 'src/stores'

export default (to, from, next) => {
  const authStore = useAuthStore()

  if (to.meta.roles && !to.meta.roles.includes(authStore.user?.role)) {
    return next({ name: 'dashboard' })
  }

  next()
}
