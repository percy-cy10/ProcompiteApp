import { useNotification } from 'src/utils/plugins/notifications.plugin'

export const setupErrorInterceptor = (axiosInstance) => {
  axiosInstance.interceptors.response.use(
    (response) => response,
    (error) => {
      const { notify } = useNotification()

      if (error.response) {
        const { status, data } = error.response

        switch (status) {
          case 400:
            notify({
              type: 'negative',
              message: data.message || 'Solicitud inválida'
            })
            break
          case 403:
            notify({
              type: 'negative',
              message: 'No tienes permiso para realizar esta acción'
            })
            break
          case 404:
            notify({
              type: 'warning',
              message: 'Recurso no encontrado'
            })
            break
          case 500:
            notify({
              type: 'negative',
              message: 'Error del servidor'
            })
            break
          default:
            notify({
              type: 'negative',
              message: data.message || 'Error en la solicitud'
            })
        }
      } else if (error.request) {
        notify({
          type: 'negative',
          message: 'Error de conexión'
        })
      }

      return Promise.reject(error)
    }
  )
}
