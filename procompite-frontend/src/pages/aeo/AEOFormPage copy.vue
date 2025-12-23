<template>
  <div class="page-container">
    <!-- HEADER CON ACCIONES -->
    <div class="header-section q-pb-lg">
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
              <q-icon name="business" class="q-mr-sm" />
              {{ isEditing ? 'Editar Agente AEO' : 'Nuevo Agente AEO' }}
            </h1>
            <div class="text-subtitle2 text-grey-6">
              {{ isEditing ? 'Modifica la información del agente' : 'Registra un nuevo agente autorizado' }}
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
            color="primary"
            :icon="isEditing ? 'save' : 'save'"
            :label="isEditing ? 'Actualizar' : 'Guardar'"
            @click="guardarAgente"
            :loading="guardando"
          />
        </div>
      </div>
    </div>

    <!-- FORMULARIO -->
    <q-form @submit.prevent="guardarAgente" class="form-container">
      <div class="row q-col-gutter-xl">
        <!-- COLUMNA IZQUIERDA -->
        <div class="col-12 col-md-8">
          <!-- INFORMACIÓN BÁSICA -->
          <q-card class="form-section-card q-mb-lg">
            <q-card-section class="card-header">
              <div class="text-h6">
                <q-icon name="info" class="q-mr-sm" />
                Información Básica
              </div>
            </q-card-section>

            <q-card-section>
              <div class="row q-col-gutter-md">
                <!-- NOMBRE -->
                <div class="col-12 col-md-8">
                  <q-input
                    v-model="formData.nombre"
                    label="Nombre del Agente *"
                    outlined
                    dense
                    :rules="[val => !!val || 'El nombre es requerido']"
                    :error="!!errors.nombre"
                    :error-message="errors.nombre"
                  />
                </div>

                <!-- CÓDIGO -->
                <div class="col-12 col-md-4">
                  <q-input
                    v-model="formData.codigo"
                    label="Código AEO *"
                    outlined
                    dense
                    :rules="[val => !!val || 'El código es requerido']"
                    :error="!!errors.codigo"
                    :error-message="errors.codigo"
                    hint="Ej: AEO-IMP-001"
                  />
                </div>

                <!-- EMAIL -->
                <div class="col-12 col-md-6">
                  <q-input
                    v-model="formData.email"
                    label="Email"
                    type="email"
                    outlined
                    dense
                    :error="!!errors.email"
                    :error-message="errors.email"
                  />
                </div>

                <!-- TELÉFONO -->
                <div class="col-12 col-md-6">
                  <q-input
                    v-model="formData.telefono"
                    label="Teléfono"
                    outlined
                    dense
                    mask="### ### ####"
                    :error="!!errors.telefono"
                    :error-message="errors.telefono"
                  />
                </div>

                <!-- TIPO -->
                <div class="col-12 col-md-6">
                  <q-select
                    v-model="formData.tipo"
                    :options="opcionesTipo"
                    label="Tipo de Agente *"
                    outlined
                    dense
                    emit-value
                    map-options
                    :rules="[val => !!val || 'El tipo es requerido']"
                    :error="!!errors.tipo"
                    :error-message="errors.tipo"
                  />
                </div>

                <!-- PAÍS -->
                <div class="col-12 col-md-6">
                  <q-select
                    v-model="formData.pais"
                    :options="opcionesPais"
                    label="País"
                    outlined
                    dense
                    emit-value
                    map-options
                  />
                </div>

                <!-- ESTADO -->
                <div class="col-12 col-md-6">
                  <q-select
                    v-model="formData.estado"
                    :options="opcionesEstadoForm"
                    label="Estado"
                    outlined
                    dense
                    emit-value
                    map-options
                  />
                </div>

                <!-- DESTACADO -->
                <div class="col-12 col-md-6">
                  <q-toggle
                    v-model="formData.destacado"
                    label="Marcar como destacado"
                    color="amber"
                    left-label
                  />
                </div>
              </div>
            </q-card-section>
          </q-card>

          <!-- UBICACIÓN EN PERÚ -->
          <q-card class="form-section-card q-mb-lg" v-if="formData.pais === 'PE'">
            <q-card-section class="card-header">
              <div class="text-h6">
                <q-icon name="place" class="q-mr-sm" />
                Ubicación en Perú
              </div>
            </q-card-section>

            <q-card-section>
              <div class="row q-col-gutter-md">
                <!-- DEPARTAMENTO -->
                <div class="col-12 col-md-4">
                  <q-select
                    v-model="formData.departamento"
                    :options="departamentos"
                    label="Departamento *"
                    outlined
                    dense
                    emit-value
                    map-options
                    @update:model-value="cargarProvincias"
                    :loading="cargandoDepartamentos"
                    :rules="formData.pais === 'PE' ? [val => !!val || 'El departamento es requerido'] : []"
                  >
                    <template v-slot:no-option>
                      <q-item>
                        <q-item-section class="text-grey">
                          No hay departamentos disponibles
                        </q-item-section>
                      </q-item>
                    </template>
                  </q-select>
                </div>

                <!-- PROVINCIA -->
                <div class="col-12 col-md-4">
                  <q-select
                    v-model="formData.provincia"
                    :options="provincias"
                    label="Provincia *"
                    outlined
                    dense
                    emit-value
                    map-options
                    @update:model-value="cargarDistritos"
                    :disable="!formData.departamento"
                    :loading="cargandoProvincias"
                    :rules="formData.pais === 'PE' ? [val => !!val || 'La provincia es requerida'] : []"
                  >
                    <template v-slot:no-option>
                      <q-item>
                        <q-item-section class="text-grey">
                          {{
                            formData.departamento
                              ? 'Seleccione un departamento primero'
                              : 'No hay provincias disponibles'
                          }}
                        </q-item-section>
                      </q-item>
                    </template>
                  </q-select>
                </div>

                <!-- DISTRITO -->
                <div class="col-12 col-md-4">
                  <q-select
                    v-model="formData.distrito"
                    :options="distritos"
                    label="Distrito *"
                    outlined
                    dense
                    emit-value
                    map-options
                    :disable="!formData.provincia"
                    :loading="cargandoDistritos"
                    :rules="formData.pais === 'PE' ? [val => !!val || 'El distrito es requerido'] : []"
                  >
                    <template v-slot:no-option>
                      <q-item>
                        <q-item-section class="text-grey">
                          {{
                            formData.provincia
                              ? 'Seleccione una provincia primero'
                              : 'No hay distritos disponibles'
                          }}
                        </q-item-section>
                      </q-item>
                    </template>
                  </q-select>
                </div>

                <!-- DIRECCIÓN -->
                <div class="col-12">
                  <q-input
                    v-model="formData.direccion"
                    label="Dirección completa"
                    outlined
                    dense
                    type="textarea"
                    rows="2"
                    placeholder="Av. Principal #123, Urbanización, Referencia"
                    :rules="formData.pais === 'PE' ? [val => !!val || 'La dirección es requerida'] : []"
                  />
                </div>

                <!-- REFERENCIA -->
                <div class="col-12">
                  <q-input
                    v-model="formData.referencia"
                    label="Referencia adicional"
                    outlined
                    dense
                    type="textarea"
                    rows="1"
                    placeholder="Cerca de, entre calles, puntos de referencia"
                  />
                </div>
              </div>
            </q-card-section>
          </q-card>

          <!-- LOGO DEL AGENTE -->
          <q-card class="form-section-card q-mb-lg">
            <q-card-section class="card-header">
              <div class="text-h6">
                <q-icon name="image" class="q-mr-sm" />
                Logo del Agente
              </div>
            </q-card-section>

            <q-card-section>
              <div class="logo-upload-section">
                <!-- LOGO ACTUAL -->
                <div v-if="logoPreview" class="logo-preview q-mb-md">
                  <div class="text-caption text-grey-7 q-mb-sm">Logo actual:</div>
                  <div class="preview-container">
                    <q-img
                      :src="logoPreview"
                      :ratio="1"
                      class="preview-logo"
                      style="max-width: 200px;"
                    />
                    <q-btn
                      flat
                      round
                      icon="delete"
                      color="negative"
                      size="sm"
                      class="delete-btn"
                      @click="eliminarLogo"
                    />
                  </div>
                </div>

                <!-- UPLOAD AREA -->
                <div class="upload-area" @click="triggerLogoUpload">
                  <input
                    type="file"
                    ref="logoInput"
                    @change="handleLogoUpload"
                    accept="image/*"
                    hidden
                  />

                  <div v-if="!logoPreview" class="upload-content">
                    <q-icon name="cloud_upload" size="xl" color="grey-6" />
                    <div class="text-h6 text-grey-7 q-mt-sm">Subir Logo</div>
                    <div class="text-caption text-grey-6">
                      PNG, JPG o SVG (Máx. 2MB)
                    </div>
                  </div>
                  <div v-else class="upload-content">
                    <q-icon name="swap_horiz" size="xl" color="primary" />
                    <div class="text-h6 text-primary q-mt-sm">Cambiar Logo</div>
                    <div class="text-caption text-grey-6">
                      Haz clic para seleccionar otro
                    </div>
                  </div>
                </div>
              </div>
            </q-card-section>
          </q-card>

          <!-- DESCRIPCIÓN -->
          <q-card class="form-section-card q-mb-lg">
            <q-card-section class="card-header">
              <div class="text-h6">
                <q-icon name="description" class="q-mr-sm" />
                Descripción
              </div>
            </q-card-section>

            <q-card-section>
              <q-input
                v-model="formData.descripcion"
                label="Descripción del agente"
                type="textarea"
                outlined
                dense
                rows="4"
                placeholder="Describa las actividades principales, especializaciones, experiencia en el sector, certificaciones, etc."
                :error="!!errors.descripcion"
                :error-message="errors.descripcion"
              />
            </q-card-section>
          </q-card>
        </div>

        <!-- COLUMNA DERECHA -->
        <div class="col-12 col-md-4">
          <!-- REPRESENTANTE LEGAL -->
          <q-card class="form-section-card q-mb-lg">
            <q-card-section class="card-header">
              <div class="text-h6">
                <q-icon name="person" class="q-mr-sm" />
                Representante Legal
              </div>
            </q-card-section>

            <q-card-section>
              <div class="row q-col-gutter-md">
                <!-- NOMBRE COMPLETO -->
                <div class="col-12">
                  <q-input
                    v-model="formData.representante_nombre"
                    label="Nombre completo *"
                    outlined
                    dense
                    :rules="[val => !!val || 'El nombre del representante es requerido']"
                    placeholder="Apellidos y Nombres"
                  />
                </div>

                <!-- TIPO DE DOCUMENTO -->
                <div class="col-12 col-md-6">
                  <q-select
                    v-model="formData.representante_tipo_documento"
                    :options="opcionesTipoDocumento"
                    label="Tipo documento *"
                    outlined
                    dense
                    emit-value
                    map-options
                    :rules="[val => !!val || 'El tipo de documento es requerido']"
                  />
                </div>

                <!-- NÚMERO DE DOCUMENTO -->
                <div class="col-12 col-md-6">
                  <q-input
                    v-model="formData.representante_numero_documento"
                    label="Número documento *"
                    outlined
                    dense
                    :rules="[val => !!val || 'El número de documento es requerido']"
                    mask="###############"
                  />
                </div>

                <!-- CARGO -->
                <div class="col-12">
                  <q-input
                    v-model="formData.representante_cargo"
                    label="Cargo *"
                    outlined
                    dense
                    :rules="[val => !!val || 'El cargo es requerido']"
                    placeholder="Gerente General, Administrador, etc."
                  />
                </div>

                <!-- EMAIL REPRESENTANTE -->
                <div class="col-12 col-md-6">
                  <q-input
                    v-model="formData.representante_email"
                    label="Email"
                    type="email"
                    outlined
                    dense
                    :rules="[
                      val => !val || /^\S+@\S+\.\S+$/.test(val) || 'Email inválido'
                    ]"
                  />
                </div>

                <!-- TELÉFONO REPRESENTANTE -->
                <div class="col-12 col-md-6">
                  <q-input
                    v-model="formData.representante_telefono"
                    label="Teléfono"
                    outlined
                    dense
                    mask="### ### ####"
                  />
                </div>

                <!-- FECHA DE NACIMIENTO -->
                <div class="col-12">
                  <q-input
                    v-model="formData.representante_fecha_nacimiento"
                    label="Fecha de nacimiento"
                    type="date"
                    outlined
                    dense
                  />
                </div>

                <!-- NACIONALIDAD -->
                <div class="col-12">
                  <q-input
                    v-model="formData.representante_nacionalidad"
                    label="Nacionalidad"
                    outlined
                    dense
                    placeholder="Peruana, Argentina, etc."
                  />
                </div>

                <!-- ESTADO CIVIL -->
                <div class="col-12">
                  <q-select
                    v-model="formData.representante_estado_civil"
                    :options="opcionesEstadoCivil"
                    label="Estado civil"
                    outlined
                    dense
                    emit-value
                    map-options
                  />
                </div>
              </div>
            </q-card-section>
          </q-card>

          <!-- IMÁGENES ADJUNTAS -->
          <q-card class="form-section-card q-mb-lg">
            <q-card-section class="card-header">
              <div class="text-h6">
                <q-icon name="photo_library" class="q-mr-sm" />
                Imágenes Adjuntas
                <q-badge color="primary" class="q-ml-sm">
                  {{ imagesPreviews.length + existingImages.length }}
                </q-badge>
              </div>
            </q-card-section>

            <q-card-section>
              <!-- IMÁGENES EXISTENTES -->
              <div v-if="existingImages.length > 0" class="existing-images q-mb-md">
                <div class="text-caption text-grey-7 q-mb-sm">Imágenes existentes:</div>
                <div class="images-grid">
                  <div
                    v-for="(image, index) in existingImages"
                    :key="`existing-${index}`"
                    class="image-item"
                  >
                    <q-img
                      :src="image.url"
                      :ratio="4/3"
                      class="image-thumbnail"
                    />
                    <q-btn
                      flat
                      round
                      icon="delete"
                      color="negative"
                      size="xs"
                      class="delete-btn"
                      @click="eliminarImagenExistente(image.id)"
                    />
                  </div>
                </div>
              </div>

              <!-- NUEVAS IMÁGENES -->
              <div v-if="imagesPreviews.length > 0" class="new-images q-mb-md">
                <div class="text-caption text-grey-7 q-mb-sm">Nuevas imágenes:</div>
                <div class="images-grid">
                  <div
                    v-for="(image, index) in imagesPreviews"
                    :key="`new-${index}`"
                    class="image-item"
                  >
                    <q-img
                      :src="image.preview"
                      :ratio="4/3"
                      class="image-thumbnail"
                    />
                    <q-btn
                      flat
                      round
                      icon="delete"
                      color="negative"
                      size="xs"
                      class="delete-btn"
                      @click="eliminarImagenNueva(index)"
                    />
                  </div>
                </div>
              </div>

              <!-- BOTÓN PARA AGREGAR -->
              <div class="upload-images-btn" @click="triggerImagesUpload">
                <input
                  type="file"
                  ref="imagesInput"
                  @change="handleImagesUpload"
                  accept="image/*"
                  multiple
                  hidden
                />

                <q-btn
                  outline
                  color="primary"
                  icon="add_photo_alternate"
                  label="Agregar imágenes"
                  class="full-width"
                />
              </div>

              <div class="text-caption text-grey-6 q-mt-sm">
                Puedes seleccionar múltiples imágenes
              </div>
            </q-card-section>
          </q-card>

          <!-- ARCHIVOS ADJUNTOS -->
          <q-card class="form-section-card">
            <q-card-section class="card-header">
              <div class="text-h6">
                <q-icon name="attach_file" class="q-mr-sm" />
                Archivos Adjuntos
                <q-badge color="primary" class="q-ml-sm">
                  {{ newFiles.length + existingFiles.length }}
                </q-badge>
              </div>
            </q-card-section>

            <q-card-section>
              <!-- ARCHIVOS EXISTENTES -->
              <div v-if="existingFiles.length > 0" class="existing-files q-mb-md">
                <div class="text-caption text-grey-7 q-mb-sm">Archivos existentes:</div>
                <div class="files-list">
                  <q-list bordered separator>
                    <q-item
                      v-for="(file, index) in existingFiles"
                      :key="`existing-file-${index}`"
                      class="q-pa-sm"
                    >
                      <q-item-section avatar>
                        <q-avatar
                          :color="getFileColor(file.tipo_archivo)"
                          text-color="white"
                          size="md"
                        >
                          <q-icon :name="getFileIcon(file.tipo_archivo)" />
                        </q-avatar>
                      </q-item-section>

                      <q-item-section>
                        <q-item-label class="text-caption">
                          {{ file.nombre_archivo }}
                        </q-item-label>
                        <q-item-label caption>
                          {{ formatBytes(file.tamanio_archivo) }}
                        </q-item-label>
                      </q-item-section>

                      <q-item-section side>
                        <q-btn
                          flat
                          round
                          icon="delete"
                          color="negative"
                          size="sm"
                          @click="eliminarArchivoExistente(file.id)"
                        />
                      </q-item-section>
                    </q-item>
                  </q-list>
                </div>
              </div>

              <!-- NUEVOS ARCHIVOS -->
              <div v-if="newFiles.length > 0" class="new-files q-mb-md">
                <div class="text-caption text-grey-7 q-mb-sm">Nuevos archivos:</div>
                <div class="files-list">
                  <q-list bordered separator>
                    <q-item
                      v-for="(file, index) in newFiles"
                      :key="`new-file-${index}`"
                      class="q-pa-sm"
                    >
                      <q-item-section avatar>
                        <q-avatar
                          color="blue-grey-2"
                          text-color="blue-grey-9"
                          size="md"
                        >
                          <q-icon :name="getFileIcon(file.type)" />
                        </q-avatar>
                      </q-item-section>

                      <q-item-section>
                        <q-item-label class="text-caption">
                          {{ file.name }}
                        </q-item-label>
                        <q-item-label caption>
                          {{ formatBytes(file.size) }}
                        </q-item-label>
                      </q-item-section>

                      <q-item-section side>
                        <q-btn
                          flat
                          round
                          icon="delete"
                          color="negative"
                          size="sm"
                          @click="eliminarArchivoNuevo(index)"
                        />
                      </q-item-section>
                    </q-item>
                  </q-list>
                </div>
              </div>

              <!-- BOTÓN PARA AGREGAR -->
              <div class="upload-files-btn" @click="triggerFilesUpload">
                <input
                  type="file"
                  ref="filesInput"
                  @change="handleFilesUpload"
                  multiple
                  hidden
                />

                <q-btn
                  outline
                  color="primary"
                  icon="attach_file"
                  label="Agregar archivos"
                  class="full-width"
                />
              </div>

              <div class="text-caption text-grey-6 q-mt-sm">
                PDF, DOC, XLS, imágenes, etc.
              </div>
            </q-card-section>
          </q-card>
        </div>
      </div>
    </q-form>

    <!-- DIÁLOGO DE CONFIRMACIÓN -->
    <q-dialog v-model="dialogoConfirmacion" persistent>
      <q-card>
        <q-card-section class="row items-center">
          <q-avatar icon="warning" color="warning" text-color="white" />
          <span class="q-ml-sm text-h6">¿Está seguro?</span>
        </q-card-section>

        <q-card-section>
          <div class="text-body1">
            {{ isEditing ? 'Se actualizarán los datos del agente.' : 'Se creará un nuevo agente.' }}
          </div>
        </q-card-section>

        <q-card-actions align="right">
          <q-btn flat label="Cancelar" color="grey" v-close-popup />
          <q-btn flat label="Confirmar" color="primary" @click="procesarGuardado" />
        </q-card-actions>
      </q-card>
    </q-dialog>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, watch } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useQuasar } from 'quasar'

const $q = useQuasar()
const route = useRoute()
const router = useRouter()

// ESTADOS
const guardando = ref(false)
const isEditing = computed(() => route.params.id && route.params.id !== 'nuevo')

// FORM DATA - Estructura completa con valores por defecto
const formData = ref({
  id: null,
  nombre: '',
  codigo: '',
  email: '',
  telefono: '',
  tipo: '',
  pais: 'PE',
  estado: 'activo',
  destacado: false,
  descripcion: '',

  // Ubicación en Perú
  departamento: '',
  provincia: '',
  distrito: '',
  direccion: '',
  referencia: '',

  // Representante Legal
  representante_nombre: '',
  representante_tipo_documento: 'DNI',
  representante_numero_documento: '',
  representante_cargo: '',
  representante_email: '',
  representante_telefono: '',
  representante_fecha_nacimiento: '',
  representante_nacionalidad: 'Peruana',
  representante_estado_civil: '',

  // Multimedia
  logo: null,
  images: [],
  files: [],
  created_at: null,
  updated_at: null
})

// LOGO
const logoInput = ref(null)
const logoFile = ref(null)
const logoPreview = ref('')
const existingLogo = ref(null)

// IMÁGENES
const imagesInput = ref(null)
const imagesPreviews = ref([])
const existingImages = ref([])
const newImages = ref([])

// ARCHIVOS
const filesInput = ref(null)
const newFiles = ref([])
const existingFiles = ref([])

// UBIGEO
const departamentos = ref([])
const provincias = ref([])
const distritos = ref([])
const cargandoDepartamentos = ref(false)
const cargandoProvincias = ref(false)
const cargandoDistritos = ref(false)

// ERRORES
const errors = ref({})

// DIÁLOGOS
const dialogoConfirmacion = ref(false)

// OPCIONES DE SELECT
const opcionesTipo = [
  { label: 'Importador', value: 'importador' },
  { label: 'Exportador', value: 'exportador' },
  { label: 'Agente Aduanal', value: 'aduanal' },
  { label: 'Transportista', value: 'transportista' },
  { label: 'Almacenista', value: 'almacenista' },
  { label: 'Operador Logístico', value: 'operador_logistico' },
  { label: 'Agente de Carga', value: 'agente_carga' }
]

const opcionesPais = [
  { label: 'Perú', value: 'PE' },
  { label: 'México', value: 'MX' },
  { label: 'Estados Unidos', value: 'US' },
  { label: 'Canadá', value: 'CA' },
  { label: 'España', value: 'ES' },
  { label: 'Colombia', value: 'CO' },
  { label: 'Chile', value: 'CL' }
]

const opcionesEstadoForm = [
  { label: 'Activo', value: 'activo' },
  { label: 'Inactivo', value: 'inactivo' },
  { label: 'Pendiente', value: 'pendiente' }
]

const opcionesTipoDocumento = [
  { label: 'DNI', value: 'DNI' },
  { label: 'Carnet de Extranjería', value: 'CE' },
  { label: 'Pasaporte', value: 'PASAPORTE' },
  { label: 'RUC', value: 'RUC' }
]

const opcionesEstadoCivil = [
  { label: 'Soltero(a)', value: 'soltero' },
  { label: 'Casado(a)', value: 'casado' },
  { label: 'Divorciado(a)', value: 'divorciado' },
  { label: 'Viudo(a)', value: 'viudo' },
  { label: 'Conviviente', value: 'conviviente' }
]

// DATOS DE UBIGEO
const datosUbigeo = {
  departamentos: [
    { label: 'Amazonas', value: '01' },
    { label: 'Áncash', value: '02' },
    { label: 'Apurímac', value: '03' },
    { label: 'Arequipa', value: '04' },
    { label: 'Ayacucho', value: '05' },
    { label: 'Cajamarca', value: '06' },
    { label: 'Callao', value: '07' },
    { label: 'Cusco', value: '08' },
    { label: 'Huancavelica', value: '09' },
    { label: 'Huánuco', value: '10' },
    { label: 'Ica', value: '11' },
    { label: 'Junín', value: '12' },
    { label: 'La Libertad', value: '13' },
    { label: 'Lambayeque', value: '14' },
    { label: 'Lima', value: '15' },
    { label: 'Loreto', value: '16' },
    { label: 'Madre de Dios', value: '17' },
    { label: 'Moquegua', value: '18' },
    { label: 'Pasco', value: '19' },
    { label: 'Piura', value: '20' },
    { label: 'Puno', value: '21' },
    { label: 'San Martín', value: '22' },
    { label: 'Tacna', value: '23' },
    { label: 'Tumbes', value: '24' },
    { label: 'Ucayali', value: '25' }
  ],
  provincias: {
    '15': [
      { label: 'Lima', value: '01' },
      { label: 'Barranca', value: '02' },
      { label: 'Cajatambo', value: '03' },
      { label: 'Canta', value: '04' },
      { label: 'Cañete', value: '05' },
      { label: 'Huaral', value: '06' },
      { label: 'Huarochirí', value: '07' },
      { label: 'Huaura', value: '08' },
      { label: 'Oyón', value: '09' },
      { label: 'Yauyos', value: '10' }
    ]
  },
  distritos: {
    '1501': [
      { label: 'Cercado de Lima', value: '01' },
      { label: 'Ancón', value: '02' },
      { label: 'Ate', value: '03' },
      { label: 'Barranco', value: '04' },
      { label: 'Breña', value: '05' },
      { label: 'Carabayllo', value: '06' },
      { label: 'Chaclacayo', value: '07' },
      { label: 'Chorrillos', value: '08' },
      { label: 'Cieneguilla', value: '09' },
      { label: 'Comas', value: '10' },
      { label: 'El Agustino', value: '11' },
      { label: 'Independencia', value: '12' },
      { label: 'Jesús María', value: '13' },
      { label: 'La Molina', value: '14' },
      { label: 'La Victoria', value: '15' },
      { label: 'Lince', value: '16' },
      { label: 'Los Olivos', value: '17' },
      { label: 'Lurigancho', value: '18' },
      { label: 'Lurín', value: '19' },
      { label: 'Magdalena del Mar', value: '20' },
      { label: 'Miraflores', value: '21' },
      { label: 'Pachacamac', value: '22' },
      { label: 'Pucusana', value: '23' },
      { label: 'Pueblo Libre', value: '24' },
      { label: 'Puente Piedra', value: '25' },
      { label: 'Punta Hermosa', value: '26' },
      { label: 'Punta Negra', value: '27' },
      { label: 'Rímac', value: '28' },
      { label: 'San Bartolo', value: '29' },
      { label: 'San Borja', value: '30' },
      { label: 'San Isidro', value: '31' },
      { label: 'San Juan de Lurigancho', value: '32' },
      { label: 'San Juan de Miraflores', value: '33' },
      { label: 'San Luis', value: '34' },
      { label: 'San Martín de Porres', value: '35' },
      { label: 'San Miguel', value: '36' },
      { label: 'Santa Anita', value: '37' },
      { label: 'Santa María del Mar', value: '38' },
      { label: 'Santa Rosa', value: '39' },
      { label: 'Santiago de Surco', value: '40' },
      { label: 'Surquillo', value: '41' },
      { label: 'Villa El Salvador', value: '42' },
      { label: 'Villa María del Triunfo', value: '43' }
    ]
  }
}

// UTILIDADES
const formatBytes = (bytes, decimals = 2) => {
  if (!bytes || bytes === 0) return '0 Bytes'
  const k = 1024
  const dm = decimals < 0 ? 0 : decimals
  const sizes = ['Bytes', 'KB', 'MB', 'GB']
  const i = Math.floor(Math.log(bytes) / Math.log(k))
  return parseFloat((bytes / Math.pow(k, i)).toFixed(dm)) + ' ' + sizes[i]
}

const getFileIcon = (mimeType) => {
  if (!mimeType) return 'insert_drive_file'
  if (mimeType.includes('pdf')) return 'picture_as_pdf'
  if (mimeType.includes('word') || mimeType.includes('doc')) return 'description'
  if (mimeType.includes('excel') || mimeType.includes('sheet')) return 'table_chart'
  if (mimeType.includes('image')) return 'image'
  if (mimeType.includes('text')) return 'text_snippet'
  return 'insert_drive_file'
}

const getFileColor = (mimeType) => {
  if (!mimeType) return 'grey'
  if (mimeType.includes('pdf')) return 'negative'
  if (mimeType.includes('word') || mimeType.includes('doc')) return 'primary'
  if (mimeType.includes('excel') || mimeType.includes('sheet')) return 'positive'
  if (mimeType.includes('image')) return 'warning'
  return 'grey'
}

// CARGA DE UBIGEO
const cargarDepartamentos = async () => {
  cargandoDepartamentos.value = true
  try {
    await new Promise(resolve => setTimeout(resolve, 500))
    departamentos.value = datosUbigeo.departamentos
  } catch (error) {
    console.error('Error cargando departamentos:', error)
    $q.notify({
      type: 'negative',
      message: 'Error al cargar departamentos',
      position: 'top'
    })
  } finally {
    cargandoDepartamentos.value = false
  }
}

const cargarProvincias = async (departamentoId) => {
  if (!departamentoId) {
    provincias.value = []
    formData.value.provincia = ''
    formData.value.distrito = ''
    return
  }

  cargandoProvincias.value = true
  try {
    await new Promise(resolve => setTimeout(resolve, 500))
    const provinciasData = datosUbigeo.provincias[departamentoId] || []
    provincias.value = provinciasData
    formData.value.provincia = ''
    formData.value.distrito = ''
  } catch (error) {
    console.error('Error cargando provincias:', error)
    $q.notify({
      type: 'negative',
      message: 'Error al cargar provincias',
      position: 'top'
    })
  } finally {
    cargandoProvincias.value = false
  }
}

const cargarDistritos = async (provinciaId) => {
  if (!provinciaId) {
    distritos.value = []
    formData.value.distrito = ''
    return
  }

  cargandoDistritos.value = true
  try {
    await new Promise(resolve => setTimeout(resolve, 500))
    const distritosData = datosUbigeo.distritos[formData.value.departamento + provinciaId] || []
    distritos.value = distritosData
    formData.value.distrito = ''
  } catch (error) {
    console.error('Error cargando distritos:', error)
    $q.notify({
      type: 'negative',
      message: 'Error al cargar distritos',
      position: 'top'
    })
  } finally {
    cargandoDistritos.value = false
  }
}

// DATOS DE EJEMPLO - Simulando una "base de datos" en localStorage
const obtenerAgentesDeLocalStorage = () => {
  try {
    const agentesGuardados = localStorage.getItem('agentes-aeo')
    return agentesGuardados ? JSON.parse(agentesGuardados) : []
  } catch {
    return []
  }
}

const guardarAgenteEnLocalStorage = (agentes) => {
  try {
    localStorage.setItem('agentes-aeo', JSON.stringify(agentes))
  } catch (error) {
    console.error('Error guardando en localStorage:', error)
  }
}

// CARGA DE DATOS PARA EDICIÓN
const cargarAgente = async (id) => {
  guardando.value = true
  try {
    await new Promise(resolve => setTimeout(resolve, 500))

    const agentes = obtenerAgentesDeLocalStorage()
    const agenteEncontrado = agentes.find(a => a.id === parseInt(id))

    if (!agenteEncontrado) {
      throw new Error('Agente no encontrado')
    }

    formData.value = { ...agenteEncontrado }

    if (agenteEncontrado.pais === 'PE' && agenteEncontrado.departamento) {
      await cargarProvincias(agenteEncontrado.departamento)
      if (agenteEncontrado.provincia) {
        await cargarDistritos(agenteEncontrado.provincia)
      }
    }

    if (agenteEncontrado.logo) {
      logoPreview.value = agenteEncontrado.logo
      existingLogo.value = agenteEncontrado.logo
    }

    existingImages.value = agenteEncontrado.images || []
    existingFiles.value = agenteEncontrado.files || []

  } catch (error) {
    console.error('Error:', error)
    $q.notify({
      type: 'negative',
      message: 'Error al cargar el agente',
      position: 'top'
    })
    router.push('/dashboard/aeo')
  } finally {
    guardando.value = false
  }
}

// MANEJO DE LOGO
const triggerLogoUpload = () => {
  logoInput.value.click()
}

const handleLogoUpload = (event) => {
  const file = event.target.files[0]
  if (file && file.type.startsWith('image/')) {
    if (file.size > 2 * 1024 * 1024) {
      $q.notify({
        type: 'warning',
        message: 'El logo no debe exceder los 2MB',
        position: 'top'
      })
      return
    }

    logoFile.value = file
    const reader = new FileReader()
    reader.onload = (e) => {
      logoPreview.value = e.target.result
    }
    reader.readAsDataURL(file)
  }
}

const eliminarLogo = () => {
  logoFile.value = null
  logoPreview.value = ''
  existingLogo.value = null
  if (logoInput.value) {
    logoInput.value.value = ''
  }
}

// MANEJO DE IMÁGENES
const triggerImagesUpload = () => {
  imagesInput.value.click()
}

const handleImagesUpload = (event) => {
  const files = Array.from(event.target.files)
  files.forEach(file => {
    if (file.type.startsWith('image/')) {
      if (file.size > 5 * 1024 * 1024) {
        $q.notify({
          type: 'warning',
          message: `La imagen ${file.name} excede los 5MB`,
          position: 'top'
        })
        return
      }

      const reader = new FileReader()
      reader.onload = (e) => {
        imagesPreviews.value.push({
          file: file,
          preview: e.target.result
        })
      }
      reader.readAsDataURL(file)
      newImages.value.push(file)
    }
  })
}

const eliminarImagenNueva = (index) => {
  imagesPreviews.value.splice(index, 1)
  newImages.value.splice(index, 1)
}

const eliminarImagenExistente = async (imageId) => {
  try {
    existingImages.value = existingImages.value.filter(img => img.id !== imageId)
    $q.notify({
      type: 'positive',
      message: 'Imagen eliminada',
      position: 'top'
    })
  } catch {
    $q.notify({
      type: 'negative',
      message: 'Error al eliminar la imagen',
      position: 'top'
    })
  }
}

// MANEJO DE ARCHIVOS
const triggerFilesUpload = () => {
  filesInput.value.click()
}

const handleFilesUpload = (event) => {
  const files = Array.from(event.target.files)
  files.forEach(file => {
    if (file.size > 10 * 1024 * 1024) {
      $q.notify({
        type: 'warning',
        message: `El archivo ${file.name} excede los 10MB`,
        position: 'top'
      })
      return
    }

    newFiles.value.push(file)
  })
}

const eliminarArchivoNuevo = (index) => {
  newFiles.value.splice(index, 1)
}

const eliminarArchivoExistente = async (fileId) => {
  try {
    existingFiles.value = existingFiles.value.filter(file => file.id !== fileId)
    $q.notify({
      type: 'positive',
      message: 'Archivo eliminado',
      position: 'top'
    })
  } catch {
    $q.notify({
      type: 'negative',
      message: 'Error al eliminar el archivo',
      position: 'top'
    })
  }
}

// VALIDACIÓN
const validarFormulario = () => {
  errors.value = {}
  let isValid = true

  if (!formData.value.nombre.trim()) {
    errors.value.nombre = 'El nombre es requerido'
    isValid = false
  }

  if (!formData.value.codigo.trim()) {
    errors.value.codigo = 'El código es requerido'
    isValid = false
  }

  if (formData.value.email && !/^\S+@\S+\.\S+$/.test(formData.value.email)) {
    errors.value.email = 'Email inválido'
    isValid = false
  }

  if (!formData.value.tipo) {
    errors.value.tipo = 'El tipo es requerido'
    isValid = false
  }

  // Validar representante legal
  if (!formData.value.representante_nombre.trim()) {
    errors.value.representante_nombre = 'El nombre del representante es requerido'
    isValid = false
  }

  if (!formData.value.representante_tipo_documento) {
    errors.value.representante_tipo_documento = 'El tipo de documento es requerido'
    isValid = false
  }

  if (!formData.value.representante_numero_documento.trim()) {
    errors.value.representante_numero_documento = 'El número de documento es requerido'
    isValid = false
  }

  if (!formData.value.representante_cargo.trim()) {
    errors.value.representante_cargo = 'El cargo es requerido'
    isValid = false
  }

  if (formData.value.representante_email && !/^\S+@\S+\.\S+$/.test(formData.value.representante_email)) {
    errors.value.representante_email = 'Email del representante inválido'
    isValid = false
  }

  return isValid
}

// NAVEGACIÓN
const cancelar = () => {
  router.push('/dashboard/aeo')
}

// GUARDADO
const guardarAgente = () => {
  if (!validarFormulario()) {
    $q.notify({
      type: 'warning',
      message: 'Por favor, complete los campos requeridos',
      position: 'top'
    })
    return
  }

  dialogoConfirmacion.value = true
}

const procesarGuardado = async () => {
  guardando.value = true
  dialogoConfirmacion.value = false

  try {
    const agentes = obtenerAgentesDeLocalStorage()

    if (isEditing.value) {
      // EDITAR AGENTE
      const index = agentes.findIndex(a => a.id === parseInt(route.params.id))
      if (index !== -1) {
        const agenteActualizado = {
          ...agentes[index],
          ...formData.value,
          updated_at: new Date().toISOString().split('T')[0]
        }

        if (logoFile.value) {
          agenteActualizado.logo = logoPreview.value
        }

        agenteActualizado.images = [
          ...existingImages.value,
          ...imagesPreviews.value.map((img, idx) => ({
            id: `new-img-${Date.now()}-${idx}`,
            url: img.preview,
            tipo_archivo: img.file.type
          }))
        ]

        agenteActualizado.files = [
          ...existingFiles.value,
          ...newFiles.value.map((file, idx) => ({
            id: `new-file-${Date.now()}-${idx}`,
            nombre_archivo: file.name,
            tipo_archivo: file.type,
            tamanio_archivo: file.size
          }))
        ]

        agentes[index] = agenteActualizado

        guardarAgenteEnLocalStorage(agentes)

        window.dispatchEvent(new CustomEvent('agente-actualizado', {
          detail: agenteActualizado
        }))

        $q.notify({
          type: 'positive',
          message: 'Agente actualizado exitosamente',
          position: 'top'
        })
      }
    } else {
      // CREAR NUEVO AGENTE
      const nuevoId = agentes.length > 0
        ? Math.max(...agentes.map(a => a.id)) + 1
        : 1

      const nuevoAgente = {
        ...formData.value,
        id: nuevoId,
        created_at: new Date().toISOString().split('T')[0],
        updated_at: new Date().toISOString().split('T')[0]
      }

      if (logoFile.value) {
        nuevoAgente.logo = logoPreview.value
      }

      nuevoAgente.images = imagesPreviews.value.map((img, idx) => ({
        id: `img-${Date.now()}-${idx}`,
        url: img.preview,
        tipo_archivo: img.file.type
      }))

      nuevoAgente.files = newFiles.value.map((file, idx) => ({
        id: `file-${Date.now()}-${idx}`,
        nombre_archivo: file.name,
        tipo_archivo: file.type,
        tamanio_archivo: file.size
      }))

      agentes.unshift(nuevoAgente)

      guardarAgenteEnLocalStorage(agentes)

      window.dispatchEvent(new CustomEvent('agente-creado', {
        detail: nuevoAgente
      }))

      $q.notify({
        type: 'positive',
        message: 'Agente creado exitosamente',
        position: 'top'
      })
    }

    // Redirigir después de un breve delay para mostrar la notificación
    setTimeout(() => {
      router.push('/dashboard/aeo')
    }, 1000)

  } catch (error) {
    console.error('Error:', error)
    $q.notify({
      type: 'negative',
      message: 'Error al guardar el agente',
      position: 'top'
    })
  } finally {
    guardando.value = false
  }
}

// WATCHER para limpiar ubicación cuando cambia el país
watch(() => formData.value.pais, (newPais) => {
  if (newPais !== 'PE') {
    formData.value.departamento = ''
    formData.value.provincia = ''
    formData.value.distrito = ''
    formData.value.direccion = ''
    formData.value.referencia = ''
    provincias.value = []
    distritos.value = []
  } else {
    cargarDepartamentos()
  }
})

// INICIALIZACIÓN
onMounted(() => {
  if (formData.value.pais === 'PE') {
    cargarDepartamentos()
  }

  if (isEditing.value && route.params.id) {
    cargarAgente(route.params.id)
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
.header-section {
  border-bottom: 1px solid #e0e0e0;
  margin-bottom: 24px;
}

.header-content {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  flex-wrap: wrap;
  gap: 16px;
}

.header-left {
  flex: 1;
  min-width: 0;
}

.header-actions {
  display: flex;
  align-items: center;
}

/* FORM CARDS */
.form-section-card {
  border-radius: 12px;
  border: 1px solid #e0e0e0;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
  margin-bottom: 24px;
}

.form-section-card .card-header {
  background: #fafafa;
  border-bottom: 1px solid #e0e0e0;
  padding: 20px;
  border-radius: 12px 12px 0 0;
}

.form-section-card .card-header .text-h6 {
  display: flex;
  align-items: center;
  color: #2c3e50;
  font-weight: 600;
}

/* LOGO UPLOAD */
.logo-upload-section {
  padding: 16px;
}

.logo-preview {
  display: flex;
  flex-direction: column;
  align-items: center;
}

.preview-container {
  position: relative;
  display: inline-block;
}

.preview-logo {
  border-radius: 8px;
  border: 1px solid #e0e0e0;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.delete-btn {
  position: absolute;
  top: -8px;
  right: -8px;
  background: white;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
  z-index: 1;
}

.upload-area {
  border: 2px dashed #e0e0e0;
  border-radius: 12px;
  padding: 40px 24px;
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
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 8px;
}

/* IMAGES */
.images-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
  gap: 12px;
  margin-bottom: 16px;
}

.image-item {
  position: relative;
  border-radius: 8px;
  overflow: hidden;
  border: 1px solid #e0e0e0;
  transition: transform 0.3s ease;
}

.image-item:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.image-thumbnail {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.image-item .delete-btn {
  top: 4px;
  right: 4px;
  opacity: 0;
  transition: opacity 0.3s ease;
}

.image-item:hover .delete-btn {
  opacity: 1;
}

/* FILES LIST */
.files-list {
  max-height: 300px;
  overflow-y: auto;
}

.files-list .q-item {
  border-radius: 6px;
  margin-bottom: 4px;
  transition: background-color 0.3s ease;
}

.files-list .q-item:hover {
  background-color: #f5f5f5;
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
    justify-content: flex-start;
    margin-top: 16px;
  }

  .images-grid {
    grid-template-columns: repeat(auto-fill, minmax(80px, 1fr));
  }

  .form-section-card {
    margin-bottom: 16px;
  }

  .form-section-card .card-header {
    padding: 16px;
  }
}

/* SCROLLBAR PERSONALIZADO */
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
</style>
