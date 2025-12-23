// src/boot/auth.js
import { useAuthStore } from 'src/stores'

export default async () => {
  const authStore = useAuthStore()

  // Initialize auth on app start
  try {
    await authStore.initializeAuth()
  } catch (error) {
    console.error('Error initializing auth:', error)
  }
}
