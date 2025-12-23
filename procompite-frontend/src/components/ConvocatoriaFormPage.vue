<template>
  <q-page padding>
    <div class="row q-mb-md">
      <div class="col">
        <div class="text-h4">{{ isEditing ? 'Editar' : 'Nueva' }} Convocatoria</div>
        <div class="text-subtitle1 text-grey-7">
          {{ isEditing ? 'Modifique los datos de la convocatoria' : 'Complete el formulario para crear una nueva convocatoria' }}
        </div>
      </div>
      <div class="col-auto">
        <q-btn
          flat
          color="primary"
          icon="arrow_back"
          label="Volver"
          to="/convocatorias"
        />
      </div>
    </div>

    <q-card>
      <q-form @submit="onSubmit">
        <q-card-section>
          <div class="row q-col-gutter-md">
            <!-- Código -->
            <div class="col-12 col-md-4">
              <q-input
                v-model="form.codigo"
                label="Código"
                outlined
                :rules="[val => !!val || 'El código es requerido']"
                hint="Ej: PROC-2024-001"
              />
            </div>

            <!-- Nombre -->
            <div class="col-12 col-md-8">
              <q-input
                v-model="form.nombre"
                label="Nombre de la convocatoria"
                outlined
                :rules="[val => !!val || 'El nombre es requerido']"
              />
            </div>

            <!-- Descripción -->
            <div class="col-12">
              <q-input
                v-model="form.descripcion"
                label="Descripción"
                type="textarea"
                outlined
                rows="3"
                :rules="[val => !!val || 'La descripción es requerida']"
              />
            </div>

            <!-- Fechas -->
            <div class="col-12 col-md-6">
              <q-input
                v-model="form.fecha_inicio"
                label="Fecha de inicio"
                type="date"
                outlined
                :rules="[val => !!val || 'La fecha de inicio es requerida']"
              />
            </div>

            <div class="col-12 col-md-6">
              <q-input
                v-model="form.fecha_fin"
                label="Fecha de cierre"
                type="date"
                outlined
                :rules="[val => !!val || 'La fecha de cierre es requerida']"
              />
            </div>

            <!-- Presupuesto -->
            <div class="col-12 col-md-6">
              <q-input
                v-model="form.presupuesto"
                label="Presupuesto (S/.)"
                type="number"
                outlined
                :rules="[val => val > 0 || 'El presupuesto debe ser mayor a 0']"
                prefix="S/."
              />
            </div>

            <!-- Estado -->
            <div class="col-12 col-md-6">
              <q-select
                v-model="form.estado"
                :options="estados"
                label="Estado"
                outlined
                emit-value
                map-options
              />
            </div>

            <!-- Requisitos -->
            <div class="col-12">
              <div class="text-h6 q-mb-sm">Requisitos</div>
              <q-input
                v-model="requisito"
                label="Agregar requisito"
                outlined
                class="q-mb-sm"
                @keyup.enter="addRequisito"
              >
                <template v-slot:append>
                  <q-btn
                    icon="add"
                    flat
                    dense
                    @click="addRequisito"
                  />
                </template>
              </q-input>

              <q-list bordered separator v-if="form.requisitos.length > 0">
                <q-item
                  v-for="(req, index) in form.requisitos"
                  :key="index"
                >
                  <q-item-section>
                    {{ req }}
                  </q-item-section>
                  <q-item-section side>
                    <q-btn
                      icon="delete"
                      flat
                      dense
                      color="negative"
                      @click="removeRequisito(index)"
                    />
                  </q-item-section>
                </q-item>
              </q-list>
            </div>

            <!-- Documentos requeridos -->
            <div class="col-12">
              <div class="text-h6 q-mb-sm">Documentos requeridos</div>
              <q-input
                v-model="documento"
                label="Agregar documento"
                outlined
                class="q-mb-sm"
                @keyup.enter="addDocumento"
              >
                <template v-slot:append>
                  <q-btn
                    icon="add"
                    flat
                    dense
                    @click="addDocumento"
                  />
                </template>
              </q-input>

              <q-list bordered separator v-if="form.documentos_requeridos.length > 0">
                <q-item
                  v-for="(doc, index) in form.documentos_requeridos"
                  :key="index"
                >
                  <q-item-section>
                    {{ doc }}
                  </q-item-section>
                  <q-item-section side>
                    <q-btn
                      icon="delete"
                      flat
                      dense
                      color="negative"
                      @click="removeDocumento(index)"
                    />
                  </q-item-section>
                </q-item>
              </q-list>
            </div>
          </div>
        </q-card-section>

        <q-separator />

        <q-card-actions align="right">
          <q-btn
            flat
            label="Cancelar"
            color="negative"
            to="/convocatorias"
          />
          <q-btn
            type="submit"
            :label="isEditing ? 'Actualizar' : 'Crear'"
            color="primary"
            :loading="loading"
          />
        </q-card-actions>
      </q-form>
    </q-card>
  </q-page>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useQuasar } from 'quasar'
import { convocatoriasService } from 'src/services/convocatorias'

const route = useRoute()
const router = useRouter()
const $q = useQuasar()

// Determinar si estamos editando
const isEditing = computed(() => route.params.id && route.params.id !== 'nueva')

// Estados reactivos
const loading = ref(false)
const form = ref({
  codigo: '',
  nombre: '',
  descripcion: '',
  fecha_inicio: '',
  fecha_fin: '',
  presupuesto: 0,
  estado: 'borrador',
  requisitos: [],
  documentos_requeridos: []
})

const requisito = ref('')
const documento = ref('')

// Opciones para estado
const estados = [
  { label: 'Borrador', value: 'borrador' },
  { label: 'Publicada', value: 'publicada' },
  { label: 'Cerrada', value: 'cerrada' },
  { label: 'Cancelada', value: 'cancelada' }
]

// Métodos para requisitos
function addRequisito() {
  if (requisito.value.trim()) {
    form.value.requisitos.push(requisito.value.trim())
    requisito.value = ''
  }
}

function removeRequisito(index) {
  form.value.requisitos.splice(index, 1)
}

// Métodos para documentos
function addDocumento() {
  if (documento.value.trim()) {
    form.value.documentos_requeridos.push(documento.value.trim())
    documento.value = ''
  }
}

function removeDocumento(index) {
  form.value.documentos_requeridos.splice(index, 1)
}

// Cargar datos si es edición
async function loadConvocatoria() {
  if (isEditing.value) {
    loading.value = true
    try {
      const response = await convocatoriasService.getById(route.params.id)
      form.value = { ...response.data }
    } catch {
      $q.notify({
        type: 'negative',
        message: 'Error al cargar convocatoria',
        position: 'top'
      })
      router.push('/convocatorias')
    } finally {
      loading.value = false
    }
  }
}

// Enviar formulario
async function onSubmit() {
  loading.value = true
  try {
    if (isEditing.value) {
      await convocatoriasService.update(route.params.id, form.value)
      $q.notify({
        type: 'positive',
        message: 'Convocatoria actualizada correctamente',
        position: 'top'
      })
    } else {
      await convocatoriasService.create(form.value)
      $q.notify({
        type: 'positive',
        message: 'Convocatoria creada correctamente',
        position: 'top'
      })
    }
    router.push('/convocatorias')
  } catch (error) {
    $q.notify({
      type: 'negative',
      message: error.response?.data?.message || 'Error al guardar convocatoria',
      position: 'top'
    })
  } finally {
    loading.value = false
  }
}

// Cargar datos al montar
onMounted(() => {
  loadConvocatoria()
})
</script>
