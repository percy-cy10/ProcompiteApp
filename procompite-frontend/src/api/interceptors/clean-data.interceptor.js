// // src/api/interceptors/clean-data.interceptor.js
// // import { axiosInstance } from '../clients/axios.client'

// // Función para limpiar objetos reactivos
// const cleanObject = (obj) => {
//   if (!obj || typeof obj !== 'object') return obj

//   // Si es una referencia Vue
//   if (obj && obj.__v_isRef) {
//     return cleanObject(obj.value)
//   }

//   // Si es Proxy de Vue
//   if (obj && obj.__v_raw) {
//     return cleanObject(obj.__v_raw)
//   }

//   // Si es array
//   if (Array.isArray(obj)) {
//     return obj.map(item => cleanObject(item))
//   }

//   // Si es objeto Date, RegExp, etc.
//   if (obj instanceof Date || obj instanceof RegExp) {
//     return obj
//   }

//   // Si es objeto simple
//   const clean = {}
//   for (const key in obj) {
//     // Saltar propiedades internas de Vue
//     if (key.startsWith('__v_') ||
//         key === 'deps' ||
//         key === 'sub' ||
//         key === 'effects' ||
//         key === 'dep' ||
//         key === 'target') {
//       continue
//     }

//     const value = obj[key]
//     if (value && typeof value === 'object') {
//       clean[key] = cleanObject(value)
//     } else {
//       clean[key] = value
//     }
//   }
//   return clean
// }

// // Interceptor para limpiar datos antes de enviar
// axiosInstance.interceptors.request.use(
//   (config) => {
//     // Solo limpiar datos en POST, PUT, PATCH
//     if (config.data && ['post', 'put', 'patch'].includes(config.method?.toLowerCase())) {
//       config.data = cleanObject(config.data)
//     }
//     return config
//   },
//   (error) => Promise.reject(error)
// )

// export { cleanObject }
