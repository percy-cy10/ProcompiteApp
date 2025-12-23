<template>
  <q-dialog :model-value="modelValue" @update:model-value="$emit('update:modelValue', $event)">
    <q-card style="min-width: 500px; max-width: 800px;">
      <q-card-section class="bg-accent text-white">
        <div class="text-h6">Detalle del Resultado</div>
      </q-card-section>

      <q-separator />

      <q-card-section class="q-pt-lg">
        <q-list v-if="resultado" separator>
          <q-item>
            <q-item-section>
              <q-item-label caption>Convocatoria</q-item-label>
              <q-item-label class="text-weight-bold">{{ resultado.convocatoria }}</q-item-label>
            </q-item-section>
          </q-item>

          <q-item>
            <q-item-section>
              <q-item-label caption>Beneficiario</q-item-label>
              <q-item-label class="text-weight-bold">{{ resultado.beneficiario }}</q-item-label>
            </q-item-section>
          </q-item>

          <q-item>
            <q-item-section>
              <q-item-label caption>Estado</q-item-label>
              <q-badge
                :color="getEstadoColor(resultado.estado)"
                :label="resultado.estado"
                class="text-uppercase text-weight-bold"
              />
            </q-item-section>
          </q-item>

          <q-item>
            <q-item-section>
              <q-item-label caption>Monto Asignado</q-item-label>
              <q-item-label class="text-h6 text-positive text-weight-bold">
                S/ {{ formatCurrency(resultado.monto_asignado) }}
              </q-item-label>
            </q-item-section>
          </q-item>

          <q-item>
            <q-item-section>
              <q-item-label caption>Fecha de Resultado</q-item-label>
              <q-item-label>{{ formatDate(resultado.fecha_resultado) }}</q-item-label>
            </q-item-section>
          </q-item>

          <q-item v-if="resultado.observaciones">
            <q-item-section>
              <q-item-label caption>Observaciones</q-item-label>
              <q-item-label>{{ resultado.observaciones }}</q-item-label>
            </q-item-section>
          </q-item>
        </q-list>
      </q-card-section>

      <q-separator />

      <q-card-actions align="right">
        <q-btn flat label="Cerrar" color="primary" v-close-popup />
      </q-card-actions>
    </q-card>
  </q-dialog>
</template>

<script setup>
defineProps({
  modelValue: Boolean,
  resultado: Object
})

defineEmits(['update:modelValue'])

const getEstadoColor = (estado) => {
  const colors = {
    'ganador': 'positive',
    'perdedor': 'negative',
    'pendiente': 'warning'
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
  padding: 24px;
}
</style>
