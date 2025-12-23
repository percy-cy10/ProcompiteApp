export const CONVOCATORIA_VALIDATORS = {
  titulo: (titulo) => {
    if (!titulo) throw new Error('El título es requerido')
    if (titulo.trim().length < 5) throw new Error('El título debe tener al menos 5 caracteres')
    if (titulo.trim().length > 255) throw new Error('El título no puede exceder 255 caracteres')
    return true
  },

  descripcion: (descripcion) => {
    if (!descripcion) throw new Error('La descripción es requerida')
    if (descripcion.trim().length < 10) throw new Error('La descripción debe tener al menos 10 caracteres')
    if (descripcion.trim().length > 5000) throw new Error('La descripción no puede exceder 5000 caracteres')
    return true
  },

  fechas: (fechaInicio, fechaFin) => {
    if (!fechaInicio) throw new Error('La fecha de inicio es requerida')
    if (!fechaFin) throw new Error('La fecha de fin es requerida')

    const inicio = new Date(fechaInicio)
    const fin = new Date(fechaFin)
    const ahora = new Date()

    if (inicio < ahora) throw new Error('La fecha de inicio no puede ser anterior a hoy')
    if (fin <= inicio) throw new Error('La fecha de fin debe ser posterior a la fecha de inicio')

    return true
  },

  presupuesto: (presupuesto) => {
    if (!presupuesto) throw new Error('El presupuesto es requerido')
    if (presupuesto <= 0) throw new Error('El presupuesto debe ser mayor a 0')
    if (presupuesto > 999999999) throw new Error('El presupuesto no puede exceder 999999999')
    return true
  }
}

export const createConvocatoriaSchema = {
  titulo: CONVOCATORIA_VALIDATORS.titulo,
  descripcion: CONVOCATORIA_VALIDATORS.descripcion,
  presupuesto: CONVOCATORIA_VALIDATORS.presupuesto
}
