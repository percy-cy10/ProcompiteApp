import { defineStore } from 'pinia'
import { ref, computed } from 'vue'

export const useUIStore = defineStore('ui', () => {
  const sidebarOpen = ref(true)
  const darkMode = ref(false)
  const language = ref(localStorage.getItem('language') || 'es')
  const notifications = ref([])
  const loading = ref(false)
  const dialogOpen = ref(false)
  const dialogConfig = ref({})

  const hasNotifications = computed(() => notifications.value.length > 0)
  const notificationCount = computed(() => notifications.value.length)

  const toggleSidebar = () => {
    sidebarOpen.value = !sidebarOpen.value
  }

  const setSidebarOpen = (value) => {
    sidebarOpen.value = value
  }

  const toggleDarkMode = () => {
    darkMode.value = !darkMode.value
    localStorage.setItem('dark_mode', darkMode.value)
  }

  const setDarkMode = (value) => {
    darkMode.value = value
    localStorage.setItem('dark_mode', value)
  }

  const setLanguage = (lang) => {
    language.value = lang
    localStorage.setItem('language', lang)
  }

  const addNotification = (notification) => {
    const id = Date.now()
    const notif = {
      id,
      type: 'info',
      duration: 3000,
      ...notification
    }
    notifications.value.push(notif)

    if (notif.duration) {
      setTimeout(() => {
        removeNotification(id)
      }, notif.duration)
    }

    return id
  }

  const removeNotification = (id) => {
    notifications.value = notifications.value.filter(n => n.id !== id)
  }

  const clearNotifications = () => {
    notifications.value = []
  }

  const setLoading = (value) => {
    loading.value = value
  }

  const openDialog = (config) => {
    dialogConfig.value = config
    dialogOpen.value = true
  }

  const closeDialog = () => {
    dialogOpen.value = false
    dialogConfig.value = {}
  }

  const resetUI = () => {
    sidebarOpen.value = true
    notifications.value = []
    dialogOpen.value = false
    loading.value = false
  }

  return {
    sidebarOpen,
    darkMode,
    language,
    notifications,
    loading,
    dialogOpen,
    dialogConfig,
    hasNotifications,
    notificationCount,
    toggleSidebar,
    setSidebarOpen,
    toggleDarkMode,
    setDarkMode,
    setLanguage,
    addNotification,
    removeNotification,
    clearNotifications,
    setLoading,
    openDialog,
    closeDialog,
    resetUI
  }
})
