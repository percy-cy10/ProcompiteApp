// import { defineStore } from 'pinia'
// import { api } from 'boot/axios'

// export const useAuthStore = defineStore('auth', {
//   id: 'auth',
//   state: () => ({
//     user: null,
//     token: localStorage.getItem('auth_token') || null, // ← Recuperar del localStorage
//     loading: false,
//     isAuthenticated: !!localStorage.getItem('auth_token') // ← Recuperar estado
//   }),

//   getters: {
//     getUser: (state) => state.user,
//     getToken: (state) => state.token,
//     isLoading: (state) => state.loading,
//     isAdmin: (state) => state.user?.role === 'admin',
//     isEvaluador: (state) => state.user?.role === 'evaluador',
//     isAEO: (state) => state.user?.role === 'aeo'
//   },

//   actions: {
//     async login(credentials) {
//       this.loading = true
//       try {
//         // Change /login to /auth/login if that's your backend endpoint
//         const response = await api.post('/auth/login', credentials)
//         if (response.data.success) {
//           const { token, user } = response.data

//           localStorage.setItem('auth_token', token)

//           this.token = token
//           this.user = user
//           this.isAuthenticated = true

//           api.defaults.headers.common['Authorization'] = `Bearer ${token}`

//           return { success: true, user }
//         } else {
//           throw new Error(response.data.message || 'Error en autenticación')
//         }
//       } catch (error) {
//         console.error('Error en login:', error)
//         this.clearAuth()
//         throw error
//       } finally {
//         this.loading = false
//       }
//     },

//     async logout() {
//       try {
//         if (this.token) {
//           await api.post('/auth/logout', null, {
//             headers: { 'Authorization': `Bearer ${this.token}` }
//           }).catch(console.warn)
//         }
//       } finally {
//         this.clearAuth()
//       }
//     },

//     clearAuth() {
//       this.user = null
//       this.token = null
//       this.isAuthenticated = false
//       localStorage.removeItem('auth_token') // ← Limpiar localStorage
//       delete api.defaults.headers.common['Authorization']
//     },

//     async checkAuth() {
//       if (!this.token) {
//         this.clearAuth()
//         return false
//       }

//       try {
//         const response = await api.get('/me', {
//           headers: { 'Authorization': `Bearer ${this.token}` }
//         })

//         if (response.data.success) {
//           this.user = response.data.user
//           this.isAuthenticated = true
//           return true
//         } else {
//           this.clearAuth()
//           return false
//         }
//       } catch (error) {
//         console.error('Error verificando autenticación:', error)
//         this.clearAuth()
//         return false
//       }
//     },

//     hasPermission(permission) {
//       if (!this.user) return false
//       if (this.isAdmin) return true
//       return (this.user.permissions || []).includes(permission)
//     }
//   }
// })

import { defineStore } from 'pinia'
import { api } from 'boot/axios'

export const useAuthStore = defineStore('auth', {
  id: 'auth',
  state: () => ({
    user: null,
    token: localStorage.getItem('auth_token') || null,
    loading: false,
    isAuthenticated: !!localStorage.getItem('auth_token')
  }),

  getters: {
    getUser: (state) => state.user,
    getToken: (state) => state.token,
    isLoading: (state) => state.loading,
    isAdmin: (state) => state.user?.role === 'admin',
    isEvaluador: (state) => state.user?.role === 'evaluador',
    isAEO: (state) => state.user?.role === 'aeo'
  },

  actions: {
    async login(credentials) {
      this.loading = true
      try {
        // Change /login to /auth/login if that's your backend endpoint
        const response = await api.post('/auth/login', credentials)
        if (response.data.success) {
          const { token, user } = response.data

          localStorage.setItem('auth_token', token)

          this.token = token
          this.user = user
          this.isAuthenticated = true

          api.defaults.headers.common['Authorization'] = `Bearer ${token}`

          return { success: true, user }
        } else {
          throw new Error(response.data.message || 'Error en autenticación')
        }
      } catch (error) {
        console.error('Error en login:', error)
        this.clearAuth()
        throw error
      } finally {
        this.loading = false
      }
    },

        async logout() {
      try {
        if (this.token) {
          await api.post('/auth/logout', null, {
            headers: { 'Authorization': `Bearer ${this.token}` }
          }).catch(console.warn)
        }
      } finally {
        this.clearAuth()
      }
    },

    clearAuth() {
      this.user = null
      this.token = null
      this.isAuthenticated = false
      localStorage.removeItem('auth_token') // ← Limpiar localStorage
      delete api.defaults.headers.common['Authorization']
    },

    async checkAuth() {
      if (!this.token) {
        this.clearAuth()
        return false
      }

      try {
        const response = await api.get('/me', {
          headers: { 'Authorization': `Bearer ${this.token}` }
        })

        if (response.data.success) {
          this.user = response.data.user
          this.isAuthenticated = true
          return true
        } else {
          this.clearAuth()
          return false
        }
      } catch (error) {
        console.error('Error verificando autenticación:', error)
        this.clearAuth()
        return false
      }
    },

    hasPermission(permission) {
      if (!this.user) return false
      if (this.isAdmin) return true
      return (this.user.permissions || []).includes(permission)
    }
  }
})
