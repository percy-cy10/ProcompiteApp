<template>
  <q-table
    :rows="resultados"
    :columns="columns"
    row-key="id"
    :loading="loading"
    flat
    bordered
    class="resultados-table"
  >
    <!-- Columna Estado -->
    <template v-slot:body-cell-estado="props">
      <q-td :props="props">
        <q-badge
          :color="getEstadoColor(props.row.estado)"
          :label="props.row.estado"
          class="text-uppercase"
        />
      </q-td>
    </template>

    <!-- Columna Monto -->
    <template v-slot:body-cell-monto="props">
      <q-td :props="props" class="text-weight-bold text-positive">
        S/ {{ formatCurrency(props.row.monto_asignado) }}
      </q-td>
    </template>

    <!-- Columna Acciones -->
    <template v-slot:body-cell-acciones="props">
      <q-td :props="props">
        <q-btn
          flat
          round
          dense
          size="sm"
          icon="visibility"
          color="primary"
          @click="$emit('view-detail', props.row)"
        >
          <q-tooltip>Ver Detalles</q-tooltip>
        </q-btn>
      </q-td>
    </template>

    <!-- Sin resultados -->
    <template v-slot:no-data>
      <div class="full-width row flex-center text-grey-7 q-py-lg">
        <div class="text-center">
          <q-icon name="folder_open" size="64px" color="grey-5" />
          <div class="text-h6 q-mt-md">No hay resultados publicados</div>
        </div>
      </div>
    </template>

    <!-- Loading -->
    <template v-slot:loading>
      <q-linear-progress indeterminate color="primary" />
    </template>
  </q-table>
</template>

<script setup>
defineProps({
  resultados: {
    type: Array,
    default: () => []
  },
  loading: {
    type: Boolean,
    default: false
  }
})

defineEmits(['view-detail'])

const columns = [
  {
    name: 'convocatoria',
    label: 'Convocatoria',
    field: 'convocatoria',
    align: 'left',
    sortable: true
  },
  {
    name: 'beneficiario',
    label: 'Beneficiario',
    field: 'beneficiario',
    align: 'left',
    sortable: true
  },
  {
    name: 'estado',
    label: 'Estado',
    field: 'estado',
    align: 'center',
    sortable: true
  },
  {
    name: 'monto',
    label: 'Monto Asignado',
    field: 'monto_asignado',
    align: 'right',
    sortable: true
  },
  {
    name: 'acciones',
    label: 'Acciones',
    field: 'id',
    align: 'center'
  }
]

const getEstadoColor = (estado) => {
  const colors = {
    'ganador': 'positive',
    'perdedor': 'negative',
    'pendiente': 'warning'
  }
  return colors[estado] || 'grey'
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
.resultados-table {
  border-radius: 12px;
  overflow: hidden;
}

:deep(.q-table__card) {
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}
</style>
