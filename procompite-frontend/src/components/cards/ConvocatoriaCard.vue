<template>
  <q-card class="convocatoria-card cursor-pointer" @click="$emit('click')" flat bordered>
    <!-- Imagen destacada -->
    <q-img
      v-if="convocatoria.imagen_url"
      :src="convocatoria.imagen_url"
      style="height: 200px"
      class="card-image"
    />
    <div v-else style="height: 200px; background: #f0f0f0; display: flex; align-items: center; justify-content: center;">
      <q-icon name="description" size="64px" color="grey-5" />
    </div>

    <q-card-section>
      <!-- Estado badge -->
      <div class="row items-center justify-between q-mb-sm">
        <q-badge
          :color="getEstadoColor(convocatoria.estado)"
          :label="convocatoria.estado"
          class="text-uppercase text-weight-bold"
        />
        <div class="text-caption text-grey-7">
          {{ formatDate(convocatoria.fecha_publicacion) }}
        </div>
      </div>

      <!-- Título -->
      <h3 class="text-h6 q-my-sm text-primary text-weight-bold">
        {{ convocatoria.titulo }}
      </h3>

      <!-- Descripción truncada -->
      <p class="text-body2 text-grey-8 q-mb-md line-clamp-2">
        {{ truncateText(convocatoria.descripcion, 100) }}
      </p>

      <!-- Información adicional -->
      <div class="q-mb-md">
        <div class="row items-center q-gutter-sm q-mb-sm" v-if="convocatoria.monto_total">
          <q-icon name="attach_money" color="positive" size="sm" />
          <span class="text-body2 text-weight-bold text-positive">
            S/ {{ formatCurrency(convocatoria.monto_total) }}
          </span>
        </div>

        <div class="row items-center q-gutter-sm" v-if="convocatoria.fecha_cierre">
          <q-icon name="schedule" color="warning" size="sm" />
          <span class="text-caption text-grey-7">
            Cierre: {{ formatDate(convocatoria.fecha_cierre) }}
          </span>
        </div>
      </div>
    </q-card-section>

    <!-- Footer con botón -->
    <q-separator />
    <q-card-section class="q-pt-md">
      <q-btn
        color="primary"
        label="Ver Detalles"
        outline
        size="sm"
        class="full-width"
        @click.stop="$emit('click')"
      />
    </q-card-section>
  </q-card>
</template>

<script setup>
defineProps({
  convocatoria: {
    type: Object,
    required: true
  }
})

defineEmits(['click'])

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
    month: 'short',
    day: 'numeric'
  })
}

const formatCurrency = (value) => {
  return new Intl.NumberFormat('es-PE', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2
  }).format(value)
}

const truncateText = (text, length) => {
  if (!text) return ''
  return text.length > length ? text.substring(0, length) + '...' : text
}
</script>

<style scoped>
.convocatoria-card {
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  overflow: hidden;
  border-radius: 12px;
  height: 100%;
  display: flex;
  flex-direction: column;
}

.convocatoria-card:hover {
  box-shadow: 0 12px 24px rgba(0, 0, 0, 0.15) !important;
  transform: translateY(-8px);
}

.card-image {
  transition: transform 0.3s ease;
}

.convocatoria-card:hover .card-image {
  transform: scale(1.05);
}

.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

:deep(.q-card__section) {
  flex: 1;
}
</style>
