<template>
  <q-dialog :model-value="modelValue" @update:model-value="$emit('update:modelValue', $event)" maximized>
    <q-card v-if="comunicado">
      <!-- Header -->
      <q-card-section class="bg-secondary text-white">
        <div class="row items-center justify-between">
          <div class="col">
            <h1 class="text-h5 q-mb-none">{{ comunicado.titulo }}</h1>
            <p class="text-caption q-mb-none">{{ formatDate(comunicado.created_at) }}</p>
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
          <!-- Columna principal -->
          <div class="col-12 col-md-8">
            <!-- Imagen destacada -->
            <q-img
              v-if="comunicado.imagen_url"
              :src="comunicado.imagen_url"
              style="width: 100%; height: auto; border-radius: 12px; margin-bottom: 2rem; max-height: 400px; object-fit: cover"
            />

            <!-- Contenido -->
            <div v-html="comunicado.contenido" class="text-body1" />
          </div>

          <!-- Columna lateral -->
          <div class="col-12 col-md-4">
            <q-card flat bordered class="bg-grey-1">
              <q-card-section>
                <!-- Categoría -->
                <div class="q-mb-lg">
                  <div class="text-caption text-grey-7 text-uppercase">Categoría</div>
                  <q-badge
                    :label="comunicado.categoria"
                    color="info"
                    class="text-weight-bold"
                  />
                </div>

                <!-- Destacado -->
                <div class="q-mb-lg" v-if="comunicado.destacado">
                  <q-banner class="bg-warning text-white rounded-borders">
                    <template v-slot:avatar>
                      <q-icon name="star" />
                    </template>
                    Este es un comunicado destacado
                  </q-banner>
                </div>

                <!-- Autor -->
                <div class="q-mb-lg" v-if="comunicado.user">
                  <div class="text-caption text-grey-7 text-uppercase">Publicado por</div>
                  <div class="text-body2 text-weight-bold">{{ comunicado.user.nombre }}</div>
                </div>

                <!-- Fecha -->
                <div class="q-mb-lg">
                  <div class="text-caption text-grey-7 text-uppercase">Fecha de Publicación</div>
                  <div class="text-body2">{{ formatDate(comunicado.created_at) }}</div>
                </div>

                <!-- Compartir -->
                <div class="q-gutter-sm">
                  <q-btn
                    color="primary"
                    icon="share"
                    label="Compartir"
                    class="full-width"
                    flat
                  />
                </div>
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
  comunicado: Object
})

defineEmits(['update:modelValue'])

const formatDate = (date) => {
  if (!date) return 'N/A'
  return new Date(date).toLocaleDateString('es-PE', {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  })
}
</script>

<style scoped>
:deep(.q-dialog__inner) {
  padding: 0;
}

:deep(.text-body1) {
  line-height: 1.6;
}
</style>
