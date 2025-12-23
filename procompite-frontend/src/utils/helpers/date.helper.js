import { date } from 'quasar'

export const dateHelper = {
  /**
   * Formatea una fecha a string
   * @param {Date|string} dateValue - La fecha a formatear
   * @param {string} format - Formato deseado
   * @returns {string}
   */
  formatDate: (dateValue, format = 'DD/MM/YYYY') => {
    if (!dateValue) return ''
    return date.formatDate(new Date(dateValue), format)
  },

  /**
   * Formatea una fecha y hora
   * @param {Date|string} dateValue - La fecha a formatear
   * @param {string} format - Formato deseado
   * @returns {string}
   */
  formatDateTime: (dateValue, format = 'DD/MM/YYYY HH:mm:ss') => {
    if (!dateValue) return ''
    return date.formatDate(new Date(dateValue), format)
  },

  /**
   * Obtiene la diferencia en días entre dos fechas
   * @param {Date|string} date1 - Primera fecha
   * @param {Date|string} date2 - Segunda fecha
   * @returns {number}
   */
  getDaysDifference: (date1, date2) => {
    const d1 = new Date(date1)
    const d2 = new Date(date2)
    const diffTime = Math.abs(d2 - d1)
    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24))
    return diffDays
  },

  /**
   * Verifica si una fecha es hoy
   * @param {Date|string} dateValue - Fecha a verificar
   * @returns {boolean}
   */
  isToday: (dateValue) => {
    const today = new Date()
    const checkDate = new Date(dateValue)
    return checkDate.toDateString() === today.toDateString()
  },

  /**
   * Verifica si una fecha es mañana
   * @param {Date|string} dateValue - Fecha a verificar
   * @returns {boolean}
   */
  isTomorrow: (dateValue) => {
    const tomorrow = new Date()
    tomorrow.setDate(tomorrow.getDate() + 1)
    const checkDate = new Date(dateValue)
    return checkDate.toDateString() === tomorrow.toDateString()
  },

  /**
   * Verifica si una fecha ya pasó
   * @param {Date|string} dateValue - Fecha a verificar
   * @returns {boolean}
   */
  isPast: (dateValue) => {
    return new Date(dateValue) < new Date()
  },

  /**
   * Verifica si una fecha es futura
   * @param {Date|string} dateValue - Fecha a verificar
   * @returns {boolean}
   */
  isFuture: (dateValue) => {
    return new Date(dateValue) > new Date()
  },

  /**
   * Agrega días a una fecha
   * @param {Date|string} dateValue - Fecha inicial
   * @param {number} days - Número de días a agregar
   * @returns {Date}
   */
  addDays: (dateValue, days) => {
    const result = new Date(dateValue)
    result.setDate(result.getDate() + days)
    return result
  },

  /**
   * Resta días a una fecha
   * @param {Date|string} dateValue - Fecha inicial
   * @param {number} days - Número de días a restar
   * @returns {Date}
   */
  subtractDays: (dateValue, days) => {
    return dateHelper.addDays(dateValue, -days)
  },

  /**
   * Obtiene el inicio del día
   * @param {Date|string} dateValue - Fecha
   * @returns {Date}
   */
  getStartOfDay: (dateValue) => {
    const result = new Date(dateValue)
    result.setHours(0, 0, 0, 0)
    return result
  },

  /**
   * Obtiene el final del día
   * @param {Date|string} dateValue - Fecha
   * @returns {Date}
   */
  getEndOfDay: (dateValue) => {
    const result = new Date(dateValue)
    result.setHours(23, 59, 59, 999)
    return result
  },

  /**
   * Convierte fecha a formato ISO
   * @param {Date|string} dateValue - Fecha
   * @returns {string}
   */
  toISO: (dateValue) => {
    return new Date(dateValue).toISOString()
  }
}
