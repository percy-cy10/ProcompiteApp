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
              <q-icon name="business" class="q-mr-sm" />
              Agentes AEO
            </h1>
            <div class="text-subtitle2 text-grey-6">
              Administra todos los agentes autorizados económica y operativamente
            </div>
          </div>
        </div>

        <div class="header-actions">
          <q-btn
            color="primary"
            icon="add"
            label="Nuevo Agente"
            @click="nuevoAgente"
            class="q-mr-sm"
          />
          <q-btn
            outline
            color="grey-7"
            icon="refresh"
            @click="cargarAgentes"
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
                  {{ stats.activos }}
                </div>
                <div class="text-caption text-grey-7">
                  Activos
                </div>
              </q-card-section>
            </q-card>
          </div>
          <div class="col-6 col-sm-3">
            <q-card flat class="stats-card">
              <q-card-section class="text-center">
                <div class="text-h5 text-weight-bold text-orange">
                  {{ stats.pendientes }}
                </div>
                <div class="text-caption text-grey-7">
                  Pendientes
                </div>
              </q-card-section>
            </q-card>
          </div>
          <div class="col-6 col-sm-3">
            <q-card flat class="stats-card">
              <q-card-section class="text-center">
                <div class="text-h5 text-weight-bold text-negative">
                  {{ stats.inactivos }}
                </div>
                <div class="text-caption text-grey-7">
                  Inactivos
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
              placeholder="Buscar por nombre, código, email o teléfono..."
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
                  v-model="filtros.tipo"
                  :options="opcionesTipo"
                  label="Tipo"
                  outlined
                  dense
                  clearable
                  emit-value
                  map-options
                />
              </div>
              <div class="col-12 col-md-4">
                <q-select
                  v-model="filtros.orden"
                  :options="opcionesOrden"
                  label="Ordenar por"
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
                label="Registro desde"
                type="date"
                outlined
                dense
                clearable
              />
            </div>
            <div class="col-6 col-md-3">
              <q-input
                v-model="filtros.fechaHasta"
                label="Registro hasta"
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
                    v-model="filtros.codigo"
                    label="Código específico"
                    outlined
                    dense
                    clearable
                  />
                </div>
                <div class="col-6">
                  <q-select
                    v-model="filtros.pais"
                    :options="opcionesPais"
                    label="País"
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
              {{ agentesFiltrados.length }} resultados
            </div>
          </div>
        </div>
      </q-card-section>
    </q-card>

    <!-- LISTADO DE AGENTES -->
    <div v-if="agentesFiltrados.length > 0" class="cards-grid">
      <q-card
        v-for="agente in agentesPaginados"
        :key="agente.id"
        class="agente-card"
        :class="{
          'destacado-card': agente.destacado,
          'inactivo-card': agente.estado === 'inactivo'
        }"
      >
        <!-- BADGE DE ESTADO -->
        <div class="card-status" :class="`status-${agente.estado}`">
          {{ formatEstado(agente.estado) }}
          <q-icon
            v-if="agente.destacado"
            name="star"
            size="xs"
            class="q-ml-xs"
          />
        </div>

        <!-- LOGO DEL AGENTE -->
        <div class="card-logo-section">
          <div class="logo-container">
            <q-avatar
              v-if="agente.logo"
              size="80px"
              class="logo-avatar"
            >
              <q-img
                :src="agente.logo"
                :ratio="1"
                class="logo-img"
              />
            </q-avatar>
            <q-avatar
              v-else
              size="80px"
              color="primary"
              text-color="white"
              class="logo-avatar-placeholder"
            >
              <q-icon name="business" size="xl" />
            </q-avatar>

            <div class="logo-info">
              <div class="text-h6 text-weight-medium">
                {{ agente.nombre }}
              </div>
              <div class="text-caption text-grey-6 q-mt-xs">
                <q-icon name="fingerprint" size="xs" class="q-mr-xs" />
                {{ agente.codigo }}
              </div>
            </div>
          </div>
        </div>

        <!-- CONTENIDO DE LA CARD -->
        <q-card-section class="card-content">
          <!-- INFORMACIÓN BÁSICA -->
          <div class="info-section q-mb-md">
            <div class="row q-col-gutter-sm">
              <div class="col-12">
                <div class="info-item">
                  <q-icon name="phone" size="sm" class="q-mr-xs text-grey-6" />
                  <span class="text-caption text-grey-7">Teléfono:</span>
                  <div class="text-body2 text-weight-medium">
                    {{ agente.telefono || 'No registrado' }}
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- TIPO Y PAÍS -->
          <div class="info-section q-mb-md">
            <div class="row q-col-gutter-sm">
              <div class="col-6">
                <div class="info-item">
                  <q-icon name="category" size="sm" class="q-mr-xs text-grey-6" />
                  <span class="text-caption text-grey-7">Tipo:</span>
                  <div class="text-body2 text-weight-medium">
                    {{ formatTipo(agente.tipo) }}
                  </div>
                </div>
              </div>
              <div class="col-6">
                <div class="info-item">
                  <q-icon name="place" size="sm" class="q-mr-xs text-grey-6" />
                  <span class="text-caption text-grey-7">País:</span>
                  <div class="text-body2 text-weight-medium">
                    {{ formatPais(agente.pais) || 'No especificado' }}
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- REPRESENTANTE LEGAL -->
          <div class="info-section q-mb-md" v-if="agente.representante_nombre">
            <div class="text-caption text-grey-7 q-mb-xs">
              <q-icon name="person" size="sm" class="q-mr-xs" />
              Representante:
            </div>
            <div class="text-body2 text-weight-medium">
              {{ agente.representante_nombre }}
            </div>
            <div class="text-caption text-grey-6">
              {{ agente.representante_cargo }} • {{ agente.representante_tipo_documento }}: {{ agente.representante_numero_documento }}
            </div>
          </div>

          <!-- UBICACIÓN EN PERÚ (si aplica) -->
          <div class="info-section q-mb-md" v-if="agente.pais === 'PE' && agente.direccion">
            <div class="text-caption text-grey-7 q-mb-xs">
              <q-icon name="location_on" size="sm" class="q-mr-xs" />
              Ubicación:
            </div>
            <div class="text-body2">
              {{ agente.direccion }}
              <div v-if="agente.referencia" class="text-caption text-grey-6">
                {{ agente.referencia }}
              </div>
            </div>
          </div>

          <!-- CONTADORES DE ARCHIVOS -->
          <div class="counters-section q-mt-md">
            <div class="row items-center justify-between">
              <div class="col-auto">
                <q-badge
                  color="blue-1"
                  text-color="blue-9"
                  class="counter-badge"
                >
                  <q-icon name="image" size="xs" class="q-mr-xs" />
                  {{ agente.images?.length || 0 }} imágenes
                </q-badge>
              </div>
              <div class="col-auto">
                <q-badge
                  color="green-1"
                  text-color="green-9"
                  class="counter-badge"
                >
                  <q-icon name="attach_file" size="xs" class="q-mr-xs" />
                  {{ agente.files?.length || 0 }} archivos
                </q-badge>
              </div>
            </div>
          </div>

          <!-- FECHA DE REGISTRO -->
          <div class="card-metadata q-mt-md">
            <div class="row items-center">
              <div class="col">
                <div class="text-caption text-grey-6">
                  <q-icon name="calendar_today" size="xs" class="q-mr-xs" />
                  Registro: {{ formatFecha(agente.created_at) }}
                </div>
              </div>
            </div>
          </div>
        </q-card-section>

        <!-- ACCIONES -->
        <q-card-actions class="card-actions">
          <div class="row full-width">
            <div class="col">
              <!-- ACCIÓN DE ACTIVACIÓN/DESACTIVACIÓN -->
              <q-btn
                v-if="agente.estado === 'inactivo'"
                flat
                dense
                color="positive"
                icon="check_circle"
                label="Activar"
                @click="cambiarEstado(agente, 'activo')"
                class="full-width"
                size="sm"
              />
              <q-btn
                v-else-if="agente.estado === 'activo'"
                flat
                dense
                color="warning"
                icon="pause_circle"
                label="Desactivar"
                @click="cambiarEstado(agente, 'inactivo')"
                class="full-width"
                size="sm"
              />
              <q-btn
                v-else-if="agente.estado === 'pendiente'"
                flat
                dense
                color="info"
                icon="hourglass_empty"
                label="Revisar"
                @click="cambiarEstado(agente, 'activo')"
                class="full-width"
                size="sm"
              />
            </div>

            <div class="col-auto">
              <q-btn-group flat>
                <!-- VER DETALLES -->
                <q-btn
                  flat
                  round
                  dense
                  icon="visibility"
                  color="info"
                  @click="verAgente(agente)"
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
                  @click="editarAgente(agente)"
                >
                  <q-tooltip>Editar</q-tooltip>
                </q-btn>

                <!-- ARCHIVAR -->
                <q-btn
                  flat
                  round
                  dense
                  icon="archive"
                  color="grey"
                  @click="cambiarEstado(agente, 'archivado')"
                  v-if="agente.estado !== 'archivado'"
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
                  @click="confirmarEliminar(agente)"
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
          <q-icon name="business" size="xl" color="grey-4" class="q-mb-md" />
          <div class="text-h6 text-grey-7 q-mb-sm">
            No se encontraron agentes
          </div>
          <div class="text-body1 text-grey-6 q-mb-md">
            {{ cargando ? 'Cargando agentes...' : 'Intenta cambiar los filtros o crea un nuevo agente' }}
          </div>
          <q-btn
            v-if="!cargando"
            color="primary"
            icon="add"
            label="Crear primer agente"
            @click="nuevoAgente"
          />
        </q-card-section>
      </q-card>
    </div>

    <!-- PAGINACIÓN -->
    <div v-if="agentesFiltrados.length > 0 && pagination.totalPages > 1" class="pagination-section q-mt-lg">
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
            Mostrando {{ pagination.startItem }}-{{ pagination.endItem }} de {{ agentesFiltrados.length }} agentes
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

    <!-- DIÁLOGOS DE CONFIRMACIÓN -->
    <q-dialog v-model="dialogoEliminar" persistent>
      <q-card class="delete-dialog">
        <q-card-section class="row items-center">
          <q-avatar icon="warning" color="negative" text-color="white" />
          <span class="q-ml-sm text-h6">Eliminar Agente</span>
        </q-card-section>

        <q-card-section>
          <div class="text-body1">
            ¿Está seguro de eliminar el agente:
            <strong class="q-ml-xs">"{{ agenteSeleccionado?.nombre }}"</strong>?
          </div>
          <div class="text-caption text-grey-6 q-mt-sm">
            Esta acción no se puede deshacer y eliminará todas las imágenes y archivos adjuntos.
          </div>
        </q-card-section>

        <q-card-actions align="right">
          <q-btn flat label="Cancelar" color="grey" v-close-popup />
          <q-btn flat label="Eliminar" color="negative" @click="eliminarAgente" />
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
            ¿Desea {{ textoAccionEstado }} el agente:
            <strong class="q-ml-xs">"{{ agenteSeleccionado?.nombre }}"</strong>?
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

    <!-- MODAL DE VISTA PREVIA -->
    <q-dialog v-model="dialogoVistaPrevia" maximized>
      <div class="preview-overlay">
        <div class="preview-container">
          <div class="preview-header">
            <div class="header-content">
              <div class="header-left">
                <h2 class="text-h5 text-weight-medium q-my-none">
                  <q-icon name="business" class="q-mr-sm" />
                  Vista Previa del Agente AEO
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

          <div class="preview-content">
            <div class="content-wrapper">
              <!-- SIDEBAR -->
              <div class="sidebar">
                <q-card class="sidebar-card q-mb-md">
                  <q-card-section class="text-center">
                    <q-avatar
                      v-if="agenteVistaPrevia?.logo"
                      size="120px"
                      class="q-mb-md"
                    >
                      <q-img
                        :src="agenteVistaPrevia.logo"
                        :ratio="1"
                        class="preview-logo"
                      />
                    </q-avatar>
                    <q-avatar
                      v-else
                      size="120px"
                      color="primary"
                      text-color="white"
                      class="q-mb-md"
                    >
                      <q-icon name="business" size="xl" />
                    </q-avatar>

                    <div class="text-h5 text-weight-medium">
                      {{ agenteVistaPrevia?.nombre }}
                    </div>
                    <div class="text-subtitle1 text-grey-6 q-mt-xs">
                      {{ agenteVistaPrevia?.codigo }}
                    </div>

                    <div class="q-mt-md">
                      <q-badge :color="getColorEstado(agenteVistaPrevia?.estado)" class="q-mr-sm">
                        {{ formatEstado(agenteVistaPrevia?.estado) }}
                      </q-badge>
                      <q-badge v-if="agenteVistaPrevia?.destacado" color="amber" class="q-mr-sm">
                        <q-icon name="star" size="xs" class="q-mr-xs" />
                        Destacado
                      </q-badge>
                    </div>
                  </q-card-section>
                </q-card>

                <q-card class="sidebar-card q-mb-md">
                  <q-card-section class="card-header">
                    <div class="text-h6">
                      <q-icon name="contact_mail" class="q-mr-sm" />
                      Información de Contacto
                    </div>
                  </q-card-section>
                  <q-card-section>
                    <div class="contact-info">
                      <div class="contact-item q-mb-sm">
                        <q-icon name="email" size="sm" class="q-mr-sm text-grey-6" />
                        <div>
                          <div class="text-caption text-grey-7">Email</div>
                          <div class="text-body2">{{ agenteVistaPrevia?.email || 'No registrado' }}</div>
                        </div>
                      </div>
                      <div class="contact-item q-mb-sm">
                        <q-icon name="phone" size="sm" class="q-mr-sm text-grey-6" />
                        <div>
                          <div class="text-caption text-grey-7">Teléfono</div>
                          <div class="text-body2">{{ agenteVistaPrevia?.telefono || 'No registrado' }}</div>
                        </div>
                      </div>
                      <div class="contact-item">
                        <q-icon name="place" size="sm" class="q-mr-sm text-grey-6" />
                        <div>
                          <div class="text-caption text-grey-7">País</div>
                          <div class="text-body2">{{ formatPais(agenteVistaPrevia?.pais) || 'No especificado' }}</div>
                        </div>
                      </div>
                    </div>
                  </q-card-section>
                </q-card>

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
                        :color="agenteVistaPrevia?.estado === 'activo' ? 'warning' : 'positive'"
                        :icon="agenteVistaPrevia?.estado === 'activo' ? 'pause_circle' : 'check_circle'"
                        :label="agenteVistaPrevia?.estado === 'activo' ? 'Desactivar' : 'Activar'"
                        @click="cambiarEstadoDesdeVistaPrevia"
                        class="full-width"
                      />
                    </div>
                  </q-card-section>
                </q-card>
              </div>

              <!-- CONTENIDO PRINCIPAL -->
              <div class="main-content">
                <!-- DESCRIPCIÓN -->
                <q-card v-if="agenteVistaPrevia?.descripcion" class="content-card q-mb-md">
                  <q-card-section class="card-header">
                    <div class="text-h6">
                      <q-icon name="description" class="q-mr-sm" />
                      Descripción
                    </div>
                  </q-card-section>
                  <q-card-section>
                    <div class="descripcion-content">
                      {{ agenteVistaPrevia.descripcion }}
                    </div>
                  </q-card-section>
                </q-card>

                <!-- REPRESENTANTE LEGAL -->
                <q-card v-if="agenteVistaPrevia?.representante_nombre" class="content-card q-mb-md">
                  <q-card-section class="card-header">
                    <div class="text-h6">
                      <q-icon name="person" class="q-mr-sm" />
                      Representante Legal
                    </div>
                  </q-card-section>
                  <q-card-section>
                    <div class="row q-col-gutter-md">
                      <div class="col-12 col-md-8">
                        <div class="info-item">
                          <div class="text-caption text-grey-7">Nombre completo</div>
                          <div class="text-body2">{{ agenteVistaPrevia?.representante_nombre }}</div>
                        </div>
                      </div>
                      <div class="col-12 col-md-4">
                        <div class="info-item">
                          <div class="text-caption text-grey-7">Cargo</div>
                          <div class="text-body2">{{ agenteVistaPrevia?.representante_cargo }}</div>
                        </div>
                      </div>
                      <div class="col-12 col-md-4">
                        <div class="info-item">
                          <div class="text-caption text-grey-7">Tipo de documento</div>
                          <div class="text-body2">{{ formatTipoDocumento(agenteVistaPrevia?.representante_tipo_documento) }}</div>
                        </div>
                      </div>
                      <div class="col-12 col-md-4">
                        <div class="info-item">
                          <div class="text-caption text-grey-7">Número de documento</div>
                          <div class="text-body2">{{ agenteVistaPrevia?.representante_numero_documento }}</div>
                        </div>
                      </div>
                      <div class="col-12 col-md-4">
                        <div class="info-item">
                          <div class="text-caption text-grey-7">Nacionalidad</div>
                          <div class="text-body2">{{ agenteVistaPrevia?.representante_nacionalidad }}</div>
                        </div>
                      </div>
                    </div>
                  </q-card-section>
                </q-card>

                <!-- IMÁGENES ADJUNTAS -->
                <q-card v-if="agenteVistaPrevia?.images && agenteVistaPrevia.images.length > 0" class="content-card q-mb-md">
                  <q-card-section class="card-header">
                    <div class="text-h6">
                      <q-icon name="image" class="q-mr-sm" />
                      Imágenes Adjuntas
                      <q-badge color="primary" class="q-ml-sm">
                        {{ agenteVistaPrevia.images.length }}
                      </q-badge>
                    </div>
                  </q-card-section>
                  <q-card-section>
                    <div class="images-grid">
                      <q-img
                        v-for="(image, index) in agenteVistaPrevia.images"
                        :key="index"
                        :src="image.url"
                        :ratio="16/9"
                        class="image-thumbnail cursor-pointer"
                        @click="verImagenAmpliada(image.url)"
                      >
                        <div class="image-overlay absolute-full flex flex-center">
                          <q-icon name="zoom_in" size="lg" color="white" />
                        </div>
                      </q-img>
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
                  ID: {{ agenteVistaPrevia?.id }} • Última actualización: {{ formatFecha(agenteVistaPrevia?.updated_at) }}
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

    <!-- MODAL DE IMAGEN AMPLIADA -->
    <q-dialog v-model="dialogoImagenAmpliada">
      <q-card class="image-modal">
        <q-card-section class="q-pa-none">
          <q-img
            :src="imagenAmpliadaUrl"
            :ratio="16/9"
            class="modal-image"
          />
        </q-card-section>
        <q-card-actions align="right">
          <q-btn flat label="Cerrar" color="grey" v-close-popup />
          <q-btn flat label="Descargar" color="primary" @click="descargarImagen" />
        </q-card-actions>
      </q-card>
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
const agentes = ref([])
const agenteSeleccionado = ref(null)
const agenteVistaPrevia = ref(null)
const nuevoEstado = ref('')

// DIÁLOGOS
const dialogoEliminar = ref(false)
const dialogoCambioEstado = ref(false)
const dialogoVistaPrevia = ref(false)
const dialogoImagenAmpliada = ref(false)
const filtrosAvanzados = ref(false)
const imagenAmpliadaUrl = ref('')

// FILTROS
const filtros = ref({
  busqueda: '',
  estado: '',
  tipo: '',
  orden: '',
  fechaDesde: '',
  fechaHasta: '',
  codigo: '',
  pais: ''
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
  { label: 'Activo', value: 'activo' },
  { label: 'Inactivo', value: 'inactivo' },
  { label: 'Pendiente', value: 'pendiente' },
  { label: 'Archivado', value: 'archivado' }
]

const opcionesTipo = [
  { label: 'Todos', value: '' },
  { label: 'Importador', value: 'importador' },
  { label: 'Exportador', value: 'exportador' },
  { label: 'Agente Aduanal', value: 'aduanal' },
  { label: 'Transportista', value: 'transportista' },
  { label: 'Almacenista', value: 'almacenista' },
  { label: 'Operador Logístico', value: 'operador_logistico' },
  { label: 'Agente de Carga', value: 'agente_carga' }
]

const opcionesOrden = [
  { label: 'Más recientes', value: 'recientes' },
  { label: 'Más antiguos', value: 'antiguos' },
  { label: 'A-Z Nombre', value: 'nombre_asc' },
  { label: 'Z-A Nombre', value: 'nombre_desc' }
]

const opcionesPais = [
  { label: 'Todos', value: '' },
  { label: 'Perú', value: 'PE' },
  { label: 'México', value: 'MX' },
  { label: 'Estados Unidos', value: 'US' },
  { label: 'Canadá', value: 'CA' },
  { label: 'España', value: 'ES' },
  { label: 'Colombia', value: 'CO' },
  { label: 'Chile', value: 'CL' }
]

// DATOS DE UBIGEO
// const datosUbigeo = {
//   departamentos: [
//     { label: 'Amazonas', value: '01' },
//     { label: 'Áncash', value: '02' },
//     { label: 'Apurímac', value: '03' },
//     { label: 'Arequipa', value: '04' },
//     { label: 'Ayacucho', value: '05' },
//     { label: 'Cajamarca', value: '06' },
//     { label: 'Callao', value: '07' },
//     { label: 'Cusco', value: '08' },
//     { label: 'Huancavelica', value: '09' },
//     { label: 'Huánuco', value: '10' },
//     { label: 'Ica', value: '11' },
//     { label: 'Junín', value: '12' },
//     { label: 'La Libertad', value: '13' },
//     { label: 'Lambayeque', value: '14' },
//     { label: 'Lima', value: '15' },
//     { label: 'Loreto', value: '16' },
//     { label: 'Madre de Dios', value: '17' },
//     { label: 'Moquegua', value: '18' },
//     { label: 'Pasco', value: '19' },
//     { label: 'Piura', value: '20' },
//     { label: 'Puno', value: '21' },
//     { label: 'San Martín', value: '22' },
//     { label: 'Tacna', value: '23' },
//     { label: 'Tumbes', value: '24' },
//     { label: 'Ucayali', value: '25' }
//   ],
//   provincias: {
//     '15': [
//       { label: 'Lima', value: '01' },
//       { label: 'Barranca', value: '02' },
//       { label: 'Cajatambo', value: '03' },
//       { label: 'Canta', value: '04' },
//       { label: 'Cañete', value: '05' },
//       { label: 'Huaral', value: '06' },
//       { label: 'Huarochirí', value: '07' },
//       { label: 'Huaura', value: '08' },
//       { label: 'Oyón', value: '09' },
//       { label: 'Yauyos', value: '10' }
//     ]
//   },
//   distritos: {
//     '1501': [
//       { label: 'Cercado de Lima', value: '01' },
//       { label: 'Ancón', value: '02' },
//       { label: 'Ate', value: '03' },
//       { label: 'Barranco', value: '04' },
//       { label: 'Breña', value: '05' },
//       { label: 'Carabayllo', value: '06' },
//       { label: 'Chaclacayo', value: '07' },
//       { label: 'Chorrillos', value: '08' },
//       { label: 'Cieneguilla', value: '09' },
//       { label: 'Comas', value: '10' },
//       { label: 'El Agustino', value: '11' },
//       { label: 'Independencia', value: '12' },
//       { label: 'Jesús María', value: '13' },
//       { label: 'La Molina', value: '14' },
//       { label: 'La Victoria', value: '15' },
//       { label: 'Lince', value: '16' },
//       { label: 'Los Olivos', value: '17' },
//       { label: 'Lurigancho', value: '18' },
//       { label: 'Lurín', value: '19' },
//       { label: 'Magdalena del Mar', value: '20' },
//       { label: 'Miraflores', value: '21' },
//       { label: 'Pachacamac', value: '22' },
//       { label: 'Pucusana', value: '23' },
//       { label: 'Pueblo Libre', value: '24' },
//       { label: 'Puente Piedra', value: '25' },
//       { label: 'Punta Hermosa', value: '26' },
//       { label: 'Punta Negra', value: '27' },
//       { label: 'Rímac', value: '28' },
//       { label: 'San Bartolo', value: '29' },
//       { label: 'San Borja', value: '30' },
//       { label: 'San Isidro', value: '31' },
//       { label: 'San Juan de Lurigancho', value: '32' },
//       { label: 'San Juan de Miraflores', value: '33' },
//       { label: 'San Luis', value: '34' },
//       { label: 'San Martín de Porres', value: '35' },
//       { label: 'San Miguel', value: '36' },
//       { label: 'Santa Anita', value: '37' },
//       { label: 'Santa María del Mar', value: '38' },
//       { label: 'Santa Rosa', value: '39' },
//       { label: 'Santiago de Surco', value: '40' },
//       { label: 'Surquillo', value: '41' },
//       { label: 'Villa El Salvador', value: '42' },
//       { label: 'Villa María del Triunfo', value: '43' }
//     ]
//   }
// }

// DATOS DE EJEMPLO
const datosEjemplo = [
  {
    id: 1,
    nombre: 'Importaciones del Norte S.A.',
    codigo: 'AEO-IMP-001',
    email: 'contacto@importacionesnorte.com',
    telefono: '+51 1 1234 5678',
    tipo: 'importador',
    pais: 'PE',
    estado: 'activo',
    destacado: true,
    descripcion: 'Empresa líder en importación de maquinaria industrial con más de 10 años de experiencia en el mercado peruano.',

    departamento: '15',
    provincia: '01',
    distrito: '21',
    direccion: 'Av. Javier Prado Este 1234, Oficina 501',
    referencia: 'Frente al Centro Comercial Jockey Plaza',

    representante_nombre: 'Juan Carlos Pérez Rodríguez',
    representante_tipo_documento: 'DNI',
    representante_numero_documento: '12345678',
    representante_cargo: 'Gerente General',
    representante_email: 'jperez@importacionesnorte.com',
    representante_telefono: '+51 987 654 321',
    representante_fecha_nacimiento: '1980-05-15',
    representante_nacionalidad: 'Peruana',
    representante_estado_civil: 'casado',

    logo: 'https://via.placeholder.com/200',
    images: [
      { id: 1, url: 'https://via.placeholder.com/400x300', tipo_archivo: 'image/jpeg' },
      { id: 2, url: 'https://via.placeholder.com/400x300', tipo_archivo: 'image/jpeg' }
    ],
    files: [
      {
        id: 1,
        nombre_archivo: 'certificado_aeo.pdf',
        tipo_archivo: 'application/pdf',
        tamanio_archivo: 2456789
      }
    ],
    created_at: '2024-01-15',
    updated_at: '2024-12-01'
  },
  {
    id: 2,
    nombre: 'Exportaciones del Pacífico',
    codigo: 'AEO-EXP-002',
    email: 'ventas@exportacionespacifico.com',
    telefono: '+51 1 9876 5432',
    tipo: 'exportador',
    pais: 'PE',
    estado: 'pendiente',
    destacado: false,
    descripcion: 'Especializados en exportación de productos agrícolas peruanos.',

    departamento: '15',
    provincia: '01',
    distrito: '31',
    direccion: 'Av. Juan de Aliaga 123, Magdalena del Mar',
    referencia: 'Cerca de la Universidad del Pacífico',

    representante_nombre: 'María Elena Gutiérrez López',
    representante_tipo_documento: 'DNI',
    representante_numero_documento: '87654321',
    representante_cargo: 'Directora de Exportaciones',
    representante_email: 'mgutierrez@exportacionespacifico.com',
    representante_telefono: '+51 987 123 456',
    representante_fecha_nacimiento: '1975-08-22',
    representante_nacionalidad: 'Peruana',
    representante_estado_civil: 'casado',

    logo: null,
    images: [],
    files: [],
    created_at: '2024-02-20',
    updated_at: '2024-11-15'
  },
  {
    id: 3,
    nombre: 'Aduanas Central S.A. de C.V.',
    codigo: 'AEO-ADU-003',
    email: 'info@aduanascentral.com',
    telefono: '+52 33 4567 8901',
    tipo: 'aduanal',
    pais: 'MX',
    estado: 'inactivo',
    destacado: false,
    descripcion: 'Agente aduanal con más de 20 años de experiencia en comercio internacional.',

    direccion: 'Av. Hidalgo 456, Centro, Guadalajara',

    representante_nombre: 'Carlos Ramírez Méndez',
    representante_tipo_documento: 'PASAPORTE',
    representante_numero_documento: 'MX123456',
    representante_cargo: 'Gerente General',
    representante_email: 'cramirez@aduanascentral.com',
    representante_telefono: '+52 33 1234 5678',
    representante_fecha_nacimiento: '1970-03-10',
    representante_nacionalidad: 'Mexicana',
    representante_estado_civil: 'divorciado',

    logo: 'https://via.placeholder.com/200',
    images: [],
    files: [],
    created_at: '2023-11-10',
    updated_at: '2024-10-05'
  }
]

// COMPUTED
const agentesFiltrados = computed(() => {
  let filtered = [...agentes.value]

  // Filtro de búsqueda
  if (filtros.value.busqueda) {
    const search = filtros.value.busqueda.toLowerCase()
    filtered = filtered.filter(agente =>
      agente.nombre.toLowerCase().includes(search) ||
      agente.codigo.toLowerCase().includes(search) ||
      (agente.email && agente.email.toLowerCase().includes(search)) ||
      (agente.telefono && agente.telefono.toLowerCase().includes(search)) ||
      (agente.representante_nombre && agente.representante_nombre.toLowerCase().includes(search)) ||
      (agente.representante_numero_documento && agente.representante_numero_documento.toLowerCase().includes(search))
    )
  }

  // Filtro por estado
  if (filtros.value.estado) {
    filtered = filtered.filter(agente => agente.estado === filtros.value.estado)
  }

  // Filtro por tipo
  if (filtros.value.tipo) {
    filtered = filtered.filter(agente => agente.tipo === filtros.value.tipo)
  }

  // Filtro por país
  if (filtros.value.pais) {
    filtered = filtered.filter(agente => agente.pais === filtros.value.pais)
  }

  // Filtro por código
  if (filtros.value.codigo) {
    filtered = filtered.filter(agente =>
      agente.codigo.toLowerCase().includes(filtros.value.codigo.toLowerCase())
    )
  }

  // Filtro por fechas
  if (filtros.value.fechaDesde) {
    filtered = filtered.filter(agente =>
      new Date(agente.created_at) >= new Date(filtros.value.fechaDesde)
    )
  }

  if (filtros.value.fechaHasta) {
    filtered = filtered.filter(agente =>
      new Date(agente.created_at) <= new Date(filtros.value.fechaHasta + 'T23:59:59')
    )
  }

  // Ordenar
  switch (filtros.value.orden) {
    case 'recientes':
      filtered.sort((a, b) => new Date(b.created_at) - new Date(a.created_at))
      break
    case 'antiguos':
      filtered.sort((a, b) => new Date(a.created_at) - new Date(b.created_at))
      break
    case 'nombre_asc':
      filtered.sort((a, b) => a.nombre.localeCompare(b.nombre))
      break
    case 'nombre_desc':
      filtered.sort((a, b) => b.nombre.localeCompare(a.nombre))
      break
    default:
      filtered.sort((a, b) => new Date(b.created_at) - new Date(a.created_at))
  }

  return filtered
})

const agentesPaginados = computed(() => {
  const start = (pagination.value.currentPage - 1) * pagination.value.itemsPerPage
  const end = start + pagination.value.itemsPerPage
  return agentesFiltrados.value.slice(start, end)
})

const stats = computed(() => {
  const total = agentes.value.length
  const activos = agentes.value.filter(a => a.estado === 'activo').length
  const pendientes = agentes.value.filter(a => a.estado === 'pendiente').length
  const inactivos = agentes.value.filter(a => a.estado === 'inactivo').length

  return { total, activos, pendientes, inactivos }
})

const tituloCambioEstado = computed(() => {
  const map = {
    'activo': 'Activar Agente',
    'inactivo': 'Desactivar Agente',
    'pendiente': 'Marcar como Pendiente',
    'archivado': 'Archivar Agente'
  }
  return map[nuevoEstado.value] || 'Cambiar Estado'
})

const textoAccionEstado = computed(() => {
  const map = {
    'activo': 'Activar',
    'inactivo': 'Desactivar',
    'pendiente': 'Marcar Pendiente',
    'archivado': 'Archivar'
  }
  return map[nuevoEstado.value] || 'Cambiar'
})

const descripcionCambioEstado = computed(() => {
  const map = {
    'activo': 'El agente estará disponible para todas las operaciones.',
    'inactivo': 'El agente no podrá realizar operaciones nuevas.',
    'pendiente': 'El agente requerirá revisión antes de activarse.',
    'archivado': 'El agente será movido al historial.'
  }
  return map[nuevoEstado.value] || ''
})

const iconoEstado = computed(() => {
  const map = {
    'activo': 'check_circle',
    'inactivo': 'pause_circle',
    'pendiente': 'hourglass_empty',
    'archivado': 'archive'
  }
  return map[nuevoEstado.value] || 'flag'
})

const colorEstado = computed(() => {
  const map = {
    'activo': 'positive',
    'inactivo': 'negative',
    'pendiente': 'orange',
    'archivado': 'grey'
  }
  return map[nuevoEstado.value] || 'primary'
})

// MÉTODOS DE UTILIDAD
const formatEstado = (estado) => {
  const map = {
    'activo': 'Activo',
    'inactivo': 'Inactivo',
    'pendiente': 'Pendiente',
    'archivado': 'Archivado'
  }
  return map[estado] || estado
}

const formatTipo = (tipo) => {
  const map = {
    'importador': 'Importador',
    'exportador': 'Exportador',
    'aduanal': 'Agente Aduanal',
    'transportista': 'Transportista',
    'almacenista': 'Almacenista',
    'operador_logistico': 'Operador Logístico',
    'agente_carga': 'Agente de Carga'
  }
  return map[tipo] || tipo
}

const formatPais = (codigo) => {
  const pais = opcionesPais.find(p => p.value === codigo)
  return pais ? pais.label : codigo
}

const formatFecha = (fecha) => {
  if (!fecha) return 'Sin fecha'
  const date = new Date(fecha)
  return date.toLocaleDateString('es-ES', {
    year: 'numeric',
    month: 'long',
    day: 'numeric'
  })
}

// const formatBytes = (bytes, decimals = 2) => {
//   if (!bytes || bytes === 0) return '0 Bytes'
//   const k = 1024
//   const dm = decimals < 0 ? 0 : decimals
//   const sizes = ['Bytes', 'KB', 'MB', 'GB']
//   const i = Math.floor(Math.log(bytes) / Math.log(k))
//   return parseFloat((bytes / Math.pow(k, i)).toFixed(dm)) + ' ' + sizes[i]
// }

// const getFileIcon = (mimeType) => {
//   if (!mimeType) return 'insert_drive_file'
//   if (mimeType.includes('pdf')) return 'picture_as_pdf'
//   if (mimeType.includes('word') || mimeType.includes('doc')) return 'description'
//   if (mimeType.includes('excel') || mimeType.includes('sheet')) return 'table_chart'
//   if (mimeType.includes('image')) return 'image'
//   if (mimeType.includes('text')) return 'text_snippet'
//   return 'insert_drive_file'
// }

// const getFileColor = (mimeType) => {
//   if (!mimeType) return 'grey'
//   if (mimeType.includes('pdf')) return 'negative'
//   if (mimeType.includes('word') || mimeType.includes('doc')) return 'primary'
//   if (mimeType.includes('excel') || mimeType.includes('sheet')) return 'positive'
//   if (mimeType.includes('image')) return 'warning'
//   return 'grey'
// }

// const getFileType = (mimeType) => {
//   if (!mimeType) return 'Archivo'
//   if (mimeType.includes('pdf')) return 'PDF'
//   if (mimeType.includes('word') || mimeType.includes('doc')) return 'Documento'
//   if (mimeType.includes('excel') || mimeType.includes('sheet')) return 'Hoja de cálculo'
//   if (mimeType.includes('image')) return 'Imagen'
//   if (mimeType.includes('text')) return 'Texto'
//   return 'Archivo'
// }

const getColorEstado = (estado) => {
  const map = {
    'activo': 'positive',
    'inactivo': 'negative',
    'pendiente': 'orange',
    'archivado': 'grey'
  }
  return map[estado] || 'grey'
}

const formatTipoDocumento = (tipo) => {
  const map = {
    'DNI': 'DNI',
    'CE': 'Carnet de Extranjería',
    'PASAPORTE': 'Pasaporte',
    'RUC': 'RUC'
  }
  return map[tipo] || tipo
}

// const formatEstadoCivil = (estado) => {
//   const map = {
//     'soltero': 'Soltero(a)',
//     'casado': 'Casado(a)',
//     'divorciado': 'Divorciado(a)',
//     'viudo': 'Viudo(a)',
//     'conviviente': 'Conviviente'
//   }
//   return map[estado] || estado
// }

// const getDepartamentoNombre = (codigo) => {
//   if (!codigo) return 'No especificado'
//   const depto = datosUbigeo.departamentos.find(d => d.value === codigo)
//   return depto ? depto.label : codigo
// }

// const getProvinciaNombre = (departamentoCodigo, provinciaCodigo) => {
//   if (!departamentoCodigo || !provinciaCodigo) return 'No especificado'
//   const provincias = datosUbigeo.provincias[departamentoCodigo] || []
//   const provincia = provincias.find(p => p.value === provinciaCodigo)
//   return provincia ? provincia.label : provinciaCodigo
// }

// const getDistritoNombre = (departamentoCodigo, provinciaCodigo, distritoCodigo) => {
//   if (!departamentoCodigo || !provinciaCodigo || !distritoCodigo) return 'No especificado'
//   const distritos = datosUbigeo.distritos[departamentoCodigo + provinciaCodigo] || []
//   const distrito = distritos.find(d => d.value === distritoCodigo)
//   return distrito ? distrito.label : distritoCodigo
// }

// MÉTODOS PRINCIPALES
const cargarAgentes = async () => {
  cargando.value = true

  try {
    // Simular carga de datos
    await new Promise(resolve => setTimeout(resolve, 800))

    // Usar datos de ejemplo
    agentes.value = [...datosEjemplo]

    // Actualizar paginación
    actualizarPaginacion()

  } catch {
    $q.notify({
      type: 'negative',
      message: 'Error al cargar los agentes',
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
    tipo: '',
    orden: '',
    fechaDesde: '',
    fechaHasta: '',
    codigo: '',
    pais: ''
  }
  pagination.value.currentPage = 1
  actualizarPaginacion()
}

const actualizarPaginacion = () => {
  const totalItems = agentesFiltrados.value.length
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

// NAVEGACIÓN
const nuevoAgente = () => {
  router.push('/dashboard/aeo/nuevo')
}

const editarAgente = (agente) => {
  router.push(`/dashboard/aeo/${agente.id}/editar`)
}

const editarDesdeVistaPrevia = () => {
  if (agenteVistaPrevia.value) {
    editarAgente(agenteVistaPrevia.value)
    dialogoVistaPrevia.value = false
  }
}

const verAgente = (agente) => {
  agenteVistaPrevia.value = agente
  dialogoVistaPrevia.value = true
}

// FUNCIONES PARA ACTUALIZAR DATOS
const actualizarAgenteEnLista = (agenteActualizado) => {
  const index = agentes.value.findIndex(a => a.id === agenteActualizado.id)
  if (index !== -1) {
    agentes.value[index] = {
      ...agentes.value[index],
      ...agenteActualizado,
      updated_at: new Date().toISOString().split('T')[0]
    }

    // Actualizar vista previa si está abierta
    if (agenteVistaPrevia.value && agenteVistaPrevia.value.id === agenteActualizado.id) {
      agenteVistaPrevia.value = { ...agentes.value[index] }
    }

    $q.notify({
      type: 'positive',
      message: 'Agente actualizado exitosamente',
      position: 'top'
    })

    actualizarPaginacion()
  }
}

const agregarNuevoAgenteALista = (nuevoAgente) => {
  // Generar nuevo ID
  const maxId = agentes.value.length > 0
    ? Math.max(...agentes.value.map(a => a.id))
    : 0

  const agenteConId = {
    ...nuevoAgente,
    id: maxId + 1,
    created_at: new Date().toISOString().split('T')[0],
    updated_at: new Date().toISOString().split('T')[0]
  }

  agentes.value.unshift(agenteConId)

  $q.notify({
    type: 'positive',
    message: 'Agente creado exitosamente',
    position: 'top'
  })

  actualizarPaginacion()
}

// MANEJO DE ESTADOS Y ELIMINACIÓN
const cambiarEstado = (agente, estado) => {
  agenteSeleccionado.value = agente
  nuevoEstado.value = estado
  dialogoCambioEstado.value = true
}

const cambiarEstadoDesdeVistaPrevia = () => {
  if (agenteVistaPrevia.value) {
    const nuevoEstado = agenteVistaPrevia.value.estado === 'activo' ? 'inactivo' : 'activo'
    cambiarEstado(agenteVistaPrevia.value, nuevoEstado)
    dialogoVistaPrevia.value = false
  }
}

const procesarCambioEstado = async () => {
  try {
    const index = agentes.value.findIndex(a => a.id === agenteSeleccionado.value.id)
    if (index !== -1) {
      agentes.value[index].estado = nuevoEstado.value

      // Actualizar vista previa si está abierta
      if (agenteVistaPrevia.value && agenteVistaPrevia.value.id === agenteSeleccionado.value.id) {
        agenteVistaPrevia.value.estado = nuevoEstado.value
      }

      $q.notify({
        type: 'positive',
        message: `Agente ${textoAccionEstado.value.toLowerCase()} exitosamente`,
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
    agenteSeleccionado.value = null
    nuevoEstado.value = ''
  }
}

const confirmarEliminar = (agente) => {
  agenteSeleccionado.value = agente
  dialogoEliminar.value = true
}

const eliminarAgente = async () => {
  try {
    const index = agentes.value.findIndex(a => a.id === agenteSeleccionado.value.id)
    if (index !== -1) {
      agentes.value.splice(index, 1)

      $q.notify({
        type: 'positive',
        message: 'Agente eliminado exitosamente',
        position: 'top'
      })

      actualizarPaginacion()
    }
  } catch {
    $q.notify({
      type: 'negative',
      message: 'Error al eliminar el agente',
      position: 'top'
    })
  } finally {
    dialogoEliminar.value = false
    agenteSeleccionado.value = null
  }
}

const verImagenAmpliada = (url) => {
  imagenAmpliadaUrl.value = url
  dialogoImagenAmpliada.value = true
}

// const verDocumento = (documento) => {
//   $q.notify({
//     type: 'info',
//     message: `Vista previa de ${documento.nombre_archivo}`,
//     position: 'top'
//   })
// }

// const descargarArchivo = (archivo) => {
//   $q.notify({
//     type: 'info',
//     message: `Descargando ${archivo.nombre_archivo}...`,
//     position: 'top'
//   })
// }

const descargarImagen = () => {
  $q.notify({
    type: 'info',
    message: 'Descargando imagen...',
    position: 'top'
  })
}

// ESCUCHAR EVENTOS DEL FORMULARIO
const manejarEventoAgenteActualizado = (event) => {
  actualizarAgenteEnLista(event.detail)
}

const manejarEventoAgenteCreado = (event) => {
  agregarNuevoAgenteALista(event.detail)
}

// WATCHERS
watch(agentesFiltrados, () => {
  actualizarPaginacion()
})

// INICIALIZACIÓN
onMounted(() => {
  cargarAgentes()

  // Escuchar eventos del formulario
  window.addEventListener('agente-actualizado', manejarEventoAgenteActualizado)
  window.addEventListener('agente-creado', manejarEventoAgenteCreado)
})

// LIMPIAR EVENT LISTENERS
import { onUnmounted } from 'vue'
onUnmounted(() => {
  window.removeEventListener('agente-actualizado', manejarEventoAgenteActualizado)
  window.removeEventListener('agente-creado', manejarEventoAgenteCreado)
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

/* AGENTE CARD */
.agente-card {
  border-radius: 12px;
  border: 1px solid #e0e0e0;
  overflow: hidden;
  transition: all 0.3s ease;
  position: relative;
  display: flex;
  flex-direction: column;
  height: 100%;
}

.agente-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
  border-color: #2196f3;
}

.destacado-card {
  border-left: 4px solid #ff9800;
}

.inactivo-card {
  opacity: 0.8;
  filter: grayscale(20%);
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

.status-activo {
  background-color: #e8f5e9;
  color: #2e7d32;
}

.status-inactivo {
  background-color: #ffebee;
  color: #c62828;
}

.status-pendiente {
  background-color: #fff3e0;
  color: #ef6c00;
}

.status-archivado {
  background-color: #f5f5f5;
  color: #616161;
}

/* LOGO SECTION */
.card-logo-section {
  padding: 24px 24px 16px;
  background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
}

.logo-container {
  display: flex;
  align-items: center;
  gap: 16px;
}

.logo-avatar, .logo-avatar-placeholder {
  border: 3px solid white;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.logo-img {
  border-radius: 50%;
}

.logo-info {
  flex: 1;
}

/* CARD CONTENT */
.card-content {
  flex: 1;
  padding: 20px;
}

.info-section {
  border-bottom: 1px solid #f0f0f0;
  padding-bottom: 16px;
}

.info-item {
  display: flex;
  flex-direction: column;
  gap: 4px;
}

.counters-section {
  padding-top: 16px;
  border-top: 1px solid #f0f0f0;
}

.counter-badge {
  padding: 6px 12px;
  border-radius: 20px;
  font-weight: 600;
}

.card-metadata {
  border-top: 1px solid #f0f0f0;
  padding-top: 12px;
  margin-top: 12px;
}

/* CARD ACTIONS */
.card-actions {
  padding: 16px 20px;
  border-top: 1px solid #f0e0e0;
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

/* MODAL DE VISTA PREVIA */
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

/* CONTENT WRAPPER */
.content-wrapper {
  display: grid;
  grid-template-columns: 300px 1fr;
  gap: 24px;
  max-width: 1200px;
  margin: 0 auto;
  padding: 24px;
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

.contact-info {
  display: flex;
  flex-direction: column;
  gap: 12px;
}

.contact-item {
  display: flex;
  align-items: flex-start;
  gap: 12px;
}

.metadata-list {
  display: flex;
  flex-direction: column;
  gap: 16px;
}

.metadata-item {
  display: flex;
  justify-content: space-between;
  align-items: center;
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

/* IMÁGENES GRID */
.images-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
  gap: 16px;
}

.image-thumbnail {
  border-radius: 8px;
  overflow: hidden;
  transition: transform 0.3s ease;
}

.image-thumbnail:hover {
  transform: scale(1.05);
}

.image-overlay {
  background: rgba(0, 0, 0, 0.3);
  opacity: 0;
  transition: opacity 0.3s ease;
}

.image-thumbnail:hover .image-overlay {
  opacity: 1;
}

/* FILES LIST */
.files-list {
  display: flex;
  flex-direction: column;
  gap: 12px;
}

.file-card {
  border-radius: 8px;
  transition: all 0.3s ease;
}

.file-card:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
  border-color: #2196f3;
}

.descripcion-content {
  line-height: 1.8;
  font-size: 1.1rem;
  color: #333;
  white-space: pre-line;
}

.empty-content {
  text-align: center;
  padding: 48px 24px;
  background: white;
  border-radius: 12px;
  border: 2px dashed #e0e0e0;
}

/* IMAGE MODAL */
.image-modal {
  max-width: 90vw;
  max-height: 90vh;
}

.modal-image {
  max-height: 70vh;
  object-fit: contain;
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
    padding: 16px;
    gap: 16px;
  }

  .preview-footer .footer-content {
    flex-direction: column;
    gap: 16px;
    align-items: stretch;
  }

  .images-grid {
    grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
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
