<template>
  <q-dialog :model-value="modelValue" @update:model-value="$emit('update:modelValue', $event)" maximized>
    <q-card>
      <!-- Header -->
      <q-bar class="bg-primary text-white">
        <div class="text-h6">Detalles del Agente Económico</div>
        <q-space />
        <q-btn icon="close" flat round dense @click="$emit('update:modelValue', false)" />
      </q-bar>

      <!-- Contenido -->
      <q-card-section class="q-pa-lg">
        <div v-if="agente" class="row q-col-gutter-lg">
          <!-- Información principal -->
          <div class="col-12 col-md-8">
            <q-card class="q-mb-lg">
              <q-card-section>
                <div class="row items-center q-mb-lg">
                  <div v-if="agente.logo" class="col-auto">
                    <q-img
                      :src="agente.logo"
                      style="max-width: 150px; height: 100px; object-fit: contain"
                      alt="Logo"
                    />
                  </div>
                  <div class="col">
                    <div class="text-h5">{{ agente.nombre }}</div>
                    <div class="text-subtitle2 text-grey-7">{{ agente.tipo }}</div>
                  </div>
                </div>

                <q-separator class="q-my-md" />

                <div class="text-h6 q-mb-md">Información General</div>
                <div class="row q-col-gutter-lg">
                  <div class="col-12 col-sm-6">
                    <div class="text-caption text-grey-7">RUC</div>
                    <div class="text-body1">{{ agente.ruc || 'N/A' }}</div>
                  </div>
                  <div class="col-12 col-sm-6">
                    <div class="text-caption text-grey-7">Sector</div>
                    <div class="text-body1">{{ agente.sector || 'N/A' }}</div>
                  </div>
                  <div class="col-12 col-sm-6">
                    <div class="text-caption text-grey-7">Ubicación</div>
                    <div class="text-body1">{{ agente.ubicacion || 'N/A' }}</div>
                  </div>
                  <div class="col-12 col-sm-6">
                    <div class="text-caption text-grey-7">Estado</div>
                    <q-chip
                      :label="agente.estado"
                      :color="getEstadoColor(agente.estado)"
                      text-color="white"
                    />
                  </div>
                </div>

                <q-separator class="q-my-md" />

                <div v-if="agente.descripcion">
                  <div class="text-h6 q-mb-md">Descripción</div>
                  <p class="text-body1">{{ agente.descripcion }}</p>
                </div>
              </q-card-section>
            </q-card>
          </div>

          <!-- Información adicional -->
          <div class="col-12 col-md-4">
            <q-card v-if="agente.contacto" class="q-mb-lg">
              <q-card-section>
                <div class="text-h6 q-mb-md">Contacto</div>
                <q-list separator>
                  <q-item v-if="agente.contacto.email">
                    <q-item-section avatar>
                      <q-icon name="email" color="primary" />
                    </q-item-section>
                    <q-item-section>
                      <q-item-label>{{ agente.contacto.email }}</q-item-label>
                    </q-item-section>
                  </q-item>
                  <q-item v-if="agente.contacto.telefono">
                    <q-item-section avatar>
                      <q-icon name="phone" color="primary" />
                    </q-item-section>
                    <q-item-section>
                      <q-item-label>{{ agente.contacto.telefono }}</q-item-label>
                    </q-item-section>
                  </q-item>
                  <q-item v-if="agente.contacto.persona">
                    <q-item-section avatar>
                      <q-icon name="person" color="primary" />
                    </q-item-section>
                    <q-item-section>
                      <q-item-label>{{ agente.contacto.persona }}</q-item-label>
                    </q-item-section>
                  </q-item>
                </q-list>
              </q-card-section>
            </q-card>

            <q-card v-if="agente.estadisticas">
              <q-card-section>
                <div class="text-h6 q-mb-md">Estadísticas</div>
                <q-list separator>
                  <q-item>
                    <q-item-section>
                      <q-item-label>Proyectos presentados</q-item-label>
                    </q-item-section>
                    <q-item-section side>
                      <q-item-label caption>{{ agente.estadisticas.proyectos || 0 }}</q-item-label>
                    </q-item-section>
                  </q-item>
                  <q-item>
                    <q-item-section>
                      <q-item-label>Proyectos aprobados</q-item-label>
                    </q-item-section>
                    <q-item-section side>
                      <q-item-label caption>{{ agente.estadisticas.aprobados || 0 }}</q-item-label>
                    </q-item-section>
                  </q-item>
                  <q-item>
                    <q-item-section>
                      <q-item-label>Inversión total</q-item-label>
                    </q-item-section>
                    <q-item-section side>
                      <q-item-label caption>S/ {{ agente.estadisticas.inversion || 0 }}</q-item-label>
                    </q-item-section>
                  </q-item>
                </q-list>
              </q-card-section>
            </q-card>
          </div>
        </div>
      </q-card-section>
    </q-card>
  </q-dialog>
</template>

<script setup>
import { defineProps, defineEmits } from 'vue'

defineProps({
  modelValue: {
    type: Boolean,
    required: true
  },
  agente: {
    type: Object,
    default: null
  }
})

defineEmits(['update:modelValue'])

const getEstadoColor = (estado) => {
  const colors = {
    activo: 'positive',
    inactivo: 'negative',
    suspendido: 'warning'
  }
  return colors[estado?.toLowerCase()] || 'grey'
}
</script>
