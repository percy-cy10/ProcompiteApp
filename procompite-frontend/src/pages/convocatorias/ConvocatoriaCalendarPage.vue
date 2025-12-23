<template>
  <div class="calendar-page q-pa-md">
    <div class="text-h4 q-mb-md">Calendario de Convocatorias</div>

    <!-- Mostrar error si ocurre -->
    <q-banner v-if="error" class="bg-negative text-white q-mb-md">
      {{ error }}
      <template v-slot:action>
        <q-btn flat dense icon="close" @click="error = null" />
      </template>
    </q-banner>

    <!-- Mostrar cargando -->
    <q-linear-progress v-if="loading" indeterminate color="primary" />

    <div class="row q-col-gutter-md">
      <div class="col-12 col-md-9">
        <q-card>
          <q-card-section>
            <FullCalendar v-if="!loading" :options="calendarOptions" />
          </q-card-section>
        </q-card>
      </div>

      <div class="col-12 col-md-3">
        <q-card>
          <q-card-section>
            <div class="text-h6 q-mb-md">Leyenda</div>
            <q-list separator>
              <q-item>
                <q-item-section avatar>
                  <q-icon name="circle" color="positive" />
                </q-item-section>
                <q-item-section>Activas</q-item-section>
              </q-item>
              <q-item>
                <q-item-section avatar>
                  <q-icon name="circle" color="warning" />
                </q-item-section>
                <q-item-section>Por cerrar</q-item-section>
              </q-item>
              <q-item>
                <q-item-section avatar>
                  <q-icon name="circle" color="grey" />
                </q-item-section>
                <q-item-section>Finalizadas</q-item-section>
              </q-item>
            </q-list>
          </q-card-section>
        </q-card>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { useQuasar } from 'quasar'
import { api } from 'src/api/clients/axios.client'
import FullCalendar from '@fullcalendar/vue3'
import dayGridPlugin from '@fullcalendar/daygrid'
import timeGridPlugin from '@fullcalendar/timegrid'
import interactionPlugin from '@fullcalendar/interaction'

const router = useRouter()
const $q = useQuasar()

const convocatorias = ref([])
const loading = ref(false)
const error = ref(null)

const calendarOptions = ref({
  plugins: [dayGridPlugin, timeGridPlugin, interactionPlugin],
  initialView: 'dayGridMonth',
  headerToolbar: {
    left: 'prev,next today',
    center: 'title',
    right: 'dayGridMonth,timeGridWeek,timeGridDay'
  },
  events: [],
  eventClick: (info) => {
    // Navegar al detalle de la convocatoria
    router.push({ name: 'convocatorias.show', params: { id: info.event.id } })
  }
})

const loadConvocatorias = async () => {
  loading.value = true
  error.value = null

  try {
    const response = await api.get('/convocatorias')
    convocatorias.value = response.data.data

    // Convertir a eventos del calendario
    calendarOptions.value.events = convocatorias.value.map(conv => ({
      id: conv.id,
      title: conv.titulo,
      start: conv.fecha_inicio,
      end: conv.fecha_fin,
      color: getEventColor(conv.estado)
    }))
  } catch (err) {
    console.error('Error al cargar convocatorias:', err)
    error.value = err.response?.data?.message || 'Error al cargar las convocatorias. Intenta nuevamente.'

    $q.notify({
      type: 'negative',
      message: error.value,
      position: 'top'
    })
  } finally {
    loading.value = false
  }
}

const getEventColor = (estado) => {
  const colors = {
    publicada: '#21ba45', // green
    cerrada: '#f2c037', // yellow
    finalizada: '#757575', // grey
    borrador: '#9e9e9e' // light grey
  }
  return colors[estado] || '#757575'
}

onMounted(() => {
  loadConvocatorias()
})
</script>
