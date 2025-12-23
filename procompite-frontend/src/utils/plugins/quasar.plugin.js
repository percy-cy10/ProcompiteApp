import { useQuasar } from 'quasar'

export const useQPlugin = () => {
  const $q = useQuasar()

  const confirm = (title, message, options = {}) => {
    return new Promise((resolve) => {
      $q.dialog({
        title,
        message,
        cancel: true,
        persistent: true,
        ...options
      }).onOk(() => resolve(true))
        .onCancel(() => resolve(false))
    })
  }

  const alert = (title, message, options = {}) => {
    return new Promise((resolve) => {
      $q.dialog({
        title,
        message,
        ok: 'Aceptar',
        ...options
      }).onOk(() => resolve(true))
    })
  }

  const prompt = (title, message, options = {}) => {
    return new Promise((resolve) => {
      $q.dialog({
        title,
        message,
        prompt: {
          model: '',
          type: 'text',
          ...options.prompt
        },
        cancel: true,
        persistent: true
      }).onOk((data) => resolve(data))
        .onCancel(() => resolve(null))
    })
  }

  const loading = (show = true, message = 'Cargando...') => {
    $q.loading.show({
      delay: 400,
      message,
      boxClass: 'bg-grey-2 text-grey-9',
      spinnerColor: 'grey-9'
    })

    if (!show) {
      $q.loading.hide()
    }
  }

  const hideLoading = () => {
    $q.loading.hide()
  }

  const fullscreen = (toggle = true) => {
    if (toggle) {
      $q.fullscreenRequest()
    } else {
      $q.fullscreenExit()
    }
  }

  return {
    $q,
    confirm,
    alert,
    prompt,
    loading,
    hideLoading,
    fullscreen
  }
}
