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
            @click="$router.go(-1)"
            class="q-mr-md"
            v-if="$route.meta.showBack"
          />
          <div>
            <h1 class="text-h4 text-weight-medium q-my-none">
              <q-icon name="campaign" class="q-mr-sm" />
              Comunicados
            </h1>
            <div class="text-subtitle2 text-grey-6">
              Gestiona todos los comunicados del sistema
            </div>
          </div>
        </div>

        <div class="header-actions">
          <q-btn
            color="primary"
            icon="add"
            label="Nuevo Comunicado"
            @click="nuevoComunicado"
            class="q-mr-sm"
          />
          <q-btn
            outline
            color="grey-7"
            icon="refresh"
            @click="cargarComunicados"
            :loading="cargando"
          >
            <q-tooltip>Refrescar</q-tooltip>
          </q-btn>
        </div>
      </div>

      <!-- STATS BAR -->
      <div class="stats-bar q-mt-md">
        <div class="row q-col-gutter-md">
          <div class="col-6 col-sm-3">
            <q-card flat class="stats-card">
              <q-card-section class="text-center">
                <div class="text-h5 text-weight-bold text-primary">
                  {{ stats.total }}
                </div>
                <div class="text-caption text-grey-7">
                  Total
                </div>
              </q-card-section>
            </q-card>
          </div>
          <div class="col-6 col-sm-3">
            <q-card flat class="stats-card">
              <q-card-section class="text-center">
                <div class="text-h5 text-weight-bold text-positive">
                  {{ stats.publicados }}
                </div>
                <div class="text-caption text-grey-7">
                  Publicados
                </div>
              </q-card-section>
            </q-card>
          </div>
          <div class="col-6 col-sm-3">
            <q-card flat class="stats-card">
              <q-card-section class="text-center">
                <div class="text-h5 text-weight-bold text-orange">
                  {{ stats.borradores }}
                </div>
                <div class="text-caption text-grey-7">
                  Borradores
                </div>
              </q-card-section>
            </q-card>
          </div>
          <div class="col-6 col-sm-3">
            <q-card flat class="stats-card">
              <q-card-section class="text-center">
                <div class="text-h5 text-weight-bold text-grey">
                  {{ stats.archivados }}
                </div>
                <div class="text-caption text-grey-7">
                  Archivados
                </div>
              </q-card-section>
            </q-card>
          </div>
        </div>
      </div>
    </div>

    <!-- BARRA DE BÚSQUEDA Y FILTROS -->
    <q-card class="filters-card q-mb-lg">
      <q-card-section class="q-pa-md">
        <div class="row q-col-gutter-md">
          <!-- BÚSQUEDA -->
          <div class="col-12 col-md-6">
            <q-input
              v-model="filtros.busqueda"
              placeholder="Buscar por título, contenido o resumen..."
              outlined
              dense
              clearable
              @clear="aplicarFiltros"
              @keyup.enter="aplicarFiltros"
            >
              <template v-slot:prepend>
                <q-icon name="search" />
              </template>
              <template v-slot:append>
                <q-btn
                  flat
                  round
                  icon="search"
                  @click="aplicarFiltros"
                  size="sm"
                />
              </template>
            </q-input>
          </div>

          <!-- FILTROS -->
          <div class="col-12 col-md-6">
            <div class="row q-col-gutter-sm">
              <div class="col-6 col-md-4">
                <q-select
                  v-model="filtros.estado"
                  :options="opcionesEstado"
                  label="Estado"
                  outlined
                  dense
                  clearable
                  emit-value
                  map-options
                />
              </div>
              <div class="col-6 col-md-4">
                <q-select
                  v-model="filtros.categoria"
                  :options="opcionesCategoria"
                  label="Categoría"
                  outlined
                  dense
                  clearable
                  emit-value
                  map-options
                />
              </div>
              <div class="col-12 col-md-4">
                <q-select
                  v-model="filtros.destacado"
                  :options="opcionesDestacado"
                  label="Destacado"
                  outlined
                  dense
                  clearable
                  emit-value
                  map-options
                />
              </div>
            </div>
          </div>
        </div>

        <!-- FILTROS AVANZADOS (Expandible) -->
        <q-expansion-item
          v-model="filtrosAvanzados"
          label="Filtros avanzados"
          class="q-mt-md"
        >
          <div class="row q-col-gutter-md q-pt-md">
            <div class="col-6 col-md-3">
              <q-input
                v-model="filtros.fechaDesde"
                label="Desde"
                type="date"
                outlined
                dense
                clearable
              />
            </div>
            <div class="col-6 col-md-3">
              <q-input
                v-model="filtros.fechaHasta"
                label="Hasta"
                type="date"
                outlined
                dense
                clearable
              />
            </div>
            <div class="col-12 col-md-6">
              <div class="row q-col-gutter-sm">
                <div class="col-6">
                  <q-input
                    v-model="filtros.prioridadMin"
                    label="Prioridad mín"
                    type="number"
                    min="0"
                    max="100"
                    outlined
                    dense
                    clearable
                  />
                </div>
                <div class="col-6">
                  <q-input
                    v-model="filtros.prioridadMax"
                    label="Prioridad máx"
                    type="number"
                    min="0"
                    max="100"
                    outlined
                    dense
                    clearable
                  />
                </div>
              </div>
            </div>
          </div>
        </q-expansion-item>

        <!-- ACCIONES DE FILTROS -->
        <div class="row justify-between items-center q-mt-md">
          <div class="col">
            <q-btn
              outline
              color="primary"
              icon="filter_alt"
              label="Aplicar filtros"
              @click="aplicarFiltros"
              class="q-mr-sm"
            />
            <q-btn
              outline
              color="grey"
              icon="clear_all"
              label="Limpiar filtros"
              @click="limpiarFiltros"
            />
          </div>

          <div class="col-auto">
            <div class="text-caption text-grey-6">
              {{ comunicadosFiltrados.length }} resultados
            </div>
          </div>
        </div>
      </q-card-section>
    </q-card>

    <!-- LISTADO DE COMUNICADOS -->
    <div v-if="comunicadosFiltrados.length > 0" class="cards-grid">
      <q-card
        v-for="comunicado in comunicadosPaginados"
        :key="comunicado.id"
        class="comunicado-card"
        :class="{
          'destacado-card': comunicado.destacado,
          'borrador-card': comunicado.estado === 'borrador'
        }"
      >
        <!-- BADGE DE ESTADO -->
        <div class="card-status" :class="`status-${comunicado.estado}`">
          {{ formatEstado(comunicado.estado) }}
          <q-icon
            v-if="comunicado.destacado"
            name="star"
            size="xs"
            class="q-ml-xs"
          />
        </div>

        <!-- IMAGEN DE PORTADA -->
        <div v-if="comunicado.imagen_portada" class="card-image">
          <q-img
            :src="comunicado.imagen_portada"
            :ratio="16/9"
            class="card-img"
          >
            <div class="image-overlay">
              <q-badge
                v-if="comunicado.categoria"
                color="primary"
                class="category-badge"
              >
                {{ formatCategoria(comunicado.categoria) }}
              </q-badge>
            </div>
          </q-img>
        </div>

        <!-- CONTENIDO DE LA CARD -->
        <q-card-section class="card-content">
          <!-- TÍTULO -->
          <div class="card-title">
            <h3 class="text-h6 text-weight-medium q-my-none">
              {{ comunicado.titulo }}
            </h3>
            <div class="text-caption text-grey-6 q-mt-xs">
              {{ formatFecha(comunicado.fecha_publicacion) }}
            </div>
          </div>

          <!-- RESUMEN -->
          <div class="card-summary q-mt-md">
            <div class="text-body2">
              {{ truncateText(comunicado.resumen, 120) }}
            </div>
          </div>

          <!-- TAGS -->
          <div v-if="comunicado.tags && comunicado.tags.length > 0" class="card-tags q-mt-md">
            <q-chip
              v-for="(tag, index) in comunicado.tags.slice(0, 3)"
              :key="index"
              size="sm"
              color="blue-grey-1"
              text-color="blue-grey-9"
              class="q-mr-xs q-mb-xs"
            >
              {{ tag }}
            </q-chip>
            <q-chip
              v-if="comunicado.tags.length > 3"
              size="sm"
              color="grey-2"
              text-color="grey-7"
            >
              +{{ comunicado.tags.length - 3 }}
            </q-chip>
          </div>

          <!-- METADATOS -->
          <div class="card-metadata q-mt-md">
            <div class="row items-center">
              <div class="col">
                <div class="text-caption text-grey-6">
                  <q-icon name="visibility" size="xs" class="q-mr-xs" />
                  {{ comunicado.vistas || 0 }} vistas
                </div>
              </div>
              <div class="col-auto">
                <div class="text-caption text-grey-6">
                  <q-icon name="priority_high" size="xs" class="q-mr-xs" />
                  Prioridad: {{ comunicado.prioridad || 0 }}
                </div>
              </div>
            </div>
          </div>

          <!-- DOCUMENTOS ADJUNTOS -->
          <div v-if="comunicado.documentos && comunicado.documentos.length > 0" class="card-documents q-mt-md">
            <div class="text-caption text-grey-6">
              <q-icon name="attach_file" size="xs" class="q-mr-xs" />
              {{ comunicado.documentos.length }} documento(s)
            </div>
          </div>
        </q-card-section>

        <!-- ACCIONES -->
        <q-card-actions class="card-actions">
          <div class="row full-width">
            <div class="col">
              <!-- ACCIÓN DE PUBLICACIÓN/DESPUBLICACIÓN -->
              <q-btn
                v-if="comunicado.estado === 'borrador'"
                flat
                dense
                color="positive"
                icon="publish"
                label="Publicar"
                @click="cambiarEstado(comunicado, 'publicado')"
                class="full-width"
                size="sm"
              />
              <q-btn
                v-else-if="comunicado.estado === 'publicado'"
                flat
                dense
                color="warning"
                icon="unpublished"
                label="Despublicar"
                @click="cambiarEstado(comunicado, 'borrador')"
                class="full-width"
                size="sm"
              />
              <q-btn
                v-else-if="comunicado.estado === 'archivado'"
                flat
                dense
                color="info"
                icon="archive"
                label="Restaurar"
                @click="cambiarEstado(comunicado, 'borrador')"
                class="full-width"
                size="sm"
              />
            </div>

            <div class="col-auto">
              <q-btn-group flat>
                <!-- VER -->
                <q-btn
                  flat
                  round
                  dense
                  icon="visibility"
                  color="info"
                  @click="verComunicado(comunicado)"
                >
                  <q-tooltip>Ver detalles</q-tooltip>
                </q-btn>

                <!-- EDITAR -->
                <q-btn
                  flat
                  round
                  dense
                  icon="edit"
                  color="primary"
                  @click="editarComunicado(comunicado)"
                >
                  <q-tooltip>Editar</q-tooltip>
                </q-btn>

                <!-- ARCHIVAR -->
                <q-btn
                  v-if="comunicado.estado !== 'archivado'"
                  flat
                  round
                  dense
                  icon="archive"
                  color="grey"
                  @click="cambiarEstado(comunicado, 'archivado')"
                >
                  <q-tooltip>Archivar</q-tooltip>
                </q-btn>

                <!-- ELIMINAR -->
                <q-btn
                  flat
                  round
                  dense
                  icon="delete"
                  color="negative"
                  @click="confirmarEliminar(comunicado)"
                >
                  <q-tooltip>Eliminar</q-tooltip>
                </q-btn>
              </q-btn-group>
            </div>
          </div>
        </q-card-actions>
      </q-card>
    </div>

    <!-- MENSAJE SIN RESULTADOS -->
    <div v-else class="empty-state">
      <q-card flat class="empty-card">
        <q-card-section class="text-center q-pa-xl">
          <q-icon name="campaign" size="xl" color="grey-4" class="q-mb-md" />
          <div class="text-h6 text-grey-7 q-mb-sm">
            No se encontraron comunicados
          </div>
          <div class="text-body1 text-grey-6 q-mb-md">
            {{ cargando ? 'Cargando comunicados...' : 'Intenta cambiar los filtros o crea un nuevo comunicado' }}
          </div>
          <q-btn
            v-if="!cargando"
            color="primary"
            icon="add"
            label="Crear primer comunicado"
            @click="nuevoComunicado"
          />
        </q-card-section>
      </q-card>
    </div>

    <!-- PAGINACIÓN -->
    <div v-if="comunicadosFiltrados.length > 0 && pagination.totalPages > 1" class="pagination-section q-mt-lg">
      <div class="row justify-center items-center">
        <div class="col-auto">
          <q-pagination
            v-model="pagination.currentPage"
            :max="pagination.totalPages"
            :max-pages="6"
            direction-links
            boundary-links
            color="primary"
            @update:model-value="cambiarPagina"
          />
        </div>

        <div class="col-auto q-ml-md">
          <div class="text-caption text-grey-6">
            Mostrando {{ pagination.startItem }}-{{ pagination.endItem }} de {{ comunicadosFiltrados.length }} comunicados
          </div>
        </div>

        <div class="col-auto q-ml-md">
          <q-select
            v-model="pagination.itemsPerPage"
            :options="[6, 12, 24, 48]"
            label="Por página"
            dense
            outlined
            style="min-width: 120px;"
            @update:model-value="cambiarItemsPorPagina"
          />
        </div>
      </div>
    </div>

    <!-- DIÁLOGO DE CONFIRMACIÓN DE ELIMINACIÓN -->
    <q-dialog v-model="dialogoEliminar" persistent>
      <q-card class="delete-dialog">
        <q-card-section class="row items-center">
          <q-avatar icon="warning" color="negative" text-color="white" />
          <span class="q-ml-sm text-h6">Eliminar Comunicado</span>
        </q-card-section>

        <q-card-section>
          <div class="text-body1">
            ¿Está seguro de eliminar el comunicado:
            <strong class="q-ml-xs">"{{ comunicadoSeleccionado?.titulo }}"</strong>?
          </div>
          <div class="text-caption text-grey-6 q-mt-sm">
            Esta acción no se puede deshacer y eliminará todos los documentos adjuntos.
          </div>
        </q-card-section>

        <q-card-actions align="right">
          <q-btn flat label="Cancelar" color="grey" v-close-popup />
          <q-btn flat label="Eliminar" color="negative" @click="eliminarComunicado" />
        </q-card-actions>
      </q-card>
    </q-dialog>

    <!-- DIÁLOGO DE CAMBIO DE ESTADO -->
    <q-dialog v-model="dialogoCambioEstado" persistent>
      <q-card class="state-dialog">
        <q-card-section class="row items-center">
          <q-avatar
            :icon="iconoEstado"
            :color="colorEstado"
            text-color="white"
          />
          <span class="q-ml-sm text-h6">{{ tituloCambioEstado }}</span>
        </q-card-section>

        <q-card-section>
          <div class="text-body1">
            ¿Desea {{ textoAccionEstado }} el comunicado:
            <strong class="q-ml-xs">"{{ comunicadoSeleccionado?.titulo }}"</strong>?
          </div>
          <div class="text-caption text-grey-6 q-mt-sm">
            {{ descripcionCambioEstado }}
          </div>
        </q-card-section>

        <q-card-actions align="right">
          <q-btn flat label="Cancelar" color="grey" v-close-popup />
          <q-btn flat :label="textoAccionEstado" :color="colorEstado" @click="procesarCambioEstado" />
        </q-card-actions>
      </q-card>
    </q-dialog>

    <!-- MODAL DE DETALLES PROFESIONAL -->
    <q-dialog v-model="dialogoVistaPrevia" maximized>
      <div class="preview-overlay">
        <div class="preview-container">
          <!-- HEADER DEL MODAL -->
          <div class="preview-header">
            <div class="header-content">
              <div class="header-left">
                <h2 class="text-h5 text-weight-medium q-my-none">
                  <q-icon name="campaign" class="q-mr-sm" />
                  Vista Previa del Comunicado
                </h2>
              </div>
              <div class="header-right">
                <q-btn
                  flat
                  round
                  icon="close"
                  @click="dialogoVistaPrevia = false"
                  size="md"
                />
              </div>
            </div>
          </div>

          <!-- CONTENIDO DEL MODAL -->
          <div class="preview-content">
            <!-- HERO SECTION -->
            <div class="hero-section">
              <div class="hero-overlay"></div>
              <div v-if="comunicadoVistaPrevia?.imagen_portada" class="hero-image">
                <q-img
                  :src="comunicadoVistaPrevia.imagen_portada"
                  :ratio="16/9"
                  class="hero-img"
                />
              </div>
              <div class="hero-content">
                <div class="hero-badges">
                  <q-badge :color="getColorEstado(comunicadoVistaPrevia?.estado)" class="q-mr-sm">
                    {{ formatEstado(comunicadoVistaPrevia?.estado) }}
                  </q-badge>
                  <q-badge v-if="comunicadoVistaPrevia?.destacado" color="amber" class="q-mr-sm">
                    <q-icon name="star" size="xs" class="q-mr-xs" />
                    Destacado
                  </q-badge>
                  <q-badge color="primary" class="q-mr-sm">
                    {{ formatCategoria(comunicadoVistaPrevia?.categoria) }}
                  </q-badge>
                  <q-badge color="blue-grey-6" class="q-mr-sm">
                    <q-icon name="visibility" size="xs" class="q-mr-xs" />
                    {{ comunicadoVistaPrevia?.vistas || 0 }} vistas
                  </q-badge>
                </div>
                <h1 class="text-h3 text-weight-bold text-white">
                  {{ comunicadoVistaPrevia?.titulo }}
                </h1>
                <div class="hero-meta">
                  <div class="meta-item">
                    <q-icon name="event" class="q-mr-xs" />
                    Publicado: {{ formatFecha(comunicadoVistaPrevia?.fecha_publicacion) }}
                  </div>
                  <div class="meta-item">
                    <q-icon name="priority_high" class="q-mr-xs" />
                    Prioridad: {{ comunicadoVistaPrevia?.prioridad || 0 }}/100
                  </div>
                </div>
              </div>
            </div>

            <!-- CONTENT WRAPPER -->
            <div class="content-wrapper">
              <!-- SIDEBAR -->
              <div class="sidebar">
                <!-- RESUMEN -->
                <q-card class="sidebar-card q-mb-md">
                  <q-card-section class="card-header">
                    <div class="text-h6">
                      <q-icon name="subject" class="q-mr-sm" />
                      Resumen
                    </div>
                  </q-card-section>
                  <q-card-section>
                    <div class="text-body1">
                      {{ comunicadoVistaPrevia?.resumen || 'Sin resumen' }}
                    </div>
                  </q-card-section>
                </q-card>

                <!-- METADATOS -->
                <q-card class="sidebar-card q-mb-md">
                  <q-card-section class="card-header">
                    <div class="text-h6">
                      <q-icon name="info" class="q-mr-sm" />
                      Información
                    </div>
                  </q-card-section>
                  <q-card-section>
                    <div class="metadata-list">
                      <div class="metadata-item">
                        <div class="metadata-label">Estado</div>
                        <div class="metadata-value">
                          <q-badge :color="getColorEstado(comunicadoVistaPrevia?.estado)">
                            {{ formatEstado(comunicadoVistaPrevia?.estado) }}
                          </q-badge>
                        </div>
                      </div>
                      <div class="metadata-item">
                        <div class="metadata-label">Categoría</div>
                        <div class="metadata-value">
                          {{ formatCategoria(comunicadoVistaPrevia?.categoria) }}
                        </div>
                      </div>
                      <div class="metadata-item">
                        <div class="metadata-label">Destacado</div>
                        <div class="metadata-value">
                          <q-icon
                            :name="comunicadoVistaPrevia?.destacado ? 'check_circle' : 'cancel'"
                            :color="comunicadoVistaPrevia?.destacado ? 'positive' : 'negative'"
                            size="sm"
                          />
                        </div>
                      </div>
                      <div class="metadata-item">
                        <div class="metadata-label">Prioridad</div>
                        <div class="metadata-value">
                          <q-linear-progress
                            :value="(comunicadoVistaPrevia?.prioridad || 0) / 100"
                            color="primary"
                            class="q-mt-xs"
                            size="md"
                          />
                          <div class="text-caption q-mt-xs">
                            {{ comunicadoVistaPrevia?.prioridad || 0 }}/100
                          </div>
                        </div>
                      </div>
                      <div class="metadata-item">
                        <div class="metadata-label">Documentos</div>
                        <div class="metadata-value">
                          {{ comunicadoVistaPrevia?.documentos?.length || 0 }} adjuntos
                        </div>
                      </div>
                    </div>
                  </q-card-section>
                </q-card>

                <!-- TAGS -->
                <q-card v-if="comunicadoVistaPrevia?.tags && comunicadoVistaPrevia.tags.length > 0" class="sidebar-card q-mb-md">
                  <q-card-section class="card-header">
                    <div class="text-h6">
                      <q-icon name="local_offer" class="q-mr-sm" />
                      Etiquetas
                    </div>
                  </q-card-section>
                  <q-card-section>
                    <div class="tags-container">
                      <q-chip
                        v-for="(tag, index) in comunicadoVistaPrevia.tags"
                        :key="index"
                        color="blue-grey-1"
                        text-color="blue-grey-9"
                        class="q-mb-xs q-mr-xs"
                      >
                        {{ tag }}
                      </q-chip>
                    </div>
                  </q-card-section>
                </q-card>

                <!-- ACCIONES RÁPIDAS -->
                <q-card class="sidebar-card">
                  <q-card-section class="card-header">
                    <div class="text-h6">
                      <q-icon name="bolt" class="q-mr-sm" />
                      Acciones
                    </div>
                  </q-card-section>
                  <q-card-section>
                    <div class="action-buttons">
                      <q-btn
                        color="primary"
                        icon="edit"
                        label="Editar"
                        @click="editarDesdeVistaPrevia"
                        class="full-width q-mb-sm"
                      />
                      <q-btn
                        color="grey"
                        icon="download"
                        label="Exportar PDF"
                        class="full-width q-mb-sm"
                      />
                      <q-btn
                        color="positive"
                        icon="share"
                        label="Compartir"
                        class="full-width"
                      />
                    </div>
                  </q-card-section>
                </q-card>
              </div>

              <!-- CONTENIDO PRINCIPAL -->
              <div class="main-content">
                <!-- CONTENIDO EDITORIAL -->
                <q-card class="content-card q-mb-md">
                  <q-card-section>
                    <div class="content-html" v-html="comunicadoVistaPrevia?.contenido"></div>
                  </q-card-section>
                </q-card>

                <!-- DOCUMENTOS ADJUNTOS -->
                <q-card v-if="comunicadoVistaPrevia?.documentos && comunicadoVistaPrevia.documentos.length > 0" class="content-card">
                  <q-card-section class="card-header">
                    <div class="text-h6">
                      <q-icon name="attach_file" class="q-mr-sm" />
                      Documentos Adjuntos
                      <q-badge color="primary" class="q-ml-sm">
                        {{ comunicadoVistaPrevia.documentos.length }}
                      </q-badge>
                    </div>
                  </q-card-section>
                  <q-card-section>
                    <div class="documents-grid">
                      <q-card
                        v-for="(documento, index) in comunicadoVistaPrevia.documentos"
                        :key="index"
                        class="document-card"
                        flat
                        bordered
                      >
                        <q-card-section class="q-pa-md">
                          <div class="row items-center">
                            <div class="col-auto">
                              <q-avatar
                                :color="getFileColor(documento.tipo_archivo)"
                                text-color="white"
                                size="lg"
                                class="q-mr-md"
                              >
                                <q-icon :name="getFileIcon(documento.tipo_archivo)" />
                              </q-avatar>
                            </div>
                            <div class="col">
                              <div class="text-h6 text-weight-medium q-mb-xs">
                                {{ documento.nombre_archivo }}
                              </div>
                              <div class="text-caption text-grey-6">
                                <div class="row items-center">
                                  <div class="col">
                                    {{ getFileType(documento.tipo_archivo) }}
                                  </div>
                                  <div class="col-auto">
                                    {{ formatBytes(documento.tamanio_archivo) }}
                                  </div>
                                </div>
                              </div>
                            </div>
                            <div class="col-auto">
                              <q-btn-group flat>
                                <q-btn
                                  flat
                                  round
                                  icon="visibility"
                                  color="info"
                                  @click="verDocumento(documento)"
                                >
                                  <q-tooltip>Vista previa</q-tooltip>
                                </q-btn>
                                <q-btn
                                  flat
                                  round
                                  icon="download"
                                  color="primary"
                                  @click="descargarDocumento(documento)"
                                >
                                  <q-tooltip>Descargar</q-tooltip>
                                </q-btn>
                              </q-btn-group>
                            </div>
                          </div>
                        </q-card-section>
                      </q-card>
                    </div>
                  </q-card-section>
                </q-card>
              </div>
            </div>
          </div>

          <!-- FOOTER DEL MODAL -->
          <div class="preview-footer">
            <div class="footer-content">
              <div class="footer-left">
                <div class="text-caption text-grey-6">
                  Última actualización: {{ formatFecha(comunicadoVistaPrevia?.updated_at || comunicadoVistaPrevia?.fecha_publicacion) }}
                </div>
              </div>
              <div class="footer-right">
                <q-btn
                  flat
                  color="grey"
                  icon="close"
                  label="Cerrar"
                  @click="dialogoVistaPrevia = false"
                  class="q-mr-sm"
                />
                <q-btn
                  color="primary"
                  icon="edit"
                  label="Editar"
                  @click="editarDesdeVistaPrevia"
                />
              </div>
            </div>
          </div>
        </div>
      </div>
    </q-dialog>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, watch } from 'vue'
import { useRouter } from 'vue-router'
import { useQuasar } from 'quasar'

const $q = useQuasar()
const router = useRouter()

// ESTADOS
const cargando = ref(false)
const comunicados = ref([])
const comunicadoSeleccionado = ref(null)
const comunicadoVistaPrevia = ref(null)
const nuevoEstado = ref('')

// DIÁLOGOS
const dialogoEliminar = ref(false)
const dialogoCambioEstado = ref(false)
const dialogoVistaPrevia = ref(false)
const filtrosAvanzados = ref(false)

// FILTROS
const filtros = ref({
  busqueda: '',
  estado: '',
  categoria: '',
  destacado: '',
  fechaDesde: '',
  fechaHasta: '',
  prioridadMin: '',
  prioridadMax: ''
})

// PAGINACIÓN
const pagination = ref({
  currentPage: 1,
  itemsPerPage: 12,
  totalPages: 1,
  startItem: 0,
  endItem: 0
})

// OPCIONES DE FILTROS
const opcionesEstado = [
  { label: 'Todos', value: '' },
  { label: 'Borrador', value: 'borrador' },
  { label: 'Publicado', value: 'publicado' },
  { label: 'Archivado', value: 'archivado' }
]

const opcionesCategoria = [
  { label: 'Todas', value: '' },
  { label: 'General', value: 'general' },
  { label: 'Noticias', value: 'noticias' },
  { label: 'Eventos', value: 'eventos' },
  { label: 'Importante', value: 'importante' },
  { label: 'Urgente', value: 'urgente' },
  { label: 'Anuncio', value: 'anuncio' }
]

const opcionesDestacado = [
  { label: 'Todos', value: '' },
  { label: 'Destacados', value: 'true' },
  { label: 'No destacados', value: 'false' }
]

// DATOS DE EJEMPLO (Simulación)
const datosEjemplo = [
  {
    id: 1,
    titulo: 'Nueva convocatoria para proyectos de investigación',
    contenido: `
      <div class="editor-content">
        <h2>Introducción</h2>
        <p>El Comité de Investigación de Procompite se complace en anunciar la apertura de la convocatoria anual para proyectos de investigación 2024. Esta iniciativa tiene como objetivo fomentar la investigación de calidad en áreas estratégicas para el desarrollo regional.</p>

        <h2>Objetivos</h2>
        <ul>
          <li>Promover la investigación científica y tecnológica de alto nivel</li>
          <li>Fortalecer las capacidades de investigación de las instituciones asociadas</li>
          <li>Generar conocimiento aplicable al desarrollo sostenible de la región</li>
          <li>Fomentar la colaboración interinstitucional e internacional</li>
        </ul>

        <h2>Áreas Prioritarias</h2>
        <p>Las propuestas deben enmarcarse en alguna de las siguientes áreas prioritarias:</p>
        <ol>
          <li><strong>Ciencias de la Salud:</strong> Investigaciones en medicina, salud pública y biotecnología</li>
          <li><strong>Tecnologías de la Información:</strong> Desarrollo de software, inteligencia artificial y ciberseguridad</li>
          <li><strong>Sostenibilidad Ambiental:</strong> Proyectos relacionados con cambio climático y energías renovables</li>
          <li><strong>Desarrollo Social:</strong> Estudios en educación, economía y políticas públicas</li>
        </ol>

        <h2>Requisitos de Participación</h2>
        <p>Los investigadores principales deben contar con:</p>
        <ul>
          <li>Grado académico mínimo de maestría</li>
          <li>Experiencia comprobada en investigación</li>
          <li>Afiliación a una institución académica o de investigación</li>
          <li>Equipo de trabajo multidisciplinario</li>
        </ul>

        <h2>Cronograma</h2>
        <table class="q-table">
          <thead>
            <tr>
              <th>Actividad</th>
              <th>Fecha</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>Apertura de convocatoria</td>
              <td>15 de Diciembre 2024</td>
            </tr>
            <tr>
              <td>Cierre de recepción de propuestas</td>
              <td>31 de Enero 2025</td>
            </tr>
            <tr>
              <td>Evaluación de proyectos</td>
              <td>1-28 de Febrero 2025</td>
            </tr>
            <tr>
              <td>Publicación de resultados</td>
              <td>15 de Marzo 2025</td>
            </tr>
          </tbody>
        </table>

        <h2>Presupuesto y Financiamiento</h2>
        <p>El monto máximo por proyecto es de $50,000 USD, distribuidos de la siguiente manera:</p>
        <ul>
          <li>70% para equipamiento y materiales</li>
          <li>20% para recursos humanos</li>
          <li>10% para gastos administrativos y divulgación</li>
        </ul>

        <blockquote>
          <p>Esta convocatoria representa una oportunidad única para investigadores que buscan desarrollar proyectos innovadores con impacto social y científico significativo.</p>
        </blockquote>

        <h2>Contacto</h2>
        <p>Para mayor información, contactar a:</p>
        <p><strong>Dra. María Rodríguez</strong><br>
        Coordinadora de Investigación<br>
        Email: investigacion@procompite.org<br>
        Teléfono: +51 987 654 321</p>
      </div>
    `,
    resumen: 'Convocatoria abierta para la presentación de proyectos de investigación en áreas estratégicas. Financiamiento disponible hasta $50,000 USD por proyecto. Plazo máximo: 31 de Enero 2025.',
    categoria: 'importante',
    fecha_publicacion: '2024-12-15 10:00',
    estado: 'publicado',
    tags: ['investigación', 'convocatoria', 'financiamiento', 'ciencia', 'tecnología'],
    prioridad: 95,
    destacado: true,
    vistas: 245,
    imagen_portada: 'https://images.unsplash.com/photo-1581094794329-c8112a89af12?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80',
    documentos: [
      {
        id: 1,
        nombre_archivo: 'bases_convocatoria_2024.pdf',
        tipo_archivo: 'application/pdf',
        tamanio_archivo: 2456789
      },
      {
        id: 2,
        nombre_archivo: 'formulario_solicitud.docx',
        tipo_archivo: 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        tamanio_archivo: 456789
      },
      {
        id: 3,
        nombre_archivo: 'cronograma_detallado.xlsx',
        tipo_archivo: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        tamanio_archivo: 1567890
      }
    ]
  },
  {
    id: 2,
    titulo: 'Mantenimiento programado del sistema',
    contenido: '<p>El sistema de gestión de Procompite estará en mantenimiento programado el próximo sábado 21 de diciembre de 2024, de 2:00 AM a 6:00 AM (GMT-5).</p><p>Durante este periodo, los servicios estarán temporalmente no disponibles. Agradecemos su comprensión.</p>',
    resumen: 'Interrupción programada del servicio por mantenimiento preventivo del sistema. Duración estimada: 4 horas.',
    categoria: 'urgente',
    fecha_publicacion: '2024-12-10 14:30',
    estado: 'publicado',
    tags: ['mantenimiento', 'sistema', 'notificación', 'tecnología'],
    prioridad: 85,
    destacado: false,
    vistas: 189,
    imagen_portada: null,
    documentos: []
  },
  {
    id: 3,
    titulo: 'Taller de capacitación en metodologías ágiles',
    contenido: '<p>Invitamos a todos los investigadores y personal administrativo a participar en el taller "Metodologías Ágiles para la Gestión de Proyectos".</p><p>Fecha: 25 de enero de 2025<br>Hora: 9:00 AM - 5:00 PM<br>Lugar: Auditorio Principal<br>Cupos limitados</p>',
    resumen: 'Taller gratuito sobre metodologías ágiles aplicadas a la gestión de proyectos de investigación. Incluye certificación.',
    categoria: 'eventos',
    fecha_publicacion: '2024-12-05 09:00',
    estado: 'borrador',
    tags: ['capacitación', 'metodologías', 'desarrollo', 'proyectos'],
    prioridad: 65,
    destacado: false,
    vistas: 0,
    imagen_portada: 'https://images.unsplash.com/photo-1552664730-d307ca884978?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80',
    documentos: [
      {
        id: 1,
        nombre_archivo: 'agenda_taller_metodologias_agiles.docx',
        tipo_archivo: 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        tamanio_archivo: 345678
      },
      {
        id: 2,
        nombre_archivo: 'material_apoyo_taller.zip',
        tipo_archivo: 'application/zip',
        tamanio_archivo: 4567890
      }
    ]
  },
  {
    id: 4,
    titulo: 'Resultados de la evaluación de proyectos 2024',
    contenido: '<p>Se han publicado los resultados de la evaluación de proyectos del primer semestre de 2024. Un total de 45 proyectos fueron evaluados, de los cuales 25 han sido aprobados para financiamiento.</p>',
    resumen: 'Resultados oficiales de la evaluación de proyectos presentados en la convocatoria 2024-I.',
    categoria: 'noticias',
    fecha_publicacion: '2024-11-28 16:45',
    estado: 'archivado',
    tags: ['resultados', 'evaluación', 'proyectos', 'financiamiento'],
    prioridad: 75,
    destacado: false,
    vistas: 312,
    imagen_portada: null,
    documentos: [
      {
        id: 1,
        nombre_archivo: 'resultados_evaluacion_2024_s1.xlsx',
        tipo_archivo: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        tamanio_archivo: 1567890
      },
      {
        id: 2,
        nombre_archivo: 'lista_proyectos_aprobados.pdf',
        tipo_archivo: 'application/pdf',
        tamanio_archivo: 987654
      }
    ]
  }
]

// COMPUTED
const comunicadosFiltrados = computed(() => {
  let filtered = [...comunicados.value]

  // Filtro de búsqueda
  if (filtros.value.busqueda) {
    const search = filtros.value.busqueda.toLowerCase()
    filtered = filtered.filter(comunicado =>
      comunicado.titulo.toLowerCase().includes(search) ||
      (comunicado.resumen && comunicado.resumen.toLowerCase().includes(search)) ||
      (comunicado.contenido && comunicado.contenido.toLowerCase().includes(search)) ||
      (comunicado.tags && comunicado.tags.some(tag => tag.toLowerCase().includes(search)))
    )
  }

  // Filtro por estado
  if (filtros.value.estado) {
    filtered = filtered.filter(comunicado => comunicado.estado === filtros.value.estado)
  }

  // Filtro por categoría
  if (filtros.value.categoria) {
    filtered = filtered.filter(comunicado => comunicado.categoria === filtros.value.categoria)
  }

  // Filtro por destacado
  if (filtros.value.destacado !== '') {
    const destacado = filtros.value.destacado === 'true'
    filtered = filtered.filter(comunicado => comunicado.destacado === destacado)
  }

  // Filtro por fechas
  if (filtros.value.fechaDesde) {
    filtered = filtered.filter(comunicado =>
      new Date(comunicado.fecha_publicacion) >= new Date(filtros.value.fechaDesde)
    )
  }

  if (filtros.value.fechaHasta) {
    filtered = filtered.filter(comunicado =>
      new Date(comunicado.fecha_publicacion) <= new Date(filtros.value.fechaHasta + 'T23:59:59')
    )
  }

  // Filtro por prioridad
  if (filtros.value.prioridadMin) {
    filtered = filtered.filter(comunicado =>
      comunicado.prioridad >= parseInt(filtros.value.prioridadMin)
    )
  }

  if (filtros.value.prioridadMax) {
    filtered = filtered.filter(comunicado =>
      comunicado.prioridad <= parseInt(filtros.value.prioridadMax)
    )
  }

  // Ordenar por fecha (más recientes primero) y luego por prioridad
  return filtered.sort((a, b) => {
    const dateA = new Date(a.fecha_publicacion)
    const dateB = new Date(b.fecha_publicacion)
    if (dateB - dateA !== 0) return dateB - dateA
    return (b.prioridad || 0) - (a.prioridad || 0)
  })
})

const comunicadosPaginados = computed(() => {
  const start = (pagination.value.currentPage - 1) * pagination.value.itemsPerPage
  const end = start + pagination.value.itemsPerPage
  return comunicadosFiltrados.value.slice(start, end)
})

const stats = computed(() => {
  const total = comunicados.value.length
  const publicados = comunicados.value.filter(c => c.estado === 'publicado').length
  const borradores = comunicados.value.filter(c => c.estado === 'borrador').length
  const archivados = comunicados.value.filter(c => c.estado === 'archivado').length

  return { total, publicados, borradores, archivados }
})

const tituloCambioEstado = computed(() => {
  const map = {
    'publicado': 'Publicar Comunicado',
    'borrador': 'Cambiar a Borrador',
    'archivado': 'Archivar Comunicado'
  }
  return map[nuevoEstado.value] || 'Cambiar Estado'
})

const textoAccionEstado = computed(() => {
  const map = {
    'publicado': 'Publicar',
    'borrador': 'Despublicar',
    'archivado': 'Archivar'
  }
  return map[nuevoEstado.value] || 'Cambiar'
})

const descripcionCambioEstado = computed(() => {
  const map = {
    'publicado': 'El comunicado será visible para todos los usuarios.',
    'borrador': 'El comunicado solo será visible para editores.',
    'archivado': 'El comunicado será movido al archivo histórico.'
  }
  return map[nuevoEstado.value] || ''
})

const iconoEstado = computed(() => {
  const map = {
    'publicado': 'publish',
    'borrador': 'edit',
    'archivado': 'archive'
  }
  return map[nuevoEstado.value] || 'flag'
})

const colorEstado = computed(() => {
  const map = {
    'publicado': 'positive',
    'borrador': 'orange',
    'archivado': 'grey'
  }
  return map[nuevoEstado.value] || 'primary'
})

// MÉTODOS DE UTILIDAD
const formatEstado = (estado) => {
  const map = {
    'borrador': 'Borrador',
    'publicado': 'Publicado',
    'archivado': 'Archivado'
  }
  return map[estado] || estado
}

const formatCategoria = (categoria) => {
  const map = {
    'general': 'General',
    'noticias': 'Noticias',
    'eventos': 'Eventos',
    'importante': 'Importante',
    'urgente': 'Urgente',
    'anuncio': 'Anuncio'
  }
  return map[categoria] || categoria
}

const formatFecha = (fecha) => {
  if (!fecha) return 'Sin fecha'
  const date = new Date(fecha)
  return date.toLocaleDateString('es-ES', {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  })
}

const truncateText = (text, maxLength) => {
  if (!text) return ''
  if (text.length <= maxLength) return text
  return text.substring(0, maxLength) + '...'
}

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
  if (mimeType.includes('powerpoint') || mimeType.includes('presentation')) return 'slideshow'
  if (mimeType.includes('zip') || mimeType.includes('compressed')) return 'folder_zip'
  if (mimeType.includes('image')) return 'image'
  if (mimeType.includes('text')) return 'text_snippet'
  return 'insert_drive_file'
}

const getFileColor = (mimeType) => {
  if (!mimeType) return 'grey'
  if (mimeType.includes('pdf')) return 'negative'
  if (mimeType.includes('word') || mimeType.includes('doc')) return 'primary'
  if (mimeType.includes('excel') || mimeType.includes('sheet')) return 'positive'
  if (mimeType.includes('powerpoint') || mimeType.includes('presentation')) return 'warning'
  if (mimeType.includes('zip') || mimeType.includes('compressed')) return 'purple'
  return 'grey'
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

const getColorEstado = (estado) => {
  const map = {
    'borrador': 'orange',
    'publicado': 'positive',
    'archivado': 'grey'
  }
  return map[estado] || 'grey'
}

const verDocumento = (documento) => {
  $q.notify({
    type: 'info',
    message: `Vista previa de ${documento.nombre_archivo}`,
    position: 'top'
  })
}

// MÉTODOS PRINCIPALES
const cargarComunicados = async () => {
  cargando.value = true

  try {
    // Simular carga de datos
    await new Promise(resolve => setTimeout(resolve, 800))

    // Usar datos de ejemplo
    comunicados.value = [...datosEjemplo]

    // Actualizar paginación
    actualizarPaginacion()

  } catch {
    $q.notify({
      type: 'negative',
      message: 'Error al cargar los comunicados',
      position: 'top'
    })
  } finally {
    cargando.value = false
  }
}

const aplicarFiltros = () => {
  pagination.value.currentPage = 1
  actualizarPaginacion()
}

const limpiarFiltros = () => {
  filtros.value = {
    busqueda: '',
    estado: '',
    categoria: '',
    destacado: '',
    fechaDesde: '',
    fechaHasta: '',
    prioridadMin: '',
    prioridadMax: ''
  }
  pagination.value.currentPage = 1
  actualizarPaginacion()
}

const actualizarPaginacion = () => {
  const totalItems = comunicadosFiltrados.value.length
  pagination.value.totalPages = Math.ceil(totalItems / pagination.value.itemsPerPage)
  pagination.value.startItem = Math.min((pagination.value.currentPage - 1) * pagination.value.itemsPerPage + 1, totalItems)
  pagination.value.endItem = Math.min(pagination.value.currentPage * pagination.value.itemsPerPage, totalItems)
}

const cambiarPagina = (page) => {
  pagination.value.currentPage = page
  window.scrollTo({ top: 0, behavior: 'smooth' })
}

const cambiarItemsPorPagina = (items) => {
  pagination.value.itemsPerPage = items
  pagination.value.currentPage = 1
  actualizarPaginacion()
}

const nuevoComunicado = () => {
  router.push('comunicados/nuevo')
}

const editarComunicado = (comunicado) => {
  router.push(`comunicados/${comunicado.id}`)
}

const editarDesdeVistaPrevia = () => {
  if (comunicadoVistaPrevia.value) {
    editarComunicado(comunicadoVistaPrevia.value)
    dialogoVistaPrevia.value = false
  }
}

const verComunicado = (comunicado) => {
  comunicadoVistaPrevia.value = comunicado
  dialogoVistaPrevia.value = true

  // Simular incremento de vistas
  const index = comunicados.value.findIndex(c => c.id === comunicado.id)
  if (index !== -1) {
    comunicados.value[index].vistas = (comunicados.value[index].vistas || 0) + 1
  }
}

const cambiarEstado = (comunicado, estado) => {
  comunicadoSeleccionado.value = comunicado
  nuevoEstado.value = estado
  dialogoCambioEstado.value = true
}

const procesarCambioEstado = async () => {
  try {
    const index = comunicados.value.findIndex(c => c.id === comunicadoSeleccionado.value.id)
    if (index !== -1) {
      comunicados.value[index].estado = nuevoEstado.value

      $q.notify({
        type: 'positive',
        message: `Comunicado ${textoAccionEstado.value.toLowerCase()} exitosamente`,
        position: 'top'
      })
    }
  } catch {
    $q.notify({
      type: 'negative',
      message: 'Error al cambiar el estado',
      position: 'top'
    })
  } finally {
    dialogoCambioEstado.value = false
    comunicadoSeleccionado.value = null
    nuevoEstado.value = ''
  }
}

const confirmarEliminar = (comunicado) => {
  comunicadoSeleccionado.value = comunicado
  dialogoEliminar.value = true
}

const eliminarComunicado = async () => {
  try {
    const index = comunicados.value.findIndex(c => c.id === comunicadoSeleccionado.value.id)
    if (index !== -1) {
      comunicados.value.splice(index, 1)

      $q.notify({
        type: 'positive',
        message: 'Comunicado eliminado exitosamente',
        position: 'top'
      })

      actualizarPaginacion()
    }
  } catch {
    $q.notify({
      type: 'negative',
      message: 'Error al eliminar el comunicado',
      position: 'top'
    })
  } finally {
    dialogoEliminar.value = false
    comunicadoSeleccionado.value = null
  }
}

const descargarDocumento = (documento) => {
  $q.notify({
    type: 'info',
    message: `Descargando ${documento.nombre_archivo}...`,
    position: 'top'
  })
  // En un entorno real, aquí se descargaría el archivo
}

// WATCHERS
watch(comunicadosFiltrados, () => {
  actualizarPaginacion()
})

// INICIALIZACIÓN
onMounted(() => {
  cargarComunicados()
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

/* STATS */
.stats-bar {
  margin-top: 24px;
}

.stats-card {
  border-radius: 8px;
  border: 1px solid #e0e0e0;
  transition: transform 0.3s ease;
}

.stats-card:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

/* FILTERS */
.filters-card {
  border-radius: 12px;
  border: 1px solid #e0e0e0;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
}

/* CARDS GRID */
.cards-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
  gap: 24px;
  margin-top: 24px;
}

@media (max-width: 768px) {
  .cards-grid {
    grid-template-columns: 1fr;
  }
}

/* COMUNICADO CARD */
.comunicado-card {
  border-radius: 12px;
  border: 1px solid #e0e0e0;
  overflow: hidden;
  transition: all 0.3s ease;
  position: relative;
  display: flex;
  flex-direction: column;
  height: 100%;
}

.comunicado-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
  border-color: #2196f3;
}

.destacado-card {
  border-left: 4px solid #ff9800;
}

.borrador-card {
  border-left: 4px solid #ff9800;
}

/* CARD STATUS */
.card-status {
  position: absolute;
  top: 12px;
  right: 12px;
  padding: 4px 12px;
  border-radius: 20px;
  font-size: 0.75rem;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  z-index: 2;
}

.status-borrador {
  background-color: #fff3e0;
  color: #ef6c00;
}

.status-publicado {
  background-color: #e8f5e9;
  color: #2e7d32;
}

.status-archivado {
  background-color: #f5f5f5;
  color: #616161;
}

/* CARD IMAGE */
.card-image {
  height: 180px;
  overflow: hidden;
}

.card-img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform 0.5s ease;
}

.comunicado-card:hover .card-img {
  transform: scale(1.05);
}

.image-overlay {
  position: absolute;
  top: 12px;
  left: 12px;
}

.category-badge {
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

/* CARD CONTENT */
.card-content {
  flex: 1;
  padding: 20px;
}

.card-title {
  margin-bottom: 12px;
}

.card-summary {
  color: #616161;
  line-height: 1.5;
}

.card-tags {
  display: flex;
  flex-wrap: wrap;
  gap: 4px;
}

.card-metadata {
  border-top: 1px solid #f0f0f0;
  padding-top: 12px;
  margin-top: 12px;
}

.card-documents {
  border-top: 1px solid #f0f0f0;
  padding-top: 12px;
  margin-top: 12px;
}

/* CARD ACTIONS */
.card-actions {
  padding: 16px 20px;
  border-top: 1px solid #f0f0f0;
  background-color: #fafafa;
}

/* EMPTY STATE */
.empty-state {
  margin: 48px 0;
}

.empty-card {
  border: 2px dashed #e0e0e0;
  border-radius: 12px;
  background-color: #fafafa;
}

/* PAGINATION */
.pagination-section {
  padding: 24px 0;
  border-top: 1px solid #e0e0e0;
}

/* DIALOGS */
.delete-dialog,
.state-dialog {
  min-width: 400px;
  max-width: 500px;
  border-radius: 12px;
}

/* MODAL DE DETALLES PROFESIONAL */
.preview-overlay {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(0, 0, 0, 0.8);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 10000;
  animation: fadeIn 0.3s ease;
}

.preview-container {
  width: 95%;
  height: 95%;
  background: white;
  border-radius: 16px;
  overflow: hidden;
  display: flex;
  flex-direction: column;
  animation: slideUp 0.3s ease;
}

.preview-header {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  padding: 20px 24px;
  position: relative;
  z-index: 2;
}

.preview-header .header-content {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.preview-header .header-right button {
  color: white;
}

.preview-content {
  flex: 1;
  overflow-y: auto;
  background: #f8f9fa;
}

/* HERO SECTION */
.hero-section {
  position: relative;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  padding: 40px 24px;
  margin-bottom: 24px;
}

.hero-overlay {
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(0, 0, 0, 0.3);
}

.hero-image {
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  opacity: 0.2;
}

.hero-img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.hero-content {
  position: relative;
  z-index: 1;
  max-width: 1200px;
  margin: 0 auto;
}

.hero-badges {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
  margin-bottom: 16px;
}

.hero-badges .q-badge {
  font-weight: 600;
  padding: 6px 12px;
  border-radius: 20px;
}

.hero-meta {
  display: flex;
  gap: 24px;
  margin-top: 16px;
  font-size: 0.9rem;
  opacity: 0.9;
}

.meta-item {
  display: flex;
  align-items: center;
}

/* CONTENT WRAPPER */
.content-wrapper {
  display: grid;
  grid-template-columns: 300px 1fr;
  gap: 24px;
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 24px 24px;
}

@media (max-width: 1024px) {
  .content-wrapper {
    grid-template-columns: 1fr;
  }
}

/* SIDEBAR */
.sidebar-card {
  border-radius: 12px;
  border: 1px solid #e0e0e0;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
}

.sidebar-card .card-header {
  background: #fafafa;
  border-bottom: 1px solid #e0e0e0;
  padding: 16px;
  border-radius: 12px 12px 0 0;
}

.metadata-list {
  display: flex;
  flex-direction: column;
  gap: 16px;
}

.metadata-item {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
}

.metadata-label {
  color: #666;
  font-weight: 500;
  font-size: 0.9rem;
}

.metadata-value {
  text-align: right;
  font-weight: 600;
}

.tags-container {
  display: flex;
  flex-wrap: wrap;
  gap: 4px;
}

.action-buttons button {
  margin-bottom: 8px;
}

/* MAIN CONTENT */
.content-card {
  border-radius: 12px;
  border: 1px solid #e0e0e0;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
  margin-bottom: 24px;
}

.content-card .card-header {
  background: #fafafa;
  border-bottom: 1px solid #e0e0e0;
  padding: 20px;
  border-radius: 12px 12px 0 0;
}

.content-html {
  line-height: 1.8;
  font-size: 1.1rem;
  color: #333;
}

.content-html :deep(h1),
.content-html :deep(h2),
.content-html :deep(h3) {
  margin-top: 1.5em;
  margin-bottom: 0.5em;
  color: #2c3e50;
}

.content-html :deep(p) {
  margin-bottom: 1.2em;
}

.content-html :deep(ul),
.content-html :deep(ol) {
  margin-bottom: 1.2em;
  padding-left: 1.5em;
}

.content-html :deep(blockquote) {
  border-left: 4px solid #667eea;
  padding: 16px 20px;
  margin: 24px 0;
  background: #f8f9fa;
  border-radius: 0 8px 8px 0;
  font-style: italic;
}

.content-html :deep(table) {
  width: 100%;
  border-collapse: collapse;
  margin: 24px 0;
}

.content-html :deep(table th) {
  background: #f8f9fa;
  padding: 12px;
  text-align: left;
  border-bottom: 2px solid #e0e0e0;
}

.content-html :deep(table td) {
  padding: 12px;
  border-bottom: 1px solid #e0e0e0;
}

/* DOCUMENTOS */
.documents-grid {
  display: grid;
  gap: 16px;
}

.document-card {
  border-radius: 8px;
  transition: all 0.3s ease;
}

.document-card:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
  border-color: #2196f3;
}

/* FOOTER */
.preview-footer {
  background: #f8f9fa;
  border-top: 1px solid #e0e0e0;
  padding: 16px 24px;
}

.preview-footer .footer-content {
  display: flex;
  justify-content: space-between;
  align-items: center;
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

  .cards-grid {
    gap: 16px;
  }

  .preview-container {
    width: 100%;
    height: 100%;
    border-radius: 0;
  }

  .content-wrapper {
    padding: 0 16px 16px;
    gap: 16px;
  }

  .hero-section {
    padding: 24px 16px;
  }

  .hero-meta {
    flex-direction: column;
    gap: 8px;
  }

  .preview-footer .footer-content {
    flex-direction: column;
    gap: 16px;
    align-items: stretch;
  }
}

/* ANIMATIONS */
@keyframes fadeIn {
  from { opacity: 0; }
  to { opacity: 1; }
}

@keyframes slideUp {
  from {
    opacity: 0;
    transform: translateY(20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

/* SCROLLBAR */
::-webkit-scrollbar {
  width: 8px;
  height: 8px;
}

::-webkit-scrollbar-track {
  background: #f1f1f1;
  border-radius: 4px;
}

::-webkit-scrollbar-thumb {
  background: #c1c1c1;
  border-radius: 4px;
}

::-webkit-scrollbar-thumb:hover {
  background: #a8a8a8;
}
</style>
