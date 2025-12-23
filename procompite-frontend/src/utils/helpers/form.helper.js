export const formHelper = {
  /**
   * Convierte un objeto FormData a objeto plano
   * @param {FormData} formData - FormData a convertir
   * @returns {Object}
   */
  formDataToObject: (formData) => {
    const obj = {}
    formData.forEach((value, key) => {
      if (obj[key]) {
        if (Array.isArray(obj[key])) {
          obj[key].push(value)
        } else {
          obj[key] = [obj[key], value]
        }
      } else {
        obj[key] = value
      }
    })
    return obj
  },

  /**
   * Convierte un objeto a FormData
   * @param {Object} obj - Objeto a convertir
   * @returns {FormData}
   */
  objectToFormData: (obj) => {
    const formData = new FormData()
    Object.keys(obj).forEach(key => {
      if (Array.isArray(obj[key])) {
        obj[key].forEach((value, index) => {
          formData.append(`${key}[${index}]`, value)
        })
      } else if (obj[key] instanceof File) {
        formData.append(key, obj[key])
      } else if (obj[key] !== null && obj[key] !== undefined && obj[key] !== '') {
        formData.append(key, obj[key])
      }
    })
    return formData
  },

  /**
   * Limpia un objeto removiendo valores vacíos
   * @param {Object} obj - Objeto a limpiar
   * @returns {Object}
   */
  cleanObject: (obj) => {
    return Object.keys(obj).reduce((acc, key) => {
      const value = obj[key]
      if (value !== null && value !== undefined && value !== '') {
        acc[key] = value
      }
      return acc
    }, {})
  },

  /**
   * Obtiene los errores de un objeto de errores
   * @param {Object} errors - Objeto de errores del servidor
   * @returns {Object}
   */
  parseErrors: (errors) => {
    if (Array.isArray(errors)) {
      return { general: errors }
    }
    return errors
  },

  /**
   * Crea un objeto de opciones para un select desde un array
   * @param {Array} items - Items del array
   * @param {string} labelKey - Clave del label
   * @param {string} valueKey - Clave del valor
   * @returns {Array}
   */
  createSelectOptions: (items, labelKey = 'label', valueKey = 'value') => {
    return items.map(item => ({
      label: item[labelKey],
      value: item[valueKey]
    }))
  },

  /**
   * Valida si un formulario tiene cambios
   * @param {Object} original - Objeto original
   * @param {Object} current - Objeto actual
   * @returns {boolean}
   */
  hasChanges: (original, current) => {
    return JSON.stringify(original) !== JSON.stringify(current)
  },

  /**
   * Obtiene solo los campos que han cambiado
   * @param {Object} original - Objeto original
   * @param {Object} current - Objeto actual
   * @returns {Object}
   */
  getChangedFields: (original, current) => {
    const changes = {}
    Object.keys(current).forEach(key => {
      if (JSON.stringify(original[key]) !== JSON.stringify(current[key])) {
        changes[key] = current[key]
      }
    })
    return changes
  }
}
