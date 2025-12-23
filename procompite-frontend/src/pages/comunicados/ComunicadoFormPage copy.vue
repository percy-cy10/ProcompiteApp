<template>
  <div class="page-container">
    <!-- HEADER -->
    <div class="form-header q-pb-lg">
      <div class="header-content">
        <div class="header-left">
          <q-btn
            flat
            round
            icon="arrow_back"
            @click="cancelar"
            class="q-mr-md"
          />
          <div>
            <h1 class="text-h4 text-weight-medium q-my-none">
              {{ formTitle }}
            </h1>
            <div class="text-subtitle2 text-grey-6">
              {{ formSubtitle }}
            </div>
          </div>
        </div>

        <div class="header-actions">
          <q-btn
            outline
            color="grey-7"
            icon="cancel"
            label="Cancelar"
            @click="cancelar"
            class="q-mr-sm"
          />
          <q-btn
            :loading="guardando"
            :disable="!formValid"
            color="primary"
            icon="save"
            label="Guardar"
            @click="guardarComunicado"
          >
            <q-tooltip v-if="!formValid">
              Complete los campos requeridos
            </q-tooltip>
          </q-btn>

          <q-btn
            v-if="modoEdicion && comunicadoActual.id"
            flat
            color="negative"
            icon="delete"
            @click="confirmarEliminar"
            class="q-ml-sm"
          >
            <q-tooltip>Eliminar</q-tooltip>
          </q-btn>
        </div>
      </div>

      <q-linear-progress
        v-if="guardando"
        indeterminate
        color="primary"
        class="q-mt-md"
      />
    </div>

    <!-- ALERTS -->
    <transition name="slide-down">
      <q-banner
        v-if="mensajeExito"
        class="bg-positive text-white q-mb-md"
      >
        <template v-slot:avatar>
          <q-icon name="check_circle" />
        </template>
        {{ mensajeExito }}
      </q-banner>
    </transition>

    <transition name="slide-down">
      <q-banner
        v-if="mensajeError"
        class="bg-negative text-white q-mb-md"
      >
        <template v-slot:avatar>
          <q-icon name="error" />
        </template>
        {{ mensajeError }}
      </q-banner>
    </transition>

    <!-- FORM CONTENT -->
    <div class="form-content">
      <div class="form-grid">
        <!-- LEFT COLUMN - BASIC INFO -->
        <div class="form-left">
          <!-- TITLE & CONTENT CARD -->
          <q-card class="form-card q-mb-lg">
            <q-card-section class="card-header">
              <div class="text-h6 text-weight-medium">
                <q-icon name="description" class="q-mr-sm" />
                Información del Comunicado
              </div>
              <div class="text-caption text-grey-6">
                Información principal y contenido
              </div>
            </q-card-section>

            <q-separator />

            <q-card-section class="q-pa-lg">
              <!-- TITLE -->
              <div class="form-field q-mb-lg">
                <label class="field-label">Título *</label>
                <q-input
                  v-model="comunicadoActual.titulo"
                  placeholder="Ingrese un título claro y descriptivo"
                  :rules="[val => !!val || 'El título es obligatorio']"
                  outlined
                  dense
                  counter
                  maxlength="200"
                  class="field-input"
                >
                  <template v-slot:prepend>
                    <q-icon name="title" />
                  </template>
                </q-input>
              </div>

              <!-- SUMMARY -->
              <div class="form-field q-mb-lg">
                <label class="field-label">Resumen</label>
                <q-input
                  v-model="comunicadoActual.resumen"
                  placeholder="Breve resumen del comunicado (opcional)"
                  type="textarea"
                  outlined
                  dense
                  rows="3"
                  counter
                  maxlength="500"
                  class="field-input"
                >
                  <template v-slot:prepend>
                    <q-icon name="subject" />
                  </template>
                </q-input>
              </div>

              <!-- CONTENT -->
              <div class="form-field">
                <label class="field-label">Contenido *</label>
                <q-editor
                  v-model="comunicadoActual.contenido"
                  :toolbar="editorToolbar"
                  min-height="200px"
                  :rules="[val => !!val || 'El contenido es obligatorio']"
                  placeholder="Escriba el contenido del comunicado..."
                  class="q-mt-xs"
                />
              </div>
            </q-card-section>
          </q-card>

          <!-- TAGS CARD -->
          <q-card class="form-card">
            <q-card-section class="card-header">
              <div class="text-h6 text-weight-medium">
                <q-icon name="local_offer" class="q-mr-sm" />
                Etiquetas
              </div>
              <div class="text-caption text-grey-6">
                Agregue etiquetas para categorizar
              </div>
            </q-card-section>

            <q-separator />

            <q-card-section class="q-pa-lg">
              <div class="form-field">
                <q-input
                  v-model="tagsInput"
                  placeholder="Escriba una etiqueta y presione Enter"
                  outlined
                  dense
                  @keydown.enter.prevent="agregarTag"
                  class="field-input"
                >
                  <template v-slot:prepend>
                    <q-icon name="tag" />
                  </template>
                  <template v-slot:append>
                    <q-btn
                      flat
                      dense
                      icon="add"
                      @click="agregarTag"
                      size="sm"
                    />
                  </template>
                </q-input>

                <!-- TAGS LIST -->
                <div class="tags-container q-mt-md" v-if="comunicadoActual.tags && comunicadoActual.tags.length > 0">
                  <q-chip
                    v-for="(tag, index) in comunicadoActual.tags"
                    :key="index"
                    removable
                    @remove="removerTag(index)"
                    color="blue-grey-1"
                    text-color="blue-grey-9"
                    class="q-mb-xs q-mr-xs"
                    size="sm"
                  >
                    {{ tag }}
                  </q-chip>
                </div>
              </div>
            </q-card-section>
          </q-card>
        </div>

        <!-- RIGHT COLUMN - METADATA & FILES -->
        <div class="form-right">
          <!-- PUBLISHING CARD -->
          <q-card class="form-card q-mb-lg">
            <q-card-section class="card-header">
              <div class="text-h6 text-weight-medium">
                <q-icon name="publish" class="q-mr-sm" />
                Publicación
              </div>
              <div class="text-caption text-grey-6">
                Configuración de publicación
              </div>
            </q-card-section>

            <q-separator />

            <q-card-section class="q-pa-lg">
              <!-- CATEGORY -->
              <div class="form-field q-mb-lg">
                <label class="field-label">Categoría *</label>
                <q-select
                  v-model="comunicadoActual.categoria"
                  :options="categorias"
                  placeholder="Seleccione una categoría"
                  :rules="[val => !!val || 'La categoría es obligatoria']"
                  outlined
                  dense
                  emit-value
                  map-options
                  class="field-input"
                >
                  <template v-slot:prepend>
                    <q-icon name="category" />
                  </template>
                </q-select>
              </div>

              <!-- STATUS -->
              <div class="form-field q-mb-lg">
                <label class="field-label">Estado *</label>
                <q-select
                  v-model="comunicadoActual.estado"
                  :options="estados"
                  placeholder="Seleccione el estado"
                  :rules="[val => !!val || 'El estado es obligatorio']"
                  outlined
                  dense
                  emit-value
                  map-options
                  class="field-input"
                >
                  <template v-slot:prepend>
                    <q-icon name="flag" />
                  </template>
                </q-select>
              </div>

              <!-- PUBLICATION DATE -->
              <div class="form-field q-mb-lg">
                <label class="field-label">Fecha de Publicación *</label>
                <q-input
                  v-model="comunicadoActual.fecha_publicacion"
                  :rules="[val => !!val || 'La fecha es obligatoria']"
                  outlined
                  dense
                  class="field-input"
                >
                  <template v-slot:prepend>
                    <q-icon name="event" class="cursor-pointer">
                      <q-popup-proxy cover>
                        <q-date
                          v-model="comunicadoActual.fecha_publicacion"
                          mask="YYYY-MM-DD HH:mm"
                        />
                      </q-popup-proxy>
                    </q-icon>
                  </template>
                  <template v-slot:append>
                    <q-icon name="access_time" class="cursor-pointer">
                      <q-popup-proxy cover>
                        <q-time
                          v-model="comunicadoActual.fecha_publicacion"
                          mask="YYYY-MM-DD HH:mm"
                          format24h
                        />
                      </q-popup-proxy>
                    </q-icon>
                  </template>
                </q-input>
              </div>

              <!-- PRIORITY & FEATURED -->
              <div class="row q-col-gutter-md">
                <div class="col-6">
                  <div class="form-field">
                    <label class="field-label">Prioridad</label>
                    <q-input
                      v-model="comunicadoActual.prioridad"
                      type="number"
                      min="0"
                      max="100"
                      outlined
                      dense
                      class="field-input"
                    >
                      <template v-slot:prepend>
                        <q-icon name="priority_high" />
                      </template>
                    </q-input>
                  </div>
                </div>
                <div class="col-6">
                  <div class="form-field">
                    <label class="field-label">Destacado</label>
                    <q-toggle
                      v-model="comunicadoActual.destacado"
                      color="amber"
                      class="q-pt-md"
                      size="lg"
                    />
                  </div>
                </div>
              </div>
            </q-card-section>
          </q-card>

          <!-- COVER IMAGE CARD -->
          <q-card class="form-card q-mb-lg">
            <q-card-section class="card-header">
              <div class="text-h6 text-weight-medium">
                <q-icon name="photo" class="q-mr-sm" />
                Imagen de Portada
              </div>
              <div class="text-caption text-grey-6">
                Imagen principal del comunicado
              </div>
            </q-card-section>

            <q-separator />

            <q-card-section class="q-pa-lg">
              <div class="image-upload-container">
                <!-- IMAGE PREVIEW -->
                <div v-if="comunicadoActual.imagen_portada" class="image-preview">
                  <q-img
                    :src="comunicadoActual.imagen_portada"
                    :ratio="16/9"
                    class="rounded-borders"
                  >
                    <div class="image-overlay">
                      <q-btn
                        round
                        flat
                        icon="delete"
                        color="white"
                        @click="removerImagen"
                        size="sm"
                      />
                      <q-btn
                        round
                        flat
                        icon="edit"
                        color="white"
                        @click="triggerImageUpload"
                        size="sm"
                        class="q-ml-xs"
                      >
                        <q-tooltip>Cambiar imagen</q-tooltip>
                      </q-btn>
                    </div>
                  </q-img>
                  <div class="image-info q-mt-sm">
                    <div class="text-caption text-grey-7">
                      {{ comunicadoActual.imagen_portada_original_name }}
                    </div>
                    <div class="text-caption text-grey-6">
                      {{ formatBytes(comunicadoActual.imagen_portada_size) }}
                    </div>
                  </div>
                </div>

                <!-- UPLOAD AREA -->
                <div v-else class="upload-area" @click="triggerImageUpload">
                  <div class="upload-content">
                    <q-icon name="cloud_upload" size="xl" class="q-mb-sm" />
                    <div class="text-body2 q-mb-xs">
                      Haga clic para subir imagen
                    </div>
                    <div class="text-caption text-grey-6">
                      JPG, PNG o GIF • Máx. 5MB
                    </div>
                  </div>
                  <input
                    type="file"
                    ref="imageInput"
                    @change="manejarImagenSeleccionada"
                    accept=".jpg,.jpeg,.png,.gif"
                    hidden
                  />
                </div>
              </div>
            </q-card-section>
          </q-card>

          <!-- DOCUMENTS CARD - MÚLTIPLES ARCHIVOS -->
          <q-card class="form-card">
            <q-card-section class="card-header">
              <div class="text-h6 text-weight-medium">
                <q-icon name="attach_file" class="q-mr-sm" />
                Documentos Adjuntos
                <q-badge v-if="comunicadoActual.documentos.length > 0" color="primary" class="q-ml-sm">
                  {{ comunicadoActual.documentos.length }}
                </q-badge>
              </div>
              <div class="text-caption text-grey-6">
                Anexos, documentos o archivos relacionados
              </div>
            </q-card-section>

            <q-separator />

            <q-card-section class="q-pa-lg">
              <!-- DOCUMENT LIST -->
              <div v-if="comunicadoActual.documentos.length > 0" class="document-list q-mb-md">
                <div
                  v-for="(documento, index) in comunicadoActual.documentos"
                  :key="index"
                  class="document-item"
                >
                  <div class="document-info">
                    <q-icon
                      :name="getFileIcon(documento.tipo_archivo)"
                      size="md"
                      class="q-mr-sm"
                      :color="getFileColor(documento.tipo_archivo)"
                    />
                    <div class="document-details">
                      <div class="document-name text-body2 text-weight-medium">
                        {{ documento.nombre_archivo }}
                      </div>
                      <div class="document-meta">
                        <span class="text-caption text-grey-6 q-mr-sm">
                          {{ formatBytes(documento.tamanio_archivo) }}
                        </span>
                        <span class="text-caption text-grey-6">
                          {{ getFileType(documento.tipo_archivo) }}
                        </span>
                      </div>
                    </div>
                  </div>
                  <div class="document-actions">
                    <q-btn
                      flat
                      round
                      icon="visibility"
                      size="sm"
                      @click="verDocumento(documento)"
                    >
                      <q-tooltip>Vista previa</q-tooltip>
                    </q-btn>
                    <q-btn
                      flat
                      round
                      icon="delete"
                      size="sm"
                      color="negative"
                      @click="removerDocumento(index)"
                    >
                      <q-tooltip>Eliminar</q-tooltip>
                    </q-btn>
                  </div>
                </div>
              </div>

              <!-- UPLOAD AREA -->
              <div class="documents-upload">
                <div
                  class="upload-dropzone"
                  @click="triggerDocumentsUpload"
                  @dragover.prevent="onDragOver"
                  @dragleave.prevent="onDragLeave"
                  @drop.prevent="onDrop"
                  :class="{ 'drag-over': isDragging }"
                >
                  <div class="upload-dropzone-content">
                    <q-icon
                      name="cloud_upload"
                      size="xl"
                      class="q-mb-sm"
                      :color="isDragging ? 'primary' : 'grey-6'"
                    />
                    <div class="text-body2 q-mb-xs">
                      Arrastre y suelte archivos aquí o haga clic
                    </div>
                    <div class="text-caption text-grey-6">
                      PDF, DOC, XLS, PPT, ZIP • Máx. 10MB por archivo
                    </div>
                  </div>
                </div>

                <input
                  type="file"
                  ref="documentsInput"
                  @change="manejarDocumentosSeleccionados"
                  multiple
                  hidden
                />

                <!-- FILE TYPE HINTS -->
                <div class="file-types-hint q-mt-sm">
                  <div class="text-caption text-grey-7">
                    Tipos de archivo aceptados:
                  </div>
                  <div class="file-type-tags">
                    <q-badge color="blue-grey-1" text-color="blue-grey-9" class="q-mr-xs q-mb-xs">
                      PDF
                    </q-badge>
                    <q-badge color="blue-grey-1" text-color="blue-grey-9" class="q-mr-xs q-mb-xs">
                      DOC/DOCX
                    </q-badge>
                    <q-badge color="blue-grey-1" text-color="blue-grey-9" class="q-mr-xs q-mb-xs">
                      XLS/XLSX
                    </q-badge>
                    <q-badge color="blue-grey-1" text-color="blue-grey-9" class="q-mr-xs q-mb-xs">
                      PPT/PPTX
                    </q-badge>
                    <q-badge color="blue-grey-1" text-color="blue-grey-9" class="q-mr-xs q-mb-xs">
                      ZIP
                    </q-badge>
                  </div>
                </div>
              </div>
            </q-card-section>
          </q-card>
        </div>
      </div>
    </div>

    <!-- DELETE DIALOG -->
    <q-dialog v-model="dialogoEliminar" persistent>
      <q-card class="delete-dialog">
        <q-card-section class="row items-center">
          <q-icon name="warning" color="negative" size="md" class="q-mr-sm" />
          <span class="text-h6">Eliminar Comunicado</span>
        </q-card-section>

        <q-card-section class="q-pt-none">
          <p>¿Está seguro de eliminar este comunicado?</p>
          <p class="text-weight-medium q-mt-sm">
            "{{ comunicadoActual.titulo }}"
          </p>
          <p class="text-caption text-grey-6 q-mt-sm">
            Se eliminarán también todos los documentos adjuntos.
          </p>
        </q-card-section>

        <q-card-actions align="right">
          <q-btn flat label="Cancelar" color="grey" v-close-popup />
          <q-btn flat label="Eliminar" color="negative" @click="eliminarComunicado" />
        </q-card-actions>
      </q-card>
    </q-dialog>

    <!-- DOCUMENT PREVIEW DIALOG -->
    <q-dialog v-model="dialogoPreview" maximized>
      <q-card class="preview-dialog">
        <q-card-section class="row items-center">
          <q-icon name="picture_as_pdf" size="md" class="q-mr-sm" v-if="documentoPreview.tipo_archivo?.includes('pdf')" />
          <q-icon name="description" size="md" class="q-mr-sm" v-else />
          <span class="text-h6">{{ documentoPreview.nombre_archivo }}</span>
          <q-space />
          <q-btn flat round icon="close" v-close-popup />
        </q-card-section>

        <q-separator />

        <q-card-section class="preview-content">
          <div v-if="documentoPreview.tipo_archivo?.includes('pdf')" class="pdf-preview">
            <iframe
              :src="documentoPreview.archivo_url"
              width="100%"
              height="600"
              frameborder="0"
            ></iframe>
          </div>
          <div v-else-if="isImageFile(documentoPreview.tipo_archivo)" class="image-preview-full">
            <q-img
              :src="documentoPreview.archivo_url"
              fit="contain"
              style="max-height: 70vh;"
            />
          </div>
          <div v-else class="no-preview">
            <q-icon name="insert_drive_file" size="xl" class="q-mb-sm" />
            <div class="text-h6">Vista previa no disponible</div>
            <div class="text-body1 q-mt-sm">
              Este tipo de archivo no puede mostrarse en el navegador
            </div>
            <q-btn
              color="primary"
              label="Descargar archivo"
              @click="descargarDocumento(documentoPreview)"
              class="q-mt-md"
            />
          </div>
        </q-card-section>

        <q-card-actions align="right">
          <q-btn
            flat
            icon="download"
            label="Descargar"
            @click="descargarDocumento(documentoPreview)"
          />
          <q-btn flat label="Cerrar" v-close-popup />
        </q-card-actions>
      </q-card>
    </q-dialog>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted, watch } from 'vue'

import { useRoute, useRouter } from 'vue-router'
import { useQuasar } from 'quasar'

const $q = useQuasar()
const route = useRoute()
const router = useRouter()
const imageInput = ref(null)
const documentsInput = ref(null)

// MODES
const modoEdicion = ref(false)
const guardando = ref(false)
const dialogoEliminar = ref(false)
const dialogoPreview = ref(false)
const tagsInput = ref('')
const isDragging = ref(false)
const documentoPreview = ref({})

// MESSAGES
const mensajeExito = ref('')
const mensajeError = ref('')

// FORM DATA
const comunicadoActual = ref({
  id: null,
  titulo: '',
  contenido: '',
  resumen: '',
  categoria: 'general',
  fecha_publicacion: '',
  estado: 'borrador',
  tags: [],
  prioridad: 0,
  destacado: false,

  // Imagen de portada (única)
  imagen_portada: null,
  imagen_portada_original_name: null,
  imagen_portada_size: null,
  imagen_portada_mime_type: null,
  imagen_portada_extension: null,

  // Múltiples documentos adjuntos
  documentos: [],

  // Relationships
  user_id: 1,
  convocatoria_id: null
})

// OPTIONS
const categorias = [
  { label: 'General', value: 'general' },
  { label: 'Noticias', value: 'noticias' },
  { label: 'Eventos', value: 'eventos' },
  { label: 'Importante', value: 'importante' },
  { label: 'Urgente', value: 'urgente' },
  { label: 'Anuncio', value: 'anuncio' }
]

const estados = [
  { label: 'Borrador', value: 'borrador' },
  { label: 'Publicado', value: 'publicado' },
  { label: 'Archivado', value: 'archivado' }
]

// EDITOR CONFIG
const editorToolbar = [
  ['bold', 'italic', 'underline', 'strike'],
  ['link', 'unordered', 'ordered'],
  ['quote'],
  ['undo', 'redo'],
  ['viewsource']
]

// COMPUTED
const formTitle = computed(() => {
  return modoEdicion.value ? 'Editar Comunicado' : 'Nuevo Comunicado'
})

const formSubtitle = computed(() => {
  return modoEdicion.value
    ? 'Modifique la información del comunicado'
    : 'Complete el formulario para crear un nuevo comunicado'
})

const formValid = computed(() => {
  return comunicadoActual.value.titulo &&
         comunicadoActual.value.contenido &&
         comunicadoActual.value.categoria &&
         comunicadoActual.value.estado &&
         comunicadoActual.value.fecha_publicacion
})

// FILE TYPE HELPERS
const getFileIcon = (mimeType) => {
  if (!mimeType) return 'insert_drive_file'

  if (mimeType.includes('pdf')) return 'picture_as_pdf'
  if (mimeType.includes('word') || mimeType.includes('doc')) return 'description'
  if (mimeType.includes('excel') || mimeType.includes('sheet')) return 'table_chart'
  if (mimeType.includes('powerpoint') || mimeType.includes('presentation')) return 'slideshow'
  if (mimeType.includes('zip') || mimeType.includes('compressed')) return 'folder_zip'
  if (mimeType.includes('image')) return 'image'
  if (mimeType.includes('text')) return 'text_snippet'

  return 'insert_drive_file'
}

const getFileColor = (mimeType) => {
  if (!mimeType) return 'grey-6'

  if (mimeType.includes('pdf')) return 'negative'
  if (mimeType.includes('word') || mimeType.includes('doc')) return 'primary'
  if (mimeType.includes('excel') || mimeType.includes('sheet')) return 'positive'
  if (mimeType.includes('powerpoint') || mimeType.includes('presentation')) return 'warning'
  if (mimeType.includes('zip') || mimeType.includes('compressed')) return 'deep-purple'

  return 'grey-6'
}

const getFileType = (mimeType) => {
  if (!mimeType) return 'Archivo'

  if (mimeType.includes('pdf')) return 'PDF'
  if (mimeType.includes('word') || mimeType.includes('doc')) return 'Documento'
  if (mimeType.includes('excel') || mimeType.includes('sheet')) return 'Hoja de cálculo'
  if (mimeType.includes('powerpoint') || mimeType.includes('presentation')) return 'Presentación'
  if (mimeType.includes('zip') || mimeType.includes('compressed')) return 'Archivo comprimido'
  if (mimeType.includes('image')) return 'Imagen'
  if (mimeType.includes('text')) return 'Texto'

  return 'Archivo'
}

const isImageFile = (mimeType) => {
  return mimeType && mimeType.includes('image')
}

// METHODS
const triggerImageUpload = () => {
  imageInput.value.click()
}

const triggerDocumentsUpload = () => {
  documentsInput.value.click()
}

const onDragOver = () => {
  isDragging.value = true
}

const onDragLeave = () => {
  isDragging.value = false
}

const onDrop = (event) => {
  isDragging.value = false
  const files = Array.from(event.dataTransfer.files)
  procesarArchivosSeleccionados(files)
}

const agregarTag = () => {
  const tag = tagsInput.value.trim()
  if (tag && !comunicadoActual.value.tags.includes(tag)) {
    comunicadoActual.value.tags.push(tag)
    tagsInput.value = ''
  }
}

const removerTag = (index) => {
  comunicadoActual.value.tags.splice(index, 1)
}

const manejarImagenSeleccionada = (event) => {
  const file = event.target.files[0]
  if (file) {
    if (file.size > 5 * 1024 * 1024) {
      $q.notify({
        type: 'negative',
        message: 'La imagen no debe exceder los 5MB',
        position: 'top'
      })
      return
    }

    const reader = new FileReader()
    reader.onload = (e) => {
      comunicadoActual.value.imagen_portada = e.target.result
    }
    reader.readAsDataURL(file)

    comunicadoActual.value.imagen_portada_original_name = file.name
    comunicadoActual.value.imagen_portada_size = file.size
    comunicadoActual.value.imagen_portada_mime_type = file.type
    comunicadoActual.value.imagen_portada_extension = file.name.split('.').pop()

    event.target.value = ''
  }
}

const manejarDocumentosSeleccionados = (event) => {
  const files = Array.from(event.target.files)
  procesarArchivosSeleccionados(files)
  event.target.value = ''
}

const procesarArchivosSeleccionados = (files) => {
  const maxSize = 10 * 1024 * 1024 // 10MB
  const allowedTypes = [
    'application/pdf',
    'application/msword',
    'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
    'application/vnd.ms-excel',
    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
    'application/vnd.ms-powerpoint',
    'application/vnd.openxmlformats-officedocument.presentationml.presentation',
    'application/zip',
    'application/x-zip-compressed'
  ]

  const nuevosDocumentos = []

  files.forEach(file => {
    // Validar tamaño
    if (file.size > maxSize) {
      $q.notify({
        type: 'warning',
        message: `El archivo "${file.name}" excede el tamaño máximo (10MB)`,
        position: 'top'
      })
      return
    }

    // Validar tipo
    if (!allowedTypes.includes(file.type) && !file.type.startsWith('image/')) {
      $q.notify({
        type: 'warning',
        message: `El tipo de archivo "${file.name}" no está permitido`,
        position: 'top'
      })
      return
    }

    // Crear objeto documento
    const documento = {
      id: Date.now() + Math.random(),
      archivo_url: URL.createObjectURL(file),
      nombre_archivo: file.name,
      tipo_archivo: file.type,
      tamanio_archivo: file.size,
      extension: file.name.split('.').pop(),
      fecha_subida: new Date().toISOString()
    }

    nuevosDocumentos.push(documento)
  })

  // Agregar nuevos documentos al array
  comunicadoActual.value.documentos.push(...nuevosDocumentos)

  if (nuevosDocumentos.length > 0) {
    $q.notify({
      type: 'positive',
      message: `${nuevosDocumentos.length} documento(s) agregado(s)`,
      position: 'top'
    })
  }
}

const removerImagen = () => {
  comunicadoActual.value.imagen_portada = null
  comunicadoActual.value.imagen_portada_original_name = null
  comunicadoActual.value.imagen_portada_size = null
  comunicadoActual.value.imagen_portada_mime_type = null
  comunicadoActual.value.imagen_portada_extension = null
}

const removerDocumento = (index) => {
  // Liberar URL del objeto
  if (comunicadoActual.value.documentos[index].archivo_url) {
    URL.revokeObjectURL(comunicadoActual.value.documentos[index].archivo_url)
  }

  comunicadoActual.value.documentos.splice(index, 1)

  $q.notify({
    type: 'info',
    message: 'Documento eliminado',
    position: 'top'
  })
}

const verDocumento = (documento) => {
  documentoPreview.value = documento
  dialogoPreview.value = true
}

const descargarDocumento = (documento) => {
  if (documento.archivo_url) {
    const link = document.createElement('a')
    link.href = documento.archivo_url
    link.download = documento.nombre_archivo
    document.body.appendChild(link)
    link.click()
    document.body.removeChild(link)
  }
}

const formatBytes = (bytes, decimals = 2) => {
  if (!bytes || bytes === 0) return '0 Bytes'
  const k = 1024
  const dm = decimals < 0 ? 0 : decimals
  const sizes = ['Bytes', 'KB', 'MB', 'GB']
  const i = Math.floor(Math.log(bytes) / Math.log(k))
  return parseFloat((bytes / Math.pow(k, i)).toFixed(dm)) + ' ' + sizes[i]
}

const guardarComunicado = async () => {
  guardando.value = true
  mensajeExito.value = ''
  mensajeError.value = ''

  try {
    // Preparar datos para enviar
    const datosComunicado = {
      ...comunicadoActual.value,
      // Convertir documentos a formato para API
      documentos: comunicadoActual.value.documentos.map(doc => ({
        nombre_archivo: doc.nombre_archivo,
        tipo_archivo: doc.tipo_archivo,
        tamanio_archivo: doc.tamanio_archivo,
        extension: doc.extension
        // Nota: En un entorno real, necesitarías subir los archivos al servidor
        // y solo guardar las referencias
      }))
    }

    console.log('Datos a guardar:', datosComunicado)

    // Simular guardado
    await new Promise(resolve => setTimeout(resolve, 1000))

    const accion = modoEdicion.value ? 'actualizado' : 'creado'
    mensajeExito.value = `Comunicado ${accion} correctamente con ${comunicadoActual.value.documentos.length} documento(s) adjunto(s)`

    $q.notify({
      type: 'positive',
      message: `Comunicado ${accion} exitosamente`,
      position: 'top'
    })

    setTimeout(() => {
      router.push('/dashboard/comunicados')
    }, 1500)

  } catch {
    mensajeError.value = 'Error al guardar el comunicado'
    $q.notify({
      type: 'negative',
      message: 'Error al guardar el comunicado',
      position: 'top'
    })
  } finally {
    guardando.value = false
  }
}

const confirmarEliminar = () => {
  dialogoEliminar.value = true
}

const eliminarComunicado = async () => {
  dialogoEliminar.value = false

  try {
    // Limpiar URLs de documentos
    comunicadoActual.value.documentos.forEach(doc => {
      if (doc.archivo_url) {
        URL.revokeObjectURL(doc.archivo_url)
      }
    })

    await new Promise(resolve => setTimeout(resolve, 800))

    $q.notify({
      type: 'positive',
      message: 'Comunicado eliminado exitosamente',
      position: 'top'
    })

    router.push('/dashboard/comunicados')

  } catch {
    $q.notify({
      type: 'negative',
      message: 'Error al eliminar el comunicado',
      position: 'top'
    })
  }
}

const cancelar = () => {
  if (comunicadoActual.value.titulo || comunicadoActual.value.contenido || comunicadoActual.value.documentos.length > 0) {
    $q.dialog({
      title: 'Cambios sin guardar',
      message: 'Tiene cambios sin guardar. ¿Está seguro de salir?',
      cancel: true,
      persistent: true
    }).onOk(() => {
      // Limpiar URLs de documentos antes de salir
      comunicadoActual.value.documentos.forEach(doc => {
        if (doc.archivo_url) {
          URL.revokeObjectURL(doc.archivo_url)
        }
      })
      router.push('/dashboard/comunicados')
    })
  } else {
    router.push('/dashboard/comunicados')
  }
}

const cargarComunicadoParaEdicion = (id) => {
  // Datos de ejemplo con múltiples documentos
  const comunicadoEjemplo = {
    id: id,
    titulo: 'Comunicado con Documentos Adjuntos',
    contenido: '<p>Este comunicado incluye varios documentos adjuntos.</p>',
    resumen: 'Ejemplo de comunicado con múltiples anexos',
    categoria: 'importante',
    fecha_publicacion: '2024-12-15 10:00',
    estado: 'publicado',
    tags: ['ejemplo', 'documentos', 'adjuntos'],
    prioridad: 75,
    destacado: true,
    documentos: [
      {
        id: 1,
        nombre_archivo: 'manual_instrucciones.pdf',
        tipo_archivo: 'application/pdf',
        tamanio_archivo: 2456789,
        extension: 'pdf'
      },
      {
        id: 2,
        nombre_archivo: 'presentacion_ejemplo.pptx',
        tipo_archivo: 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
        tamanio_archivo: 3456789,
        extension: 'pptx'
      },
      {
        id: 3,
        nombre_archivo: 'datos_ejemplo.xlsx',
        tipo_archivo: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        tamanio_archivo: 1456789,
        extension: 'xlsx'
      }
    ],
    user_id: 1,
    convocatoria_id: null
  }

  comunicadoActual.value = { ...comunicadoEjemplo }
  modoEdicion.value = true
}

// INITIALIZATION
onMounted(() => {
  const id = route.params.id

  if (id) {
    cargarComunicadoParaEdicion(id)
  } else {
    const now = new Date()
    const year = now.getFullYear()
    const month = String(now.getMonth() + 1).padStart(2, '0')
    const day = String(now.getDate()).padStart(2, '0')
    const hours = String(now.getHours()).padStart(2, '0')
    const minutes = String(now.getMinutes()).padStart(2, '0')

    comunicadoActual.value.fecha_publicacion = `${year}-${month}-${day} ${hours}:${minutes}`
  }
})

// Limpiar URLs al desmontar
onUnmounted(() => {
  if (comunicadoActual.value.imagen_portada && comunicadoActual.value.imagen_portada.startsWith('blob:')) {
    URL.revokeObjectURL(comunicadoActual.value.imagen_portada)
  }

  comunicadoActual.value.documentos.forEach(doc => {
    if (doc.archivo_url && doc.archivo_url.startsWith('blob:')) {
      URL.revokeObjectURL(doc.archivo_url)
    }
  })
})

// WATCHERS
watch(() => comunicadoActual.value.titulo, (nuevoValor) => {
  if (nuevoValor.length > 200) {
    comunicadoActual.value.titulo = nuevoValor.substring(0, 200)
  }
})

watch(() => comunicadoActual.value.resumen, (nuevoValor) => {
  if (nuevoValor && nuevoValor.length > 500) {
    comunicadoActual.value.resumen = nuevoValor.substring(0, 500)
  }
})
</script>

<style scoped>
.page-container {
  max-width: 1400px;
  margin: 0 auto;
  padding: 24px;
}

/* HEADER */
.form-header {
  border-bottom: 1px solid #e0e0e0;
  margin-bottom: 24px;
}

.header-content {
  display: flex;
  justify-content: space-between;
  align-items: center;
  flex-wrap: wrap;
  gap: 16px;
}

.header-left {
  display: flex;
  align-items: center;
}

.header-actions {
  display: flex;
  align-items: center;
}

/* FORM CONTENT */
.form-content {
  margin-top: 24px;
}

.form-grid {
  display: grid;
  grid-template-columns: 1fr;
  gap: 24px;
}

@media (min-width: 992px) {
  .form-grid {
    grid-template-columns: 2fr 1fr;
  }
}

/* CARDS */
.form-card {
  border-radius: 12px;
  border: 1px solid #e0e0e0;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
  transition: box-shadow 0.3s ease;
}

.form-card:hover {
  box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
}

.card-header {
  padding: 20px 24px;
  background: #fafafa;
  border-radius: 12px 12px 0 0;
}

/* FORM FIELDS */
.form-field {
  margin-bottom: 20px;
}

.field-label {
  display: block;
  margin-bottom: 6px;
  font-weight: 500;
  color: #424242;
  font-size: 14px;
}

.field-input {
  width: 100%;
}

/* IMAGE UPLOAD */
.image-upload-container {
  width: 100%;
}

.upload-area {
  border: 2px dashed #e0e0e0;
  border-radius: 8px;
  padding: 48px 24px;
  text-align: center;
  cursor: pointer;
  transition: all 0.3s ease;
  background: #fafafa;
}

.upload-area:hover {
  border-color: #2196f3;
  background: #f5f9ff;
}

.upload-content {
  color: #757575;
}

.image-preview {
  position: relative;
}

.image-overlay {
  position: absolute;
  top: 8px;
  right: 8px;
  display: flex;
}

.image-info {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

/* DOCUMENTS */
.document-list {
  max-height: 300px;
  overflow-y: auto;
  padding-right: 8px;
}

.document-item {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 12px;
  margin-bottom: 8px;
  background: #fafafa;
  border: 1px solid #e0e0e0;
  border-radius: 8px;
  transition: all 0.3s ease;
}

.document-item:hover {
  background: #f5f5f5;
  border-color: #2196f3;
}

.document-info {
  display: flex;
  align-items: center;
  flex: 1;
  min-width: 0;
}

.document-details {
  flex: 1;
  min-width: 0;
}

.document-name {
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}

.document-meta {
  display: flex;
  align-items: center;
  margin-top: 4px;
}

.document-actions {
  display: flex;
  align-items: center;
  gap: 4px;
}

/* DOCUMENTS UPLOAD */
.documents-upload {
  width: 100%;
}

.upload-dropzone {
  border: 2px dashed #e0e0e0;
  border-radius: 8px;
  padding: 48px 24px;
  text-align: center;
  cursor: pointer;
  transition: all 0.3s ease;
  background: #fafafa;
}

.upload-dropzone:hover,
.upload-dropzone.drag-over {
  border-color: #2196f3;
  background: #f5f9ff;
}

.upload-dropzone.drag-over {
  border-style: solid;
  border-width: 3px;
}

.upload-dropzone-content {
  color: #757575;
}

.file-types-hint {
  margin-top: 16px;
}

.file-type-tags {
  display: flex;
  flex-wrap: wrap;
  margin-top: 8px;
}

/* TAGS */
.tags-container {
  display: flex;
  flex-wrap: wrap;
  gap: 4px;
}

/* DELETE DIALOG */
.delete-dialog {
  min-width: 400px;
  max-width: 500px;
  border-radius: 12px;
}

/* PREVIEW DIALOG */
.preview-dialog {
  min-width: 800px;
  max-width: 1200px;
  border-radius: 12px;
}

.preview-content {
  min-height: 400px;
  display: flex;
  align-items: center;
  justify-content: center;
}

.pdf-preview {
  width: 100%;
  height: 600px;
}

.image-preview-full {
  width: 100%;
  display: flex;
  justify-content: center;
}

.no-preview {
  text-align: center;
  padding: 48px;
}

/* ANIMATIONS */
.slide-down-enter-active,
.slide-down-leave-active {
  transition: all 0.3s ease;
}

.slide-down-enter-from,
.slide-down-leave-to {
  opacity: 0;
  transform: translateY(-20px);
}

/* RESPONSIVE */
@media (max-width: 768px) {
  .page-container {
    padding: 16px;
  }

  .header-content {
    flex-direction: column;
    align-items: stretch;
  }

  .header-actions {
    justify-content: flex-end;
    margin-top: 16px;
  }

  .form-card {
    margin-bottom: 16px;
  }

  .delete-dialog,
  .preview-dialog {
    min-width: unset;
    width: 90vw;
  }

  .document-item {
    flex-direction: column;
    align-items: flex-start;
    gap: 12px;
  }

  .document-actions {
    align-self: flex-end;
  }
}

/* SCROLLBAR */
::-webkit-scrollbar {
  width: 6px;
  height: 6px;
}

::-webkit-scrollbar-track {
  background: #f1f1f1;
  border-radius: 3px;
}

::-webkit-scrollbar-thumb {
  background: #c1c1c1;
  border-radius: 3px;
}

::-webkit-scrollbar-thumb:hover {
  background: #a8a8a8;
}

/* FOCUS STATES */
:focus-visible {
  outline: 2px solid #2196f3;
  outline-offset: 2px;
}

/* PLACEHOLDER STYLING */
::placeholder {
  color: #9e9e9e;
  opacity: 1;
}
</style>
