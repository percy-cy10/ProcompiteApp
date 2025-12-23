import { useQuasar } from 'quasar'
import { useUIStore } from 'src/stores'

export const useNotification = () => {
  const $q = useQuasar()
  const uiStore = useUIStore()

  const notify = (options = {}) => {
    const {
      type = 'info',
      message = '',
      caption = '',
      position = 'top-right',
      timeout = 3000,
      actions = []
    } = options

    $q.notify({
      type,
      message,
      caption,
      position,
      timeout,
      actions,
      classes: 'app-notification'
    })

    // También agregar a la UI store
    uiStore.addNotification({
      type,
      message,
      caption
    })
  }

  const success = (message, caption = '') => {
    notify({
      type: 'positive',
      message,
      caption
    })
  }

  const error = (message, caption = '') => {
    notify({
      type: 'negative',
      message,
      caption
    })
  }

  const warning = (message, caption = '') => {
    notify({
      type: 'warning',
      message,
      caption
    })
  }

  const info = (message, caption = '') => {
    notify({
      type: 'info',
      message,
      caption
    })
  }

  return {
    notify,
    success,
    error,
    warning,
    info
  }
}
