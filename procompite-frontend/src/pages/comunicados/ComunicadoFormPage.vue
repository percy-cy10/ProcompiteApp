<template>
  <q-page class="q-pa-lg">
    <!-- HEADER -->
    <div class="row items-center q-mb-lg">
      <div class="col">
        <div class="text-h4 text-primary q-mb-xs">
          {{ modoEdicion ? 'Editar Comunicado' : 'Nuevo Comunicado' }}
        </div>
        <div class="text-subtitle1 text-grey-7">
          {{ modoEdicion ? 'Modifique la información del comunicado' : 'Complete el formulario para crear un nuevo comunicado' }}
        </div>
      </div>
      <div class="col-auto">
        <q-btn
          flat
          icon="arrow_back"
          label="Volver"
          @click="cancelar"
          color="grey-7"
          class="q-mr-md"
        />
      </div>
    </div>

    <!-- MENSAJES DE ALERTA -->
    <q-banner
      v-if="mensajeExito"
      class="bg-positive text-white q-mb-md"
    >
      <template v-slot:avatar>
        <q-icon name="check_circle" />
      </template>
      {{ mensajeExito }}
      <template v-slot:action>
        <q-btn flat label="Cerrar" @click="mensajeExito = ''" />
      </template>
    </q-banner>

    <q-banner
      v-if="mensajeError"
      class="bg-negative text-white q-mb-md"
    >
      <template v-slot:avatar>
        <q-icon name="error" />
      </template>
      {{ mensajeError }}
      <template v-slot:action>
        <q-btn flat label="Cerrar" @click="mensajeError = ''" />
      </template>
    </q-banner>

    <!-- FORMULARIO -->
    <div class="row q-col-gutter-xl">
      <!-- COLUMNA IZQUIERDA - INFORMACIÓN PRINCIPAL -->
      <div class="col-12 col-md-8">
        <!-- INFORMACIÓN BÁSICA -->
        <q-card class="q-mb-lg shadow-1">
          <q-card-section class="bg-primary text-white">
            <div class="text-h6">
              <q-icon name="description" class="q-mr-sm" />
              Información del Comunicado
            </div>
          </q-card-section>

          <q-separator />

          <q-card-section>
            <!-- TÍTULO -->
            <div class="q-mb-lg">
              <q-input
                v-model="form.titulo"
                label="Título *"
                placeholder="Ingrese el título del comunicado"
                :rules="[val => !!val || 'El título es obligatorio']"
                outlined
                dense
                counter
                maxlength="200"
                class="q-mb-sm"
              >
                <template v-slot:prepend>
                  <q-icon name="title" />
                </template>
              </q-input>
              <div class="text-caption text-grey-6">
                Escriba un título claro y descriptivo (máx. 200 caracteres)
              </div>
            </div>

            <!-- RESUMEN -->
            <div class="q-mb-lg">
              <q-input
                v-model="form.resumen"
                label="Resumen"
                placeholder="Resumen breve del comunicado (opcional)"
                type="textarea"
                outlined
                dense
                rows="3"
                counter
                maxlength="500"
                class="q-mb-sm"
              >
                <template v-slot:prepend>
                  <q-icon name="subject" />
                </template>
              </q-input>
              <div class="text-caption text-grey-6">
                Breve descripción que aparecerá en los listados (máx. 500 caracteres)
              </div>
            </div>

            <!-- CONTENIDO -->
            <div class="q-mb-md">
              <div class="text-subtitle2 q-mb-sm text-grey-8">Contenido *</div>
              <q-editor
                v-model="form.contenido"
                :toolbar="editorToolbar"
                min-height="200px"
                placeholder="Escriba el contenido completo del comunicado..."
                :rules="[val => !!val || 'El contenido es obligatorio']"
              />
              <div class="text-caption text-grey-6 q-mt-sm">
                Contenido principal del comunicado. Puede incluir formato y enlaces.
              </div>
            </div>
          </q-card-section>
        </q-card>

        <!-- ETIQUETAS -->
        <q-card class="q-mb-lg shadow-1">
          <q-card-section class="bg-blue-grey-1">
            <div class="text-h6">
              <q-icon name="local_offer" class="q-mr-sm" />
              Etiquetas
            </div>
          </q-card-section>

          <q-separator />

          <q-card-section>
            <div class="row items-center q-mb-md">
              <div class="col">
                <q-input
                  v-model="nuevaEtiqueta"
                  label="Agregar etiqueta"
                  placeholder="Escriba y presione Enter"
                  outlined
                  dense
                  @keydown.enter.prevent="agregarEtiqueta"
                >
                  <template v-slot:prepend>
                    <q-icon name="add" />
                  </template>
                </q-input>
              </div>
              <div class="col-auto q-pl-md">
                <q-btn
                  color="primary"
                  icon="add"
                  label="Agregar"
                  @click="agregarEtiqueta"
                  dense
                />
              </div>
            </div>

            <!-- LISTA DE ETIQUETAS -->
            <div v-if="form.tags && form.tags.length > 0" class="q-pa-sm bg-grey-2 rounded-borders">
              <div class="text-subtitle2 q-mb-xs text-grey-7">Etiquetas agregadas:</div>
              <div class="row q-gutter-xs">
                <q-chip
                  v-for="(tag, index) in form.tags"
                  :key="index"
                  removable
                  @remove="removerEtiqueta(index)"
                  color="primary"
                  text-color="white"
                  size="md"
                >
                  {{ tag }}
                </q-chip>
              </div>
            </div>
            <div v-else class="text-center q-py-md text-grey-6">
              <q-icon name="info" size="sm" class="q-mr-xs" />
              No hay etiquetas agregadas
            </div>
          </q-card-section>
        </q-card>
      </div>

      <!-- COLUMNA DERECHA - CONFIGURACIÓN Y ARCHIVOS -->
      <div class="col-12 col-md-4">
        <!-- CONFIGURACIÓN DE PUBLICACIÓN -->
        <q-card class="q-mb-lg shadow-1">
          <q-card-section class="bg-teal text-white">
            <div class="text-h6">
              <q-icon name="publish" class="q-mr-sm" />
              Configuración de Publicación
            </div>
          </q-card-section>

          <q-separator />

          <q-card-section>
            <!-- CATEGORÍA -->
            <div class="q-mb-md">
              <q-select
                v-model="form.categoria"
                :options="categorias"
                label="Categoría *"
                :rules="[val => !!val || 'La categoría es obligatoria']"
                outlined
                dense
                emit-value
                map-options
              >
                <template v-slot:prepend>
                  <q-icon name="category" />
                </template>
              </q-select>
            </div>

            <!-- ESTADO -->
            <div class="q-mb-md">
              <q-select
                v-model="form.estado"
                :options="estados"
                label="Estado *"
                :rules="[val => !!val || 'El estado es obligatorio']"
                outlined
                dense
                emit-value
                map-options
              >
                <template v-slot:prepend>
                  <q-icon name="flag" />
                </template>
              </q-select>
            </div>

            <!-- FECHA DE PUBLICACIÓN -->
            <div class="q-mb-md">
              <q-input
                v-model="form.fecha_publicacion"
                label="Fecha de Publicación *"
                :rules="[val => !!val || 'La fecha es obligatoria']"
                outlined
                dense
              >
                <template v-slot:prepend>
                  <q-icon name="event" class="cursor-pointer">
                    <q-popup-proxy cover transition-show="scale" transition-hide="scale">
                      <q-date
                        v-model="form.fecha_publicacion"
                        mask="YYYY-MM-DD HH:mm"
                      />
                    </q-popup-proxy>
                  </q-icon>
                </template>
                <template v-slot:append>
                  <q-icon name="access_time" class="cursor-pointer">
                    <q-popup-proxy cover transition-show="scale" transition-hide="scale">
                      <q-time
                        v-model="form.fecha_publicacion"
                        mask="YYYY-MM-DD HH:mm"
                        format24h
                      />
                    </q-popup-proxy>
                  </q-icon>
                </template>
              </q-input>
            </div>

            <!-- PRIORIDAD Y DESTACADO -->
            <div class="row q-col-gutter-md">
              <div class="col-7">
                <q-input
                  v-model="form.prioridad"
                  label="Prioridad"
                  type="number"
                  min="0"
                  max="100"
                  outlined
                  dense
                >
                  <template v-slot:prepend>
                    <q-icon name="priority_high" />
                  </template>
                </q-input>
              </div>
              <div class="col-5">
                <div class="q-pt-md text-center">
                  <q-toggle
                    v-model="form.destacado"
                    label="Destacado"
                    color="amber"
                    size="lg"
                  />
                </div>
              </div>
            </div>
          </q-card-section>
        </q-card>

        <!-- IMAGEN DE PORTADA -->
        <q-card class="q-mb-lg shadow-1">
          <q-card-section class="bg-cyan text-white">
            <div class="text-h6">
              <q-icon name="photo" class="q-mr-sm" />
              Imagen de Portada
            </div>
          </q-card-section>

          <q-separator />

          <q-card-section>
            <div class="text-center">
              <!-- VISTA PREVIA -->
              <div v-if="form.imagen_portada_preview" class="q-mb-md">
                <q-img
                  :src="form.imagen_portada_preview"
                  :ratio="16/9"
                  class="rounded-borders"
                  style="max-height: 200px;"
                >
                  <div class="absolute-top-right q-pa-xs">
                    <q-btn
                      round
                      dense
                      flat
                      icon="close"
                      color="white"
                      size="sm"
                      @click="removerImagenPortada"
                    />
                  </div>
                </q-img>
                <div class="text-caption text-grey-6 q-mt-xs">
                  {{ form.imagen_portada_nombre || 'Imagen de portada' }}
                </div>
              </div>

              <!-- ÁREA DE SUBIDA -->
              <div
                v-else
                class="upload-area q-pa-xl"
                @click="seleccionarImagen"
                @dragover.prevent
                @drop.prevent="manejarDropImagen"
              >
                <q-icon name="cloud_upload" size="xl" color="grey-6" />
                <div class="text-subtitle1 q-mt-sm text-grey-7">
                  Arrastre o haga clic para subir
                </div>
                <div class="text-caption text-grey-6 q-mt-xs">
                  JPG, PNG, GIF • Máx. 5MB
                </div>
              </div>

              <input
                type="file"
                ref="imagenInput"
                @change="manejarImagenSeleccionada"
                accept=".jpg,.jpeg,.png,.gif"
                hidden
              />

              <q-btn
                v-if="!form.imagen_portada_preview"
                color="primary"
                icon="photo"
                label="Seleccionar Imagen"
                @click="seleccionarImagen"
                class="q-mt-md"
                outline
              />
            </div>
          </q-card-section>
        </q-card>

        <!-- DOCUMENTOS ADJUNTOS -->
        <q-card class="shadow-1">
          <q-card-section class="bg-purple text-white">
            <div class="text-h6">
              <q-icon name="attach_file" class="q-mr-sm" />
              Documentos Adjuntos
              <q-badge v-if="documentos.length > 0" color="white" text-color="purple" class="q-ml-sm">
                {{ documentos.length }}
              </q-badge>
            </div>
          </q-card-section>

          <q-separator />

          <q-card-section>
            <!-- LISTA DE DOCUMENTOS -->
            <div v-if="documentos.length > 0" class="q-mb-md">
              <div class="text-subtitle2 q-mb-sm text-grey-7">Documentos:</div>
              <q-list bordered separator class="rounded-borders">
                <q-item
                  v-for="(documento, index) in documentos"
                  :key="index"
                  class="q-mb-xs"
                >
                  <q-item-section avatar>
                    <q-icon
                      :name="getFileIcon(documento.tipo)"
                      :color="getFileColor(documento.tipo)"
                    />
                  </q-item-section>
                  <q-item-section>
                    <q-item-label class="text-weight-medium">
                      {{ documento.nombre || documento.nombre_original }}
                    </q-item-label>
                    <q-item-label caption>
                      {{ formatBytes(documento.tamanio) }} • {{ documento.extension }}
                    </q-item-label>
                  </q-item-section>
                  <q-item-section side>
                    <div class="row q-gutter-xs">
                      <q-btn
                        flat
                        round
                        dense
                        icon="visibility"
                        size="sm"
                        color="info"
                        @click="verDocumento(documento)"
                      >
                        <q-tooltip>Vista previa</q-tooltip>
                      </q-btn>
                      <q-btn
                        flat
                        round
                        dense
                        icon="delete"
                        size="sm"
                        color="negative"
                        @click="removerDocumento(index)"
                      >
                        <q-tooltip>Eliminar</q-tooltip>
                      </q-btn>
                    </div>
                  </q-item-section>
                </q-item>
              </q-list>
            </div>

            <!-- ÁREA DE SUBIDA -->
            <div
              class="upload-area q-pa-lg text-center"
              @click="seleccionarDocumentos"
              @dragover.prevent
              @drop.prevent="manejarDropDocumentos"
            >
              <q-icon name="cloud_upload" size="lg" color="grey-6" />
              <div class="text-body1 q-mt-sm text-grey-7">
                Arrastre documentos aquí o haga clic
              </div>
              <div class="text-caption text-grey-6 q-mt-xs">
                PDF, DOC, XLS, PPT, ZIP • Máx. 10MB por archivo
              </div>
            </div>

            <input
              type="file"
              ref="documentosInput"
              @change="manejarDocumentosSeleccionados"
              multiple
              hidden
            />

            <!-- TIPOS PERMITIDOS -->
            <div class="q-mt-md">
              <div class="text-caption text-grey-7 q-mb-xs">Tipos permitidos:</div>
              <div class="row q-gutter-xs">
                <q-badge outline color="primary" class="q-pa-xs">
                  PDF
                </q-badge>
                <q-badge outline color="primary" class="q-pa-xs">
                  DOC/DOCX
                </q-badge>
                <q-badge outline color="primary" class="q-pa-xs">
                  XLS/XLSX
                </q-badge>
                <q-badge outline color="primary" class="q-pa-xs">
                  PPT/PPTX
                </q-badge>
                <q-badge outline color="primary" class="q-pa-xs">
                  ZIP
                </q-badge>
                <q-badge outline color="primary" class="q-pa-xs">
                  Imágenes
                </q-badge>
              </div>
            </div>
          </q-card-section>
        </q-card>
      </div>
    </div>

    <!-- BOTONES DE ACCIÓN -->
    <div class="row justify-end q-mt-xl q-pt-lg border-top">
      <div class="col-auto">
        <q-btn
          flat
          color="grey-7"
          icon="cancel"
          label="Cancelar"
          @click="cancelar"
          class="q-mr-md"
        />

        <q-btn
          v-if="modoEdicion"
          color="negative"
          icon="delete"
          label="Eliminar"
          @click="confirmarEliminacion"
          class="q-mr-md"
          outline
        />

        <q-btn
          :loading="guardando"
          :disable="!formValido"
          color="primary"
          icon="save"
          label="Guardar"
          @click="guardarComunicado"
        >
          <q-tooltip v-if="!formValido">
            Complete los campos requeridos
          </q-tooltip>
        </q-btn>
      </div>
    </div>

    <!-- DIALOGO DE ELIMINACIÓN -->
    <q-dialog v-model="mostrarDialogoEliminar" persistent>
      <q-card style="min-width: 350px">
        <q-card-section class="row items-center">
          <q-avatar icon="warning" color="negative" text-color="white" />
          <span class="q-ml-sm text-h6">Confirmar eliminación</span>
        </q-card-section>

        <q-card-section>
          ¿Está seguro de eliminar este comunicado?
          <div class="text-weight-medium q-mt-sm">
            "{{ form.titulo }}"
          </div>
        </q-card-section>

        <q-card-actions align="right">
          <q-btn flat label="Cancelar" color="grey" v-close-popup />
          <q-btn flat label="Eliminar" color="negative" @click="eliminarComunicado" />
        </q-card-actions>
      </q-card>
    </q-dialog>

    <!-- DIALOGO DE VISTA PREVIA -->
    <q-dialog v-model="mostrarVistaPrevia" maximized>
      <q-card>
        <q-card-section class="row items-center bg-primary text-white">
          <q-icon name="visibility" class="q-mr-sm" />
          <div class="text-h6">Vista previa: {{ documentoVistaPrevia?.nombre }}</div>
          <q-space />
          <q-btn flat round dense icon="close" v-close-popup />
        </q-card-section>

        <q-card-section class="preview-content">
          <div v-if="esImagen(documentoVistaPrevia?.tipo)" class="text-center">
            <q-img
              :src="documentoVistaPrevia?.ruta || documentoVistaPrevia?.archivo_url"
              fit="contain"
              style="max-height: 70vh; max-width: 100%;"
            />
          </div>
          <div v-else-if="esPDF(documentoVistaPrevia?.tipo)" class="pdf-preview">
            <iframe
              :src="documentoVistaPrevia?.ruta || documentoVistaPrevia?.archivo_url"
              width="100%"
              height="600"
              frameborder="0"
            />
          </div>
          <div v-else class="text-center q-pa-xl">
            <q-icon name="insert_drive_file" size="xl" color="grey-5" class="q-mb-md" />
            <div class="text-h6 text-grey-7">Vista previa no disponible</div>
            <div class="text-body1 q-mt-sm text-grey-6">
              Este tipo de archivo no puede mostrarse en el navegador
            </div>
            <q-btn
              color="primary"
              icon="download"
              label="Descargar archivo"
              @click="descargarDocumento(documentoVistaPrevia)"
              class="q-mt-md"
            />
          </div>
        </q-card-section>

        <q-card-actions align="right">
          <q-btn flat label="Cerrar" v-close-popup />
        </q-card-actions>
      </q-card>
    </q-dialog>
  </q-page>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useQuasar } from 'quasar'
import { comunicadoService } from 'src/api/services/comunicado.service'

const $q = useQuasar()
const route = useRoute()
const router = useRouter()

// Referencias a inputs
const imagenInput = ref(null)
const documentosInput = ref(null)

// Estado
const modoEdicion = ref(false)
const guardando = ref(false)
const mostrarDialogoEliminar = ref(false)
const mostrarVistaPrevia = ref(false)
const nuevaEtiqueta = ref('')

// Datos del formulario
const form = ref({
  titulo: '',
  contenido: '',
  resumen: '',
  categoria: 'general',
  estado: 'borrador',
  fecha_publicacion: '',
  tags: [],
  prioridad: 0,
  destacado: false,

  // Imagen de portada
  imagen_portada: null,
  imagen_portada_preview: null,
  imagen_portada_file: null,
  imagen_portada_nombre: null,
  imagen_portada_size: null,
  imagen_portada_mime_type: null,
  imagen_portada_extension: null
})

// Documentos adjuntos
const documentos = ref([])
const documentosNuevos = ref([])
const documentosEliminados = ref([])

// Vista previa de documento
const documentoVistaPrevia = ref(null)

// Mensajes
const mensajeExito = ref('')
const mensajeError = ref('')

// Opciones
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

// Configuración del editor
const editorToolbar = [
  ['bold', 'italic', 'underline', 'strike'],
  ['link', 'unordered', 'ordered'],
  ['quote'],
  ['undo', 'redo'],
  ['viewsource']
]

// Computed
const formValido = computed(() => {
  return form.value.titulo &&
         form.value.contenido &&
         form.value.categoria &&
         form.value.estado &&
         form.value.fecha_publicacion
})

// Métodos auxiliares
const getFileIcon = (tipo) => {
  if (!tipo) return 'insert_drive_file'
  if (tipo.includes('pdf')) return 'picture_as_pdf'
  if (tipo.includes('word') || tipo.includes('doc')) return 'description'
  if (tipo.includes('excel') || tipo.includes('sheet')) return 'table_chart'
  if (tipo.includes('powerpoint') || tipo.includes('presentation')) return 'slideshow'
  if (tipo.includes('zip')) return 'folder_zip'
  if (tipo.includes('image')) return 'image'
  return 'insert_drive_file'
}

const getFileColor = (tipo) => {
  if (!tipo) return 'grey'
  if (tipo.includes('pdf')) return 'negative'
  if (tipo.includes('word') || tipo.includes('doc')) return 'primary'
  if (tipo.includes('excel') || tipo.includes('sheet')) return 'positive'
  if (tipo.includes('powerpoint') || tipo.includes('presentation')) return 'warning'
  if (tipo.includes('zip')) return 'deep-purple'
  return 'grey'
}

const esImagen = (tipo) => {
  return tipo && tipo.includes('image')
}

const esPDF = (tipo) => {
  return tipo && tipo.includes('pdf')
}

const formatBytes = (bytes, decimals = 2) => {
  if (!bytes || bytes === 0) return '0 Bytes'
  const k = 1024
  const dm = decimals < 0 ? 0 : decimals
  const sizes = ['Bytes', 'KB', 'MB', 'GB']
  const i = Math.floor(Math.log(bytes) / Math.log(k))
  return parseFloat((bytes / Math.pow(k, i)).toFixed(dm)) + ' ' + sizes[i]
}

// Función para obtener nombre sin extensión
const obtenerNombreSinExtension = (filename) => {
  const dotIndex = filename.lastIndexOf('.')
  return dotIndex === -1 ? filename : filename.substring(0, dotIndex)
}

// Métodos de etiquetas
const agregarEtiqueta = () => {
  const tag = nuevaEtiqueta.value.trim()
  if (tag && !form.value.tags.includes(tag)) {
    form.value.tags.push(tag)
    nuevaEtiqueta.value = ''
  }
}

const removerEtiqueta = (index) => {
  form.value.tags.splice(index, 1)
}

// Métodos de archivos
const seleccionarImagen = () => {
  imagenInput.value.click()
}

const seleccionarDocumentos = () => {
  documentosInput.value.click()
}

const manejarImagenSeleccionada = (event) => {
  const file = event.target.files[0]
  if (!file) return

  if (file.size > 5 * 1024 * 1024) {
    $q.notify({
      type: 'negative',
      message: 'La imagen no debe exceder los 5MB',
      position: 'top'
    })
    return
  }

  // Crear vista previa
  const reader = new FileReader()
  reader.onload = (e) => {
    form.value.imagen_portada_preview = e.target.result
  }
  reader.readAsDataURL(file)

  // Guardar datos del archivo
  form.value.imagen_portada_file = file
  form.value.imagen_portada_nombre = file.name
  form.value.imagen_portada_size = file.size
  form.value.imagen_portada_mime_type = file.type
  form.value.imagen_portada_extension = file.name.split('.').pop()

  // Limpiar input
  event.target.value = ''
}

const manejarDropImagen = (event) => {
  const file = event.dataTransfer.files[0]
  if (file && file.type.startsWith('image/')) {
    // Simular un input file
    const dataTransfer = new DataTransfer()
    dataTransfer.items.add(file)
    imagenInput.value.files = dataTransfer.files
    imagenInput.value.dispatchEvent(new Event('change'))
  }
}

const manejarDocumentosSeleccionados = (event) => {
  const files = Array.from(event.target.files)
  procesarArchivosSeleccionados(files)
  event.target.value = ''
}

const manejarDropDocumentos = (event) => {
  const files = Array.from(event.dataTransfer.files)
  procesarArchivosSeleccionados(files)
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
    'application/x-zip-compressed',
    'image/jpeg',
    'image/png',
    'image/gif'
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
      id: Date.now() + Math.random(), // ID temporal
      file: file,
      nombre: obtenerNombreSinExtension(file.name),
      nombre_original: file.name,
      tipo: file.type,
      extension: file.name.split('.').pop(),
      tamanio: file.size,
      fecha_subida: new Date().toISOString(),
      is_new: true
    }

    nuevosDocumentos.push(documento)
  })

  if (nuevosDocumentos.length > 0) {
    documentosNuevos.value.push(...nuevosDocumentos)
    documentos.value.push(...nuevosDocumentos)

    $q.notify({
      type: 'positive',
      message: `${nuevosDocumentos.length} documento(s) agregado(s)`,
      position: 'top'
    })
  }
}

const removerImagenPortada = () => {
  form.value.imagen_portada = null
  form.value.imagen_portada_preview = null
  form.value.imagen_portada_file = null
  form.value.imagen_portada_nombre = null
  form.value.imagen_portada_size = null
  form.value.imagen_portada_mime_type = null
  form.value.imagen_portada_extension = null
}

const removerDocumento = (index) => {
  const documento = documentos.value[index]

  if (documento.is_new) {
    // Si es nuevo, eliminar de documentosNuevos
    const newIndex = documentosNuevos.value.findIndex(d => d.id === documento.id)
    if (newIndex !== -1) {
      documentosNuevos.value.splice(newIndex, 1)
    }
  } else if (documento.id) {
    // Si existe en BD, agregar a eliminados
    documentosEliminados.value.push(documento.id)
  }

  // Eliminar de la lista principal
  documentos.value.splice(index, 1)

  $q.notify({
    type: 'info',
    message: 'Documento eliminado',
    position: 'top'
  })
}

const verDocumento = (documento) => {
  documentoVistaPrevia.value = documento
  mostrarVistaPrevia.value = true
}

const descargarDocumento = (documento) => {
  if (!documento) return

  if (documento.file) {
    // Si es un archivo nuevo (blob)
    const url = URL.createObjectURL(documento.file)
    const link = document.createElement('a')
    link.href = url
    link.download = documento.nombre_original
    document.body.appendChild(link)
    link.click()
    document.body.removeChild(link)
    URL.revokeObjectURL(url)
  } else if (documento.ruta) {
    // Si es un archivo existente en el servidor
    window.open(`/storage/${documento.ruta}`, '_blank')
  }
}

// Métodos principales
// const guardarComunicado = async () => {
//   guardando.value = true
//   mensajeExito.value = ''
//   mensajeError.value = ''

//   try {
//     // Crear FormData
//     const formData = new FormData()

//     // Agregar campos del formulario
//     Object.keys(form.value).forEach(key => {
//       if (key !== 'imagen_portada_file' && key !== 'imagen_portada_preview') {
//         if (key === 'tags') {
//           formData.append(key, JSON.stringify(form.value[key]))
//         } else if (form.value[key] !== null && form.value[key] !== undefined) {
//           formData.append(key, form.value[key])
//         }
//       }
//     })

//     // Agregar imagen si existe
//     if (form.value.imagen_portada_file) {
//       formData.append('imagen_portada', form.value.imagen_portada_file)
//     }

//     // Agregar documentos nuevos
//     documentosNuevos.value.forEach((doc, index) => {
//       if (doc.file) {
//         formData.append(`documentos[${index}]`, doc.file)
//       }
//     })

//     // Agregar IDs de documentos a eliminar (en modo edición)
//     if (modoEdicion.value && documentosEliminados.value.length > 0) {
//       documentosEliminados.value.forEach((id, index) => {
//         formData.append(`documentos_eliminados[${index}]`, id)
//       })
//     }

//     if (modoEdicion.value && form.value.id) {
//       // Actualizar comunicado existente
//       await comunicadoService.update(form.value.id, formData)
//     } else {
//       // Crear nuevo comunicado
//       await comunicadoService.create(formData)
//     }

//     const accion = modoEdicion.value ? 'actualizado' : 'creado'
//     mensajeExito.value = `Comunicado ${accion} correctamente`

//     $q.notify({
//       type: 'positive',
//       message: `Comunicado ${accion} exitosamente`,
//       position: 'top'
//     })

//     // Redirigir después de 2 segundos
//     setTimeout(() => {
//       router.push('/dashboard/comunicados')
//     }, 2000)

//   } catch (error) {
//     console.error('Error al guardar comunicado:', error)

//     mensajeError.value = error.response?.data?.message || 'Error al guardar el comunicado'

//     $q.notify({
//       type: 'negative',
//       message: error.response?.data?.message || 'Error al guardar el comunicado',
//       position: 'top'
//     })
//   } finally {
//     guardando.value = false
//   }
// }

// const guardarComunicado = async () => {
//   guardando.value = true
//   mensajeExito.value = ''
//   mensajeError.value = ''

//   try {
//     // Crear FormData
//     const formData = new FormData()

//     // Agregar campos del formulario
//     Object.keys(form.value).forEach(key => {
//       if (key !== 'imagen_portada_file' &&
//           key !== 'imagen_portada_preview' &&
//           key !== 'id' && // No enviar id si es nuevo
//           form.value[key] !== null &&
//           form.value[key] !== undefined) {

//         if (key === 'tags') {
//           // Enviar tags como JSON string
//           formData.append(key, JSON.stringify(form.value[key]))
//         } else if (key === 'fecha_publicacion') {
//           // Asegurar formato correcto
//           let fecha = form.value[key]
//           if (!fecha.includes('T') && fecha.includes(' ')) {
//             // Convertir "YYYY-MM-DD HH:mm" a "YYYY-MM-DDTHH:mm"
//             fecha = fecha.replace(' ', 'T')
//           }
//           formData.append(key, fecha)
//         } else {
//           formData.append(key, form.value[key])
//         }
//       }
//     })

//     // DEBUG: Verificar token
//     const token = localStorage.getItem('auth_token')
//     console.log('Token actual:', token ? 'Presente' : 'Ausente')

//     // Agregar imagen si existe
//     if (form.value.imagen_portada_file) {
//       formData.append('imagen_portada', form.value.imagen_portada_file)
//     } else if (form.value.imagen_portada && modoEdicion.value) {
//       // Si estamos editando y ya hay una imagen, mantener la existente
//       formData.append('imagen_portada_existente', form.value.imagen_portada)
//     }

//     // Agregar documentos nuevos
//     documentosNuevos.value.forEach((doc, index) => {
//       if (doc.file) {
//         formData.append(`documentos[${index}]`, doc.file)
//         // También enviar metadatos
//         formData.append(`documentos_metadata[${index}][nombre]`, doc.nombre || doc.nombre_original)
//       }
//     })

//     // Agregar IDs de documentos a eliminar (en modo edición)
//     if (modoEdicion.value && documentosEliminados.value.length > 0) {
//       documentosEliminados.value.forEach((id, index) => {
//         formData.append(`documentos_eliminados[${index}]`, id)
//       })
//     }

//     // DEBUG: Verificar contenido de FormData
//     console.log('Enviando FormData con:')
//     for (let pair of formData.entries()) {
//       console.log(pair[0] + ': ', pair[1])
//     }

//     if (modoEdicion.value && form.value.id) {
//       // Actualizar comunicado existente
//       await comunicadoService.update(form.value.id, formData)
//     } else {
//       // Crear nuevo comunicado
//       await comunicadoService.create(formData)
//     }

//     const accion = modoEdicion.value ? 'actualizado' : 'creado'
//     mensajeExito.value = `Comunicado ${accion} correctamente`

//     $q.notify({
//       type: 'positive',
//       message: `Comunicado ${accion} exitosamente`,
//       position: 'top'
//     })

//     // Redirigir después de 2 segundos
//     setTimeout(() => {
//       router.push('/dashboard/comunicados')
//     }, 2000)

//   } catch (error) {
//     console.error('Error detallado al guardar comunicado:', error)

//     // Mostrar mensaje más específico
//     if (error.response?.status === 401) {
//       mensajeError.value = 'Su sesión ha expirado. Por favor, inicie sesión nuevamente.'
//       // Redirigir a login
//       setTimeout(() => {
//         router.push('/login')
//       }, 3000)
//     } else if (error.response?.status === 422) {
//       // Errores de validación
//       const errors = error.response.data.errors
//       mensajeError.value = Object.values(errors).flat().join(', ')
//     } else {
//       mensajeError.value = error.response?.data?.message ||
//                           error.message ||
//                           'Error al guardar el comunicado'
//     }

//     $q.notify({
//       type: 'negative',
//       message: mensajeError.value,
//       position: 'top',
//       timeout: 5000
//     })
//   } finally {
//     guardando.value = false
//   }
// }
const guardarComunicado = async () => {
  guardando.value = true
  mensajeExito.value = ''
  mensajeError.value = ''

  try {
    // 1. Verificar autenticación primero
    const token = localStorage.getItem('auth_token')
    if (!token) {
      mensajeError.value = 'No está autenticado. Por favor, inicie sesión.'
      router.push('/login')
      return
    }

    // 2. Crear FormData
    const formData = new FormData()

    // 3. Agregar campos básicos
    formData.append('titulo', form.value.titulo)
    formData.append('contenido', form.value.contenido)
    formData.append('resumen', form.value.resumen || '')
    formData.append('categoria', form.value.categoria)
    formData.append('estado', form.value.estado)

    // 4. Formatear fecha correctamente
    let fecha = form.value.fecha_publicacion
    if (fecha && fecha.includes(' ')) {
      fecha = fecha.replace(' ', 'T')
    }
    formData.append('fecha_publicacion', fecha)

    // 5. Agregar otros campos
    formData.append('prioridad', form.value.prioridad || 0)
    formData.append('destacado', form.value.destacado ? '1' : '0')

    // 6. Agregar tags como string separado por comas (o como JSON)
    if (form.value.tags && form.value.tags.length > 0) {
      formData.append('tags', form.value.tags.join(','))
    }

    // 7. Agregar imagen de portada
    if (form.value.imagen_portada_file) {
      formData.append('imagen_portada', form.value.imagen_portada_file)
    } else if (form.value.imagen_portada && modoEdicion.value) {
      // Mantener imagen existente
      formData.append('imagen_portada_existente', form.value.imagen_portada)
    }

    // 8. Agregar documentos nuevos
    documentosNuevos.value.forEach((doc, index) => {
      if (doc.file) {
        formData.append(`documentos[${index}]`, doc.file, doc.nombre_original)
      }
    })

    // 9. Agregar IDs de documentos a eliminar
    if (modoEdicion.value && documentosEliminados.value.length > 0) {
      formData.append('documentos_eliminados', JSON.stringify(documentosEliminados.value))
    }

    // 10. DEBUG: Mostrar lo que se envía
    console.log('=== ENVIANDO FORMULARIO ===')
    console.log('URL:', modoEdicion.value ? `/comunicados/${form.value.id}` : '/comunicados')
    console.log('Método:', modoEdicion.value ? 'PUT' : 'POST')
    console.log('Headers:', {
      'Authorization': token ? `Bearer ${token.substring(0, 20)}...` : 'No token',
      'Content-Type': 'multipart/form-data'
    })

    for (let [key, value] of formData.entries()) {
      if (key === 'imagen_portada') {
        console.log(`${key}:`, 'File', value.name, value.size, value.type)
      } else if (key.includes('documentos[')) {
        console.log(`${key}:`, 'File', value.name, value.size, value.type)
      } else {
        console.log(`${key}:`, value)
      }
    }

    // 11. Enviar petición
    let response

    if (modoEdicion.value && form.value.id) {
      // Actualizar
      response = await comunicadoService.update(form.value.id, formData)
    } else {
      // Crear
      response = await comunicadoService.create(formData)
    }

    console.log('✅ Respuesta exitosa:', response.data)

    // 12. Mostrar éxito
    const accion = modoEdicion.value ? 'actualizado' : 'creado'
    mensajeExito.value = `Comunicado ${accion} correctamente`

    $q.notify({
      type: 'positive',
      message: `Comunicado ${accion} exitosamente`,
      position: 'top',
      timeout: 3000
    })

    // 13. Redirigir después de 2 segundos
    setTimeout(() => {
      router.push('/dashboard/comunicados')
    }, 2000)

  } catch (error) {
    console.error('❌ Error detallado:', error)

    // Mostrar error específico
    if (error.response) {
      console.error('Status:', error.response.status)
      console.error('Headers:', error.response.headers)
      console.error('Data:', error.response.data)

      if (error.response.status === 401) {
        mensajeError.value = 'Su sesión ha expirado. Redirigiendo al login...'
        setTimeout(() => {
          localStorage.clear()
          router.push('/login')
        }, 3000)
      } else if (error.response.status === 422) {
        // Errores de validación de Laravel
        const errors = error.response.data.errors || {}
        let errorMessages = []

        for (const field in errors) {
          errorMessages.push(`${field}: ${errors[field].join(', ')}`)
        }

        mensajeError.value = errorMessages.join(' | ') || 'Error de validación'
      } else if (error.response.status === 413) {
        mensajeError.value = 'Los archivos son demasiado grandes'
      } else if (error.response.status === 404) {
        mensajeError.value = 'Ruta no encontrada. Verifique la URL de la API.'
      } else if (error.response.status >= 500) {
        mensajeError.value = 'Error del servidor. Intente nuevamente.'
      } else {
        mensajeError.value = error.response.data?.message ||
                            error.response.data?.error ||
                            `Error ${error.response.status}`
      }
    } else if (error.request) {
      console.error('No hubo respuesta:', error.request)
      mensajeError.value = 'No se pudo conectar con el servidor. Verifique su conexión.'
    } else {
      console.error('Error de configuración:', error.message)
      mensajeError.value = error.message || 'Error desconocido'
    }

    $q.notify({
      type: 'negative',
      message: mensajeError.value,
      position: 'top',
      timeout: 5000
    })
  } finally {
    guardando.value = false
  }
}

const confirmarEliminacion = () => {
  mostrarDialogoEliminar.value = true
}

const eliminarComunicado = async () => {
  mostrarDialogoEliminar.value = false

  try {
    if (modoEdicion.value && form.value.id) {
      await comunicadoService.delete(form.value.id)

      $q.notify({
        type: 'positive',
        message: 'Comunicado eliminado exitosamente',
        position: 'top'
      })

      router.push('/dashboard/comunicados')
    }
  } catch (error) {
    console.error('Error al eliminar comunicado:', error)

    $q.notify({
      type: 'negative',
      message: error.response?.data?.message || 'Error al eliminar el comunicado',
      position: 'top'
    })
  }
}

const cancelar = () => {
  if (form.value.titulo || form.value.contenido || documentos.value.length > 0) {
    $q.dialog({
      title: 'Cambios sin guardar',
      message: 'Tiene cambios sin guardar. ¿Está seguro de salir?',
      cancel: true,
      persistent: true
    }).onOk(() => {
      router.push('/dashboard/comunicados')
    })
  } else {
    router.push('/dashboard/comunicados')
  }
}

// Cargar comunicado para edición
const cargarComunicadoParaEdicion = async (id) => {
  try {
    guardando.value = true

    const response = await comunicadoService.getById(id)
    const comunicado = response.data

    // Formatear fecha para el input
    const fecha = new Date(comunicado.fecha_publicacion)
    const fechaFormateada = fecha.toISOString().replace('T', ' ').substring(0, 16)

    // Configurar formulario
    form.value = {
      id: comunicado.id,
      titulo: comunicado.titulo,
      contenido: comunicado.contenido,
      resumen: comunicado.resumen || '',
      categoria: comunicado.categoria,
      estado: comunicado.estado,
      fecha_publicacion: fechaFormateada,
      tags: comunicado.tags || [],
      prioridad: comunicado.prioridad || 0,
      destacado: comunicado.destacado || false,

      // Imagen
      imagen_portada: comunicado.imagen_portada,
      imagen_portada_preview: comunicado.imagen_portada ? `/storage/${comunicado.imagen_portada}` : null,
      imagen_portada_file: null,
      imagen_portada_nombre: comunicado.imagen_portada_original_name,
      imagen_portada_size: comunicado.imagen_portada_size,
      imagen_portada_mime_type: comunicado.imagen_portada_mime_type,
      imagen_portada_extension: comunicado.imagen_portada_extension
    }

    // Cargar documentos existentes
    if (comunicado.documentos && comunicado.documentos.length > 0) {
      documentos.value = comunicado.documentos.map(doc => ({
        id: doc.id,
        nombre: doc.nombre,
        nombre_original: doc.nombre_original,
        ruta: doc.ruta,
        tipo: doc.mime_type,
        extension: doc.extension,
        tamanio: doc.tamanio,
        fecha_subida: doc.created_at
      }))
    }

    modoEdicion.value = true

  } catch (error) {
    console.error('Error al cargar comunicado:', error)

    $q.notify({
      type: 'negative',
      message: 'Error al cargar el comunicado',
      position: 'top'
    })

    router.push('/dashboard/comunicados')
  } finally {
    guardando.value = false
  }
}

// Inicialización
onMounted(() => {
  const id = route.params.id

  // Establecer fecha por defecto (ahora)
  const now = new Date()
  const year = now.getFullYear()
  const month = String(now.getMonth() + 1).padStart(2, '0')
  const day = String(now.getDate()).padStart(2, '0')
  const hours = String(now.getHours()).padStart(2, '0')
  const minutes = String(now.getMinutes()).padStart(2, '0')

  form.value.fecha_publicacion = `${year}-${month}-${day} ${hours}:${minutes}`

  // Si hay ID, cargar para edición
  if (id) {
    cargarComunicadoParaEdicion(id)
  }
})

// Limpiar URLs de objetos al desmontar
onUnmounted(() => {
  if (form.value.imagen_portada_preview && form.value.imagen_portada_preview.startsWith('blob:')) {
    URL.revokeObjectURL(form.value.imagen_portada_preview)
  }

  documentos.value.forEach(doc => {
    if (doc.file && doc.archivo_url && doc.archivo_url.startsWith('blob:')) {
      URL.revokeObjectURL(doc.archivo_url)
    }
  })
})
</script>

<style scoped>
/* Estilos generales */
.border-top {
  border-top: 1px solid #e0e0e0;
  padding-top: 20px;
}

/* Áreas de upload */
.upload-area {
  border: 2px dashed #e0e0e0;
  border-radius: 8px;
  background: #fafafa;
  cursor: pointer;
  transition: all 0.3s ease;
}

.upload-area:hover {
  border-color: #2196f3;
  background: #f5f9ff;
}

/* Contenido de vista previa */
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

/* Responsive */
@media (max-width: 768px) {
  .q-card-section {
    padding: 16px;
  }

  .upload-area {
    padding: 32px 16px;
  }
}

/* Estilos para el editor */
:deep(.q-editor) {
  border: 1px solid #e0e0e0;
  border-radius: 8px;
}

:deep(.q-editor__toolbar) {
  border-bottom: 1px solid #e0e0e0;
  background: #f5f5f5;
  border-radius: 8px 8px 0 0;
}

:deep(.q-editor__content) {
  min-height: 200px;
  border-radius: 0 0 8px 8px;
}

/* Estilos para chips de etiquetas */
:deep(.q-chip) {
  margin: 2px;
}

/* Scroll personalizado para listas */
:deep(.q-list) {
  max-height: 300px;
  overflow-y: auto;
}

::-webkit-scrollbar {
  width: 6px;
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
</style>
