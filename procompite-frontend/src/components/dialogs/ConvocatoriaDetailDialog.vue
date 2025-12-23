<template>
  <q-dialog :model-value="modelValue" @update:model-value="$emit('update:modelValue', $event)" maximized>
    <q-card v-if="convocatoria">
      <!-- Header -->
      <q-card-section class="bg-primary text-white">
        <div class="row items-center justify-between">
          <div class="col">
            <h1 class="text-h5 q-mb-none">{{ convocatoria.titulo }}</h1>
            <p class="text-caption q-mb-none">ID: {{ convocatoria.id }}</p>
          </div>
          <div class="col-auto">
            <q-btn icon="close" flat round dense v-close-popup />
          </div>
        </div>
      </q-card-section>

      <q-separator />

      <!-- Contenido -->
      <q-card-section class="q-pa-lg">
        <div class="row q-col-gutter-lg">
          <!-- Columna izquierda: Información principal -->
          <div class="col-12 col-md-8">
            <!-- Descripción -->
            <div class="q-mb-lg">
              <h3 class="text-h6 text-primary q-mb-md">Descripción</h3>
              <p class="text-body1">{{ convocatoria.descripcion }}</p>
            </div>

            <!-- Bases y Requisitos -->
            <div class="q-mb-lg">
              <h3 class="text-h6 text-primary q-mb-md">Bases y Requisitos</h3>
              <div v-html="convocatoria.bases_requisitos" class="text-body2" />
            </div>
          </div>

          <!-- Columna derecha: Información resumida -->
          <div class="col-12 col-md-4">
            <q-card flat bordered class="bg-grey-1">
              <q-card-section>
                <!-- Estado -->
                <div class="q-mb-lg">
                  <div class="text-caption text-grey-7 text-uppercase">Estado</div>
                  <q-badge
                    :color="getEstadoColor(convocatoria.estado)"
                    :label="convocatoria.estado"
                    class="text-weight-bold"
                  />
                </div>

                <!-- Monto -->
                <div class="q-mb-lg" v-if="convocatoria.monto_total">
                  <div class="text-caption text-grey-7 text-uppercase">Monto Total</div>
                  <div class="text-h6 text-positive text-weight-bold">
                    S/ {{ formatCurrency(convocatoria.monto_total) }}
                  </div>
                </div>

                <!-- Fechas importantes -->
                <div class="q-mb-lg">
                  <div class="text-caption text-grey-7 text-uppercase q-mb-sm">Fechas Importantes</div>
                  <q-list dense separator>
                    <q-item v-if="convocatoria.fecha_publicacion">
                      <q-item-section avatar>
                        <q-icon name="publish" color="info" />
                      </q-item-section>
                      <q-item-section>
                        <q-item-label caption>Publicación</q-item-label>
                        <q-item-label>{{ formatDate(convocatoria.fecha_publicacion) }}</q-item-label>
                      </q-item-section>
                    </q-item>

                    <q-item v-if="convocatoria.fecha_cierre">
                      <q-item-section avatar>
                        <q-icon name="schedule" color="warning" />
                      </q-item-section>
                      <q-item-section>
                        <q-item-label caption>Cierre de Inscripción</q-item-label>
                        <q-item-label>{{ formatDate(convocatoria.fecha_cierre) }}</q-item-label>
                      </q-item-section>
                    </q-item>
                  </q-list>
                </div>

                <!-- Botón de acción -->
                <q-btn
                  color="primary"
                  label="Postular Ahora"
                  class="full-width"
                  icon="send"
                  disable
                />
              </q-card-section>
            </q-card>
          </div>
        </div>
      </q-card-section>
    </q-card>
  </q-dialog>
</template>

<script setup>
defineProps({
  modelValue: Boolean,
  convocatoria: Object
})

defineEmits(['update:modelValue'])

const getEstadoColor = (estado) => {
  const colors = {
    'publicada': 'positive',
    'cerrada': 'warning',
    'finalizada': 'info',
    'borrador': 'grey'
  }
  return colors[estado] || 'grey'
}

const formatDate = (date) => {
  if (!date) return 'N/A'
  return new Date(date).toLocaleDateString('es-PE', {
    year: 'numeric',
    month: 'long',
    day: 'numeric'
  })
}

const formatCurrency = (value) => {
  if (!value) return '0.00'
  return new Intl.NumberFormat('es-PE', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2
  }).format(value)
}
</script>

<style scoped>
:deep(.q-dialog__inner) {
  padding: 0;
}
</style>
