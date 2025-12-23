export const fileHelper = {
  /**
   * Valida el tipo de archivo
   * @param {File} file - Archivo a validar
   * @param {Array<string>} allowedTypes - Tipos permitidos
   * @returns {boolean}
   */
  isValidType: (file, allowedTypes = ['pdf', 'doc', 'docx', 'xls', 'xlsx']) => {
    const extension = file.name.split('.').pop().toLowerCase()
    return allowedTypes.includes(extension)
  },

  /**
   * Valida el tamaño del archivo
   * @param {File} file - Archivo a validar
   * @param {number} maxSizeInMB - Tamaño máximo en MB
   * @returns {boolean}
   */
  isValidSize: (file, maxSizeInMB = 10) => {
    const maxBytes = maxSizeInMB * 1024 * 1024
    return file.size <= maxBytes
  },

  /**
   * Obtiene el tamaño del archivo en formato legible
   * @param {number} bytes - Tamaño en bytes
   * @returns {string}
   */
  getReadableSize: (bytes) => {
    if (bytes === 0) return '0 Bytes'
    const k = 1024
    const sizes = ['Bytes', 'KB', 'MB', 'GB']
    const i = Math.floor(Math.log(bytes) / Math.log(k))
    return Math.round((bytes / Math.pow(k, i)) * 100) / 100 + ' ' + sizes[i]
  },

  /**
   * Descarga un archivo
   * @param {string} url - URL del archivo
   * @param {string} filename - Nombre del archivo
   */
  downloadFile: (url, filename) => {
    const link = document.createElement('a')
    link.href = url
    link.download = filename
    document.body.appendChild(link)
    link.click()
    document.body.removeChild(link)
  },

  /**
   * Lee un archivo como texto
   * @param {File} file - Archivo a leer
   * @returns {Promise<string>}
   */
  readAsText: (file) => {
    return new Promise((resolve, reject) => {
      const reader = new FileReader()
      reader.onload = (e) => resolve(e.target.result)
      reader.onerror = reject
      reader.readAsText(file)
    })
  },

  /**
   * Lee un archivo como Data URL
   * @param {File} file - Archivo a leer
   * @returns {Promise<string>}
   */
  readAsDataURL: (file) => {
    return new Promise((resolve, reject) => {
      const reader = new FileReader()
      reader.onload = (e) => resolve(e.target.result)
      reader.onerror = reject
      reader.readAsDataURL(file)
    })
  },

  /**
   * Obtiene la extensión del archivo
   * @param {string} filename - Nombre del archivo
   * @returns {string}
   */
  getExtension: (filename) => {
    return filename.slice((filename.lastIndexOf('.') - 1 >>> 0) + 2).toLowerCase()
  },

  /**
   * Valida múltiples archivos
   * @param {FileList|Array} files - Archivos a validar
   * @param {Object} options - Opciones de validación
   * @returns {Object}
   */
  validateFiles: (files, options = {}) => {
    const {
      maxFiles = 5,
      maxSizeInMB = 10,
      allowedTypes = ['pdf', 'doc', 'docx', 'xls', 'xlsx']
    } = options

    const errors = []
    const validFiles = []

    if (files.length > maxFiles) {
      errors.push(`No puedes subir más de ${maxFiles} archivos`)
    }

    Array.from(files).forEach((file, index) => {
      if (!fileHelper.isValidType(file, allowedTypes)) {
        errors.push(`Archivo ${index + 1}: Tipo de archivo no permitido`)
      }

      if (!fileHelper.isValidSize(file, maxSizeInMB)) {
        errors.push(`Archivo ${index + 1}: Archivo muy grande`)
      }

      if (errors.length === 0) {
        validFiles.push(file)
      }
    })

    return {
      isValid: errors.length === 0,
      errors,
      validFiles
    }
  }
}
