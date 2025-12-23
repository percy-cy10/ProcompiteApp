<template>
  <q-card class="comunicado-card cursor-pointer" @click="$emit('click')" flat>
    <q-card-section>
      <div class="row items-start q-gutter-md">
        <!-- Imagen pequeña -->
        <div class="col-auto">
          <q-img
            v-if="comunicado.imagen_url"
            :src="comunicado.imagen_url"
            style="width: 120px; height: 120px; border-radius: 8px; object-fit: cover"
          />
          <div v-else style="width: 120px; height: 120px; background: #f0f0f0; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
            <q-icon name="announcement" size="48px" color="grey-5" />
          </div>
        </div>

        <!-- Contenido -->
        <div class="col">
          <!-- Categoría -->
          <q-badge
            :label="comunicado.categoria"
            color="info"
            class="text-uppercase text-weight-bold q-mb-sm"
            size="sm"
          />

          <!-- Título -->
          <h4 class="text-h6 text-primary q-my-sm text-weight-bold">
            {{ comunicado.titulo }}
          </h4>

          <!-- Resumen -->
          <p class="text-body2 text-grey-8 q-mb-md line-clamp-2">
            {{ truncateText(comunicado.resumen || comunicado.contenido, 150) }}
          </p>

          <!-- Fecha -->
          <div class="text-caption text-grey-7">
            <q-icon name="schedule" size="xs" />
            {{ formatDate(comunicado.created_at) }}
          </div>
        </div>

        <!-- Destacado -->
        <div v-if="comunicado.destacado" class="col-auto">
          <q-icon name="star" color="warning" size="lg" />
        </div>
      </div>
    </q-card-section>
  </q-card>
</template>

<script setup>
defineProps({
  comunicado: {
    type: Object,
    required: true
  }
})

defineEmits(['click'])

const formatDate = (date) => {
  if (!date) return 'N/A'
  return new Date(date).toLocaleDateString('es-PE', {
    year: 'numeric',
    month: 'short',
    day: 'numeric'
  })
}

const truncateText = (text, length) => {
  if (!text) return ''
  return text.length > length ? text.substring(0, length) + '...' : text
}
</script>

<style scoped>
.comunicado-card {
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  border-radius: 12px;
}

.comunicado-card:hover {
  box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1) !important;
}

.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>
