<template>
  <q-card class="agente-card" @click="$emit('click')">
    <q-card-section class="relative-position">
      <!-- Logo -->
      <div class="agente-logo q-mb-md">
        <q-img
          v-if="agente.logo"
          :src="agente.logo"
          alt="Logo"
          style="height: 80px; object-fit: contain"
          loading="lazy"
        />
        <q-icon
          v-else
          name="business"
          size="80px"
          color="primary"
        />
      </div>

      <!-- Información -->
      <div class="text-h6 q-mb-sm text-weight-bold text-primary">
        {{ agente.nombre }}
      </div>

      <div class="text-caption text-grey-7 q-mb-md">
        {{ agente.tipo || 'Agente Económico' }}
      </div>

      <!-- Descripción truncada -->
      <p v-if="agente.descripcion" class="text-caption text-grey-6 q-mb-md" style="height: 3em; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;">
        {{ agente.descripcion }}
      </p>

      <!-- Información adicional -->
      <div class="q-gutter-xs q-mb-md">
        <div v-if="agente.ruc" class="text-caption">
          <q-icon name="info" size="xs" color="primary" class="q-mr-xs" />
          <span class="text-grey-7">RUC: {{ agente.ruc }}</span>
        </div>

        <div v-if="agente.ubicacion" class="text-caption">
          <q-icon name="location_on" size="xs" color="primary" class="q-mr-xs" />
          <span class="text-grey-7">{{ agente.ubicacion }}</span>
        </div>

        <div v-if="agente.sector" class="text-caption">
          <q-icon name="category" size="xs" color="primary" class="q-mr-xs" />
          <span class="text-grey-7">{{ agente.sector }}</span>
        </div>
      </div>

      <!-- Badge de estado -->
      <q-chip
        v-if="agente.estado"
        :label="agente.estado"
        :color="getEstadoColor(agente.estado)"
        text-color="white"
        size="sm"
        class="full-width text-center"
      />
    </q-card-section>

    <!-- Footer con acción -->
    <q-separator />
    <q-card-section class="text-center">
      <q-btn
        flat
        size="sm"
        label="Ver más"
        color="primary"
        no-caps
        @click.stop="$emit('click')"
      />
    </q-card-section>
  </q-card>
</template>

<script setup>
defineProps({
  agente: {
    type: Object,
    required: true
  }
})

defineEmits(['click'])

const getEstadoColor = (estado) => {
  const colors = {
    activo: 'positive',
    inactivo: 'negative',
    suspendido: 'warning',
    pendiente: 'grey'
  }
  return colors[estado?.toLowerCase()] || 'grey'
}
</script>

<style scoped lang="scss">
.agente-card {
  cursor: pointer;
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  border-radius: 12px;
  height: 100%;
  display: flex;
  flex-direction: column;

  &:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 24px rgba(0, 0, 0, 0.15);
  }

  .agente-logo {
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f0f0f0;
    border-radius: 8px;
    padding: 1rem;
    min-height: 120px;
  }
}
</style>
