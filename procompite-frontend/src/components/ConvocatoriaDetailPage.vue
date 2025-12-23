<template>
  <q-page padding>
    <div class="row q-mb-md">
      <div class="col">
        <div class="text-h4">Detalle de Convocatoria</div>
        <div class="text-subtitle1 text-grey-7">{{ convocatoria.codigo }}</div>
      </div>
      <div class="col-auto">
        <q-btn-group>
          <q-btn
            icon="arrow_back"
            label="Volver"
            color="primary"
            @click="$router.push('/convocatorias')"
          />
          <q-btn
            icon="edit"
            label="Editar"
            color="warning"
            :to="`/convocatorias/${$route.params.id}/editar`"
          />
        </q-btn-group>
      </div>
    </div>

    <q-card v-if="convocatoria.id">
      <q-card-section>
        <div class="row q-col-gutter-lg">
          <!-- Información principal -->
          <div class="col-12 col-md-8">
            <div class="text-h5 q-mb-sm">{{ convocatoria.nombre }}</div>
            <p class="text-body1">{{ convocatoria.descripcion }}</p>

            <div class="row q-col-gutter-md q-mt-lg">
              <div class="col-6 col-md-3">
                <div class="text-caption text-grey-7">Estado</div>
                <q-badge :color="getEstadoColor(convocatoria.estado)" class="q-pa-sm">
                  {{ convocatoria.estado }}
                </q-badge>
              </div>

              <div class="col-6 col-md-3">
                <div class="text-caption text-grey-7">Código</div>
                <div class="text-h6">{{ convocatoria.codigo }}</div>
              </div>

              <div class="col-6 col-md-3">
                <div class="text-caption text-grey-7">Presupuesto</div>
                <div class="text-h6">S/. {{ Number(convocatoria.presupuesto).toLocaleString('es-PE') }}</div>
              </div>

              <div class="col-6 col-md-3">
                <div class="text-caption text-grey-7">Días restantes</div>
                <div class="text-h6" :class="getDiasRestantesClass">
                  {{ diasRestantes }}
                </div>
              </div>
            </div>
          </div>

          <!-- Fechas -->
          <div class="col-12 col-md-4">
            <q-card flat bordered>
              <q-card-section>
                <div class="text-h6">Fechas importantes</div>
              </q-card-section>
              <q-separator />
              <q-card-section>
                <div class="q-mb-md">
                  <div class="text-caption text-grey-7">Fecha de inicio</div>
                  <div class="text-subtitle1">{{ formatDate(convocatoria.fecha_inicio) }}</div>
                </div>
                <div>
                  <div class="text-caption text-grey-7">Fecha de cierre</div>
                  <div class="text-subtitle1">{{ formatDate(convocatoria.fecha_fin) }}</div>
                </div>
              </q-card-section>
            </q-card>
          </div>
        </div>
      </q-card-section>

      <q-separator />

      <!-- Requisitos -->
      <q-card-section>
        <div class="text-h6 q-mb-md">Requisitos para postular</div>
        <q-list bordered separator v-if="convocatoria.requisitos && convocatoria.requisitos.length > 0">
          <q-item v-for="(req, index) in convocatoria.requisitos" :key="index">
            <q-item-section avatar>
              <q-icon name="check_circle" color="positive" />
            </q-item-section>
            <q-item-section>{{ req }}</q-item-section>
          </q-item>
        </q-list>
        <div v-else class="text-grey-7">No se han definido requisitos</div>
      </q-card-section>

      <q-separator />

      <!-- Documentos requeridos -->
      <q-card-section>
        <div class="text-h6 q-mb-md">Documentos requeridos</div>
        <q-list bordered separator v-if="convocatoria.documentos_requeridos && convocatoria.documentos_requeridos.length > 0">
          <q-item v-for="(doc, index) in convocatoria.documentos_requeridos" :key="index">
            <q-item-section avatar>
              <q-icon name="description" color="primary" />
            </q-item-section>
            <q-item-section>{{ doc }}</q-item-section>
          </q-item>
        </q-list>
        <div v-else class="text-grey-7">No se han definido documentos requeridos</div>
      </q-card-section>
    </q-card>

    <!-- Loading state -->
    <div v-else class="text-center q-pa-xl">
      <q-spinner size="50px" color="primary" />
      <div class="q-mt-md">Cargando información...</div>
    </div>
  </q-page>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue'
import { useRoute } from 'vue-router'
import { useQuasar } from 'quasar'
import { convocatoriasService } from 'src/services/convocatorias'

const route = useRoute()
const $q = useQuasar()
const convocatoria = ref({})
const loading = ref(false)

// Computed properties
const diasRestantes = computed(() => {
  if (!convocatoria.value.fecha_fin) return 0
  const hoy = new Date()
  const fin = new Date(convocatoria.value.fecha_fin)
  const diffTime = fin - hoy
  const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24))
  return diffDays > 0 ? diffDays : 0
})

const getDiasRestantesClass = computed(() => {
  if (diasRestantes.value > 30) return 'text-positive'
  if (diasRestantes.value > 7) return 'text-warning'
  return 'text-negative'
})

// Funciones
function getEstadoColor(estado) {
  const colors = {
    borrador: 'grey',
    publicada: 'positive',
    cerrada: 'warning',
    cancelada: 'negative'
  }
  return colors[estado] || 'grey'
}

function formatDate(dateString) {
  if (!dateString) return 'No definida'
  const date = new Date(dateString)
  return date.toLocaleDateString('es-PE', {
    year: 'numeric',
    month: 'long',
    day: 'numeric'
  })
}

// Cargar datos
async function loadConvocatoria() {
  loading.value = true
  try {
    const response = await convocatoriasService.getById(route.params.id)
    convocatoria.value = response.data
  } catch {
    $q.notify({
      type: 'negative',
      message: 'Error al cargar la convocatoria',
      position: 'top'
    })
  } finally {
    loading.value = false
  }
}

// Cargar al montar
onMounted(() => {
  loadConvocatoria()
})
</script>
