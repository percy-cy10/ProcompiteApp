<template>
  <div class="comunicado-form-page q-pa-md">
    <div class="text-h4 q-mb-md">
      {{ isEditMode ? 'Editar Comunicado' : 'Nuevo Comunicado' }}
    </div>

    <q-card>
      <q-card-section>
        <q-form @submit="onSubmit" class="q-gutter-md">
          <!-- Título -->
          <q-input
            v-model="form.titulo"
            label="Título"
            outlined
            required
            :rules="[val => val && val.length > 0 || 'El título es requerido']"
          />

          <!-- Categoría -->
          <q-select
            v-model="form.categoria"
            :options="categorias"
            label="Categoría"
            outlined
            required
          />

          <!-- Contenido -->
          <q-editor
            v-model="form.contenido"
            min-height="200px"
            placeholder="Escribe el contenido del comunicado..."
            @update:model-value="updateResumen"
          />

          <!-- Resumen (auto-generado) -->
          <q-input
            v-model="form.resumen"
            label="Resumen"
            type="textarea"
            outlined
            rows="3"
            hint="Se genera automáticamente del contenido"
          />

          <!-- Imagen -->
          <div>
            <label class="text-subtitle2 q-mb-sm block">Imagen Principal</label>
            <q-file
              v-model="imageFile"
              label="Seleccionar imagen"
              outlined
              accept="image/*"
              @update:model-value="onImageSelect"
              hint="JPG, PNG - máximo 5MB"
            />
            <q-img
              v-if="form.imagen_url || imagePreview"
              :src="imagePreview || form.imagen_url"
              style="max-width: 300px; margin-top: 16px"
            />
          </div>

          <!-- Destacado -->
          <q-checkbox
            v-model="form.destacado"
            label="Destacar este comunicado"
          />

          <!-- Estado -->
          <q-select
            v-model="form.estado"
            :options="['borrador', 'publicado', 'archivado']"
            label="Estado"
            outlined
            required
          />

          <!-- Botones -->
          <div class="row justify-end q-gutter-md">
            <q-btn
              label="Cancelar"
              :to="{ name: 'comunicados.index' }"
              flat
            />
            <q-btn
              label="Guardar"
              type="submit"
              color="positive"
              :loading="loading"
            />
          </div>
        </q-form>
      </q-card-section>
    </q-card>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import { useQuasar } from 'quasar'
import { comunicadoService } from 'src/api/services/comunicado.service'

const router = useRouter()
const route = useRoute()
const $q = useQuasar()

const loading = ref(false)
const imageFile = ref(null)
const imagePreview = ref(null)

const categorias = ref(['Importante', 'Informativo', 'Actualización', 'Aviso'])

const form = ref({
  titulo: '',
  categoria: null,
  contenido: '',
  resumen: '',
  imagen_url: null,
  destacado: false,
  estado: 'borrador'
})

const isEditMode = computed(() => !!route.params.id)

const onImageSelect = (file) => {
  if (file) {
    const reader = new FileReader()
    reader.onload = (e) => {
      imagePreview.value = e.target.result
    }
    reader.readAsDataURL(file)
  }
}

const updateResumen = () => {
  if (form.value.contenido) {
    // Remover tags HTML
    const text = form.value.contenido.replace(/<[^>]*>/g, '')
    form.value.resumen = text.substring(0, 150) + '...'
  }
}

const onSubmit = async () => {
  try {
    loading.value = true

    const formData = new FormData()
    formData.append('titulo', form.value.titulo)
    formData.append('categoria', form.value.categoria)
    formData.append('contenido', form.value.contenido)
    formData.append('resumen', form.value.resumen)
    formData.append('destacado', form.value.destacado)
    formData.append('estado', form.value.estado)

    if (imageFile.value) {
      formData.append('imagen', imageFile.value)
    }

    if (isEditMode.value) {
      await comunicadoService.update(route.params.id, formData)
      $q.notify({
        type: 'positive',
        message: 'Comunicado actualizado correctamente',
        position: 'top'
      })
    } else {
      await comunicadoService.create(formData)
      $q.notify({
        type: 'positive',
        message: 'Comunicado creado correctamente',
        position: 'top'
      })
    }

    router.push({ name: 'comunicados.index' })
  } catch (error) {
    console.error('Error:', error)
    $q.notify({
      type: 'negative',
      message: error.response?.data?.message || 'Error al guardar el comunicado',
      position: 'top'
    })
  } finally {
    loading.value = false
  }
}

onMounted(async () => {
  if (isEditMode.value) {
    try {
      const response = await comunicadoService.getById(route.params.id)
      form.value = response.data
    } catch (error) {
      console.error('Error loading comunicado:', error)
      $q.notify({
        type: 'negative',
        message: 'Error al cargar el comunicado',
        position: 'top'
      })
    }
  }
})
</script>

<style scoped>
.comunicado-form-page {
  max-width: 900px;
  margin: 0 auto;
}
</style>
