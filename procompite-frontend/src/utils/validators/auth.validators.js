export const AUTH_VALIDATORS = {
  email: (email) => {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/
    if (!email) throw new Error('El email es requerido')
    if (!emailRegex.test(email)) throw new Error('El email no es válido')
    return true
  },

  password: (password) => {
    if (!password) throw new Error('La contraseña es requerida')
    if (password.length < 8) throw new Error('La contraseña debe tener al menos 8 caracteres')
    if (!/[A-Z]/.test(password)) throw new Error('La contraseña debe contener al menos una mayúscula')
    if (!/[a-z]/.test(password)) throw new Error('La contraseña debe contener al menos una minúscula')
    if (!/[0-9]/.test(password)) throw new Error('La contraseña debe contener al menos un número')
    return true
  },

  nombre: (nombre) => {
    if (!nombre) throw new Error('El nombre es requerido')
    if (nombre.trim().length < 3) throw new Error('El nombre debe tener al menos 3 caracteres')
    if (nombre.trim().length > 100) throw new Error('El nombre no puede exceder 100 caracteres')
    return true
  },

  passwordConfirmation: (password, confirmation) => {
    if (password !== confirmation) throw new Error('Las contraseñas no coinciden')
    return true
  }
}

export const loginSchema = {
  email: AUTH_VALIDATORS.email,
  password: (password) => {
    if (!password) throw new Error('La contraseña es requerida')
    return true
  }
}

export const registerSchema = {
  nombre: AUTH_VALIDATORS.nombre,
  email: AUTH_VALIDATORS.email,
  password: AUTH_VALIDATORS.password,
  password_confirmation: (confirmation) => {
    if (!confirmation) throw new Error('La confirmación de contraseña es requerida')
    return true
  }
}
