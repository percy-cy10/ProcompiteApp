export const AEO_VALIDATORS = {
  nombre: (nombre) => {
    if (!nombre) throw new Error('El nombre es requerido')
    if (nombre.trim().length < 3) throw new Error('El nombre debe tener al menos 3 caracteres')
    if (nombre.trim().length > 255) throw new Error('El nombre no puede exceder 255 caracteres')
    return true
  },

  ruc: (ruc) => {
    if (!ruc) throw new Error('El RUC es requerido')
    const rucRegex = /^\d{10,11}$/
    if (!rucRegex.test(ruc.replace(/-/g, ''))) throw new Error('El RUC debe tener 10 u 11 dígitos')
    return true
  },

  email: (email) => {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/
    if (!email) throw new Error('El email es requerido')
    if (!emailRegex.test(email)) throw new Error('El email no es válido')
    return true
  },

  telefono: (telefono) => {
    if (!telefono) throw new Error('El teléfono es requerido')
    const telefonoRegex = /^\d{7,15}$/
    if (!telefonoRegex.test(telefono.replace(/-|\s/g, ''))) {
      throw new Error('El teléfono no es válido')
    }
    return true
  },

  direccion: (direccion) => {
    if (!direccion) throw new Error('La dirección es requerida')
    if (direccion.trim().length < 5) throw new Error('La dirección debe tener al menos 5 caracteres')
    if (direccion.trim().length > 255) throw new Error('La dirección no puede exceder 255 caracteres')
    return true
  },

  representante: (representante) => {
    if (!representante) throw new Error('El representante es requerido')
    if (representante.trim().length < 3) throw new Error('El representante debe tener al menos 3 caracteres')
    return true
  }
}

export const createAEOSchema = {
  nombre: AEO_VALIDATORS.nombre,
  ruc: AEO_VALIDATORS.ruc,
  email: AEO_VALIDATORS.email,
  telefono: AEO_VALIDATORS.telefono,
  direccion: AEO_VALIDATORS.direccion,
  representante: AEO_VALIDATORS.representante
}
