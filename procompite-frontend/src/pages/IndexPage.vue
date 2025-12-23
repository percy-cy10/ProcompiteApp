<template>
  <q-layout view="lHh Lpr lFf">
    <!-- HEADER -->
    <q-header elevated class="bg-white text-primary shadow-1 sticky-header">
      <q-toolbar class="q-px-lg">
        <!-- Logo y nombre -->
        <div class="row items-center no-wrap">
          <q-btn
            flat
            round
            dense
            icon="menu"
            @click="leftDrawerOpen = !leftDrawerOpen"
            class="q-mr-sm"
            v-if="$q.screen.lt.md"
          />

          <q-img
            src="https://procompite.produce.gob.pe/wp-content/uploads/2025/02/logo_procompie_encabezado2.jpg"
            alt="Logo ProCompite"
            style="height: 40px; width: 180px; object-fit: contain"
            class="q-mr-md"
            loading="lazy"
          />
        </div>

        <q-space />

        <!-- Menú principal - Desktop -->
        <div class="row items-center q-gutter-sm" v-if="$q.screen.gt.sm">
          <q-btn
            flat
            color="primary"
            label="Inicio"
            @click="goToHome"
            :class="{ 'text-weight-bold': activeSection === 'home' }"
            no-wrap
          />
          <q-btn
            flat
            color="primary"
            label="Comunicados"
            @click="scrollToSection('comunicados')"
            :class="{ 'text-weight-bold': activeSection === 'comunicados' }"
            no-wrap
          />
          <q-btn
            flat
            color="primary"
            label="Agentes Económicos"
            @click="scrollToSection('agentes-economicos')"
            :class="{ 'text-weight-bold': activeSection === 'agentes-economicos' }"
            no-wrap
          />
          <q-btn
            flat
            color="primary"
            label="Contacto"
            @click="scrollToSection('contacto')"
            :class="{ 'text-weight-bold': activeSection === 'contacto' }"
            no-wrap
          />
        </div>

        <q-space />

        <!-- Acciones de usuario -->
        <div class="row items-center q-gutter-xs">
          <q-btn
            flat
            color="primary"
            icon="login"
            label="Ingresar"
            to="/login"
            class="q-ml-sm"
          />
        </div>
      </q-toolbar>
    </q-header>

    <!-- DRAWER -->
    <q-drawer
      v-model="leftDrawerOpen"
      side="left"
      bordered
      overlay
      :width="300"
    >
      <q-scroll-area class="fit">
        <!-- Header del drawer -->
        <div class="bg-primary text-white q-pa-md">
          <div class="text-h6">Menú Principal</div>
          <div class="text-caption">Sistema PROCOMPITE</div>
        </div>

        <q-list padding class="q-mt-sm">
          <!-- Inicio -->
          <q-item
            clickable
            v-ripple
            @click="goToHome"
            :active="activeSection === 'home'"
            active-class="bg-primary text-white"
          >
            <q-item-section avatar>
              <q-icon name="home" />
            </q-item-section>
            <q-item-section>
              <q-item-label>Inicio</q-item-label>
            </q-item-section>
          </q-item>

          <q-separator />

          <!-- Comunicados -->
          <q-item
            clickable
            v-ripple
            @click="scrollToSection('comunicados')"
            :active="activeSection === 'comunicados'"
            active-class="bg-primary text-white"
          >
            <q-item-section avatar>
              <q-icon name="announcement" />
            </q-item-section>
            <q-item-section>
              <q-item-label>Comunicados Oficiales</q-item-label>
              <q-item-label caption v-if="stats.comunicados > 0">
                {{ stats.comunicados }} disponibles
              </q-item-label>
            </q-item-section>
          </q-item>

          <!-- Agentes Económicos -->
          <q-item
            clickable
            v-ripple
            @click="scrollToSection('agentes-economicos')"
            :active="activeSection === 'agentes-economicos'"
            active-class="bg-primary text-white"
          >
            <q-item-section avatar>
              <q-icon name="business" />
            </q-item-section>
            <q-item-section>
              <q-item-label>Agentes Económicos</q-item-label>
              <q-item-label caption v-if="stats.agentes > 0">
                {{ stats.agentes }} registrados
              </q-item-label>
            </q-item-section>
          </q-item>

          <q-separator />

          <!-- Contacto -->
          <q-item
            clickable
            v-ripple
            @click="scrollToSection('contacto')"
            :active="activeSection === 'contacto'"
            active-class="bg-primary text-white"
          >
            <q-item-section avatar>
              <q-icon name="contact_mail" />
            </q-item-section>
            <q-item-section>
              <q-item-label>Contacto</q-item-label>
            </q-item-section>
          </q-item>
        </q-list>
      </q-scroll-area>
    </q-drawer>

    <!-- CONTENIDO PRINCIPAL -->
    <q-page-container style="padding-top: 0px;">
      <div class="main-content">
        <!-- Sección Home -->
        <section id="home" class="section-home">
          <div class="hero-section q-px-lg q-py-xl text-center">
            <div class="container">
              <div class="row justify-center">
                <div class="col-12 col-md-8">
                  <!-- Logo Principal -->
                  <q-img
                    src="https://procompite.produce.gob.pe/wp-content/uploads/2025/02/logo_procompie_encabezado2.jpg"
                    style="max-width: 400px; margin: 2rem auto ;"
                    alt="Logo ProCompite"
                    loading="lazy"
                  />

                  <!-- Título Principal -->
                  <h1 class="text-h3 text-h2-md text-white q-mb-md">
                    Sistema PROCOMPITE
                  </h1>
                  <p class="text-h6 text-white q-mb-xl">
                    Programa de Compensaciones para la Competitividad
                  </p>

                  <!-- Estadísticas Mejoradas -->
                  <div class="row justify-center q-col-gutter-lg q-mb-xl">
                    <!-- Comunicados Activos -->
                    <div class="col-6 col-sm-3">
                      <q-card flat class="stat-card text-center glow-effect">
                        <q-card-section>
                          <div class="text-h3 q-mb-sm text-primary">
                            {{ stats.comunicados }}
                          </div>
                          <div class="text-caption text-grey-7">
                            Comunicados
                          </div>
                        </q-card-section>
                      </q-card>
                    </div>

                    <!-- Agentes Registrados -->
                    <div class="col-6 col-sm-3">
                      <q-card flat class="stat-card text-center glow-effect">
                        <q-card-section>
                          <div class="text-h3 q-mb-sm text-secondary">
                            {{ stats.agentes }}
                          </div>
                          <div class="text-caption text-grey-7">
                            Agentes Registrados
                          </div>
                        </q-card-section>
                      </q-card>
                    </div>

                    <!-- Proyectos Activos -->
                    <div class="col-6 col-sm-3">
                      <q-card flat class="stat-card text-center glow-effect">
                        <q-card-section>
                          <div class="text-h3 q-mb-sm text-accent">
                            {{ stats.proyectos }}
                          </div>
                          <div class="text-caption text-grey-7">
                            Proyectos Activos
                          </div>
                        </q-card-section>
                      </q-card>
                    </div>

                    <!-- Inversión Total -->
                    <div class="col-6 col-sm-3">
                      <q-card flat class="stat-card text-center glow-effect">
                        <q-card-section>
                          <div class="text-h3 q-mb-sm text-positive">
                            {{ stats.inversion }}
                          </div>
                          <div class="text-caption text-grey-7">
                            Inversión Total
                          </div>
                        </q-card-section>
                      </q-card>
                    </div>
                  </div>

                  <!-- Acciones principales -->
                  <div class="row q-gutter-md justify-center q-mb-xl">
                    <!-- Botón Comunicados -->
                    <q-btn
                      color="primary"
                      label="Ver Comunicados"
                      @click="scrollToSection('comunicados')"
                      size="lg"
                      icon="announcement"
                      class="shadow-3 btn-action"
                      push
                    />

                    <!-- Botón Agentes Económicos -->
                    <q-btn
                      color="secondary"
                      label="Agentes Económicos"
                      @click="scrollToSection('agentes-economicos')"
                      size="lg"
                      icon="business"
                      class="shadow-3 btn-action"
                      push
                    />
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>

        <!-- Sección Comunicados -->
        <section id="comunicados" class="section-content q-px-lg q-py-xl bg-grey-2">
          <div class="container">
            <!-- Header de la sección -->
            <div class="row items-center q-mb-lg">
              <div class="col">
                <div class="text-h4 text-primary q-mb-none section-title">
                  <q-icon name="announcement" class="q-mr-md" />
                  Comunicados Oficiales
                </div>
                <p class="text-grey-7 section-subtitle">
                  Mantente informado con los últimos anuncios y novedades del programa
                </p>
              </div>
              <div class="col-auto">
                <q-btn
                  color="primary"
                  icon="refresh"
                  label="Actualizar"
                  @click="loadComunicados"
                  flat
                  round
                  :loading="loading.comunicados"
                />
              </div>
            </div>

            <!-- Filtros de Comunicados -->
            <q-card class="q-mb-lg filter-card">
              <q-card-section>
                <div class="row q-col-gutter-md">
                  <!-- Búsqueda -->
                  <div class="col-12 col-md-8">
                    <q-input
                      v-model="filters.comunicados.search"
                      placeholder="Buscar en comunicados..."
                      outlined
                      dense
                      clearable
                      debounce="300"
                      @update:model-value="handleComunicadoSearch"
                      class="search-input"
                    >
                      <template v-slot:prepend>
                        <q-icon name="search" color="primary" />
                      </template>
                    </q-input>
                  </div>

                  <!-- Filtro por categoría -->
                  <div class="col-12 col-md-4">
                    <q-select
                      v-model="filters.comunicados.categoria"
                      :options="categoriaComunicadoOptions"
                      label="Categoría"
                      outlined
                      dense
                      emit-value
                      map-options
                      clearable
                      @update:model-value="loadComunicados"
                      class="filter-select"
                    />
                  </div>
                </div>
              </q-card-section>
            </q-card>

            <!-- Loading State -->
            <div v-if="loading.comunicados" class="text-center q-py-xl loading-container">
              <q-spinner color="primary" size="50px" />
              <p class="text-grey-7 q-mt-md">Cargando comunicados...</p>
            </div>

            <!-- Comunicados encontrados -->
            <div v-else-if="comunicados.length > 0">
              <!-- Contador de resultados -->
              <div class="row justify-between items-center q-mb-md">
                <div class="col">
                  <p class="text-caption text-grey-7">
                    Mostrando {{ comunicados.length }} comunicado{{ comunicados.length !== 1 ? 's' : '' }}
                  </p>
                </div>
                <div class="col-auto">
                  <q-btn-toggle
                    v-model="viewMode"
                    :options="[
                      { label: 'Cuadrícula', value: 'grid' },
                      { label: 'Lista', value: 'list' }
                    ]"
                    flat
                    dense
                    class="view-toggle"
                  />
                </div>
              </div>

              <!-- Vista de cuadrícula -->
              <div v-if="viewMode === 'grid'" class="row q-col-gutter-lg">
                <div
                  v-for="comunicado in comunicados"
                  :key="comunicado.id"
                  class="col-12 col-md-6 col-lg-4"
                >
                  <ComunicadoCard
                    :comunicado="comunicado"
                    @click="viewComunicadoDetail(comunicado)"
                    mode="grid"
                  />
                </div>
              </div>

              <!-- Vista de lista -->
              <div v-else class="row">
                <div class="col-12">
                  <q-list bordered separator class="rounded-borders">
                    <q-item
                      v-for="comunicado in comunicados"
                      :key="comunicado.id"
                      clickable
                      v-ripple
                      @click="viewComunicadoDetail(comunicado)"
                      class="q-mb-sm"
                    >
                      <q-item-section avatar>
                        <q-avatar :color="getCategoriaColor(comunicado.categoria)" text-color="white">
                          <q-icon name="announcement" />
                        </q-avatar>
                      </q-item-section>
                      <q-item-section>
                        <q-item-label class="text-weight-bold">{{ comunicado.titulo }}</q-item-label>
                        <q-item-label caption lines="2">{{ comunicado.resumen || comunicado.contenido.substring(0, 100) + '...' }}</q-item-label>
                        <q-item-label caption class="q-mt-xs">
                          <q-badge :color="getEstadoColor(comunicado.estado)" class="q-mr-sm">
                            {{ getEstadoLabel(comunicado.estado) }}
                          </q-badge>
                          <q-badge :color="getCategoriaColor(comunicado.categoria)" class="q-mr-sm">
                            {{ comunicado.categoria }}
                          </q-badge>
                          <q-badge v-if="comunicado.destacado" color="warning" class="q-mr-sm">
                            Destacado
                          </q-badge>
                          <span class="text-grey-6">{{ formatDate(comunicado.fecha_publicacion) }}</span>
                        </q-item-label>
                      </q-item-section>
                      <q-item-section side>
                        <q-btn flat round dense icon="visibility" color="primary">
                          <q-tooltip>Ver detalles</q-tooltip>
                        </q-btn>
                      </q-item-section>
                    </q-item>
                  </q-list>
                </div>
              </div>

              <!-- Paginación -->
              <div v-if="pagination.totalPages > 1" class="row justify-center q-mt-xl">
                <q-pagination
                  v-model="pagination.currentPage"
                  :max="pagination.totalPages"
                  :max-pages="6"
                  direction-links
                  boundary-links
                  color="primary"
                  @update:model-value="loadComunicados"
                />
              </div>
            </div>

            <!-- Sin resultados -->
            <div v-else class="text-center q-py-xl empty-state">
              <q-icon name="announcement" size="64px" color="grey-5" />
              <div class="text-h6 text-grey-7 q-mt-md">
                No se encontraron comunicados
              </div>
              <p class="text-grey-6 q-mt-sm">
                Intenta con otros términos de búsqueda o filtros
              </p>
            </div>
          </div>
        </section>

        <!-- Sección Agentes Económicos -->
        <section id="agentes-economicos" class="section-content q-px-lg q-py-xl">
          <div class="container">
            <!-- Header de la sección -->
            <div class="row items-center q-mb-lg">
              <div class="col">
                <div class="text-h4 text-secondary q-mb-none section-title">
                  <q-icon name="business" class="q-mr-md" />
                  Agentes Económicos
                </div>
                <p class="text-grey-7 section-subtitle">
                  Conoce a los actores clave del programa PROCOMPITE
                </p>
              </div>
              <div class="col-auto">
                <q-btn
                  color="secondary"
                  icon="refresh"
                  label="Actualizar"
                  @click="loadAgentesEconomicos"
                  flat
                  round
                  :loading="loading.agentesEconomicos"
                />
              </div>
            </div>

            <!-- Filtros de Agentes -->
            <q-card class="q-mb-lg filter-card">
              <q-card-section>
                <div class="row q-col-gutter-md">
                  <!-- Búsqueda principal -->
                  <div class="col-12 col-md-8">
                    <q-input
                      v-model="filters.agentes.search"
                      placeholder="Buscar por nombre, código, RUC..."
                      outlined
                      dense
                      clearable
                      debounce="300"
                      @update:model-value="handleAgentesSearch"
                      class="search-input"
                    >
                      <template v-slot:prepend>
                        <q-icon name="search" color="secondary" />
                      </template>
                    </q-input>
                  </div>

                  <!-- Filtro por tipo -->
                  <div class="col-12 col-md-4">
                    <q-select
                      v-model="filters.agentes.tipo"
                      :options="tipoAgenteOptions"
                      label="Tipo de Agente"
                      outlined
                      dense
                      emit-value
                      map-options
                      clearable
                      @update:model-value="loadAgentesEconomicos"
                      class="filter-select"
                    />
                  </div>
                </div>
              </q-card-section>
            </q-card>

            <!-- Loading State -->
            <div v-if="loading.agentesEconomicos" class="text-center q-py-xl loading-container">
              <q-spinner color="secondary" size="50px" />
              <p class="text-grey-7 q-mt-md">Cargando agentes económicos...</p>
            </div>

            <!-- Agentes encontrados -->
            <div v-else-if="agentesEconomicos.length > 0">
              <!-- Contador de resultados -->
              <div class="row justify-between items-center q-mb-md">
                <div class="col">
                  <p class="text-caption text-grey-7">
                    Mostrando {{ agentesEconomicos.length }} agente{{ agentesEconomicos.length !== 1 ? 's' : '' }} económico{{ agentesEconomicos.length !== 1 ? 's' : '' }}
                  </p>
                </div>
                <div class="col-auto">
                  <q-btn-toggle
                    v-model="agenteViewMode"
                    :options="[
                      { label: 'Cuadrícula', value: 'grid' },
                      { label: 'Lista', value: 'list' }
                    ]"
                    flat
                    dense
                    class="view-toggle"
                  />
                </div>
              </div>

              <!-- Vista de cuadrícula -->
              <div v-if="agenteViewMode === 'grid'" class="row q-col-gutter-lg">
                <div
                  v-for="agente in agentesEconomicos"
                  :key="agente.id"
                  class="col-12 col-md-6 col-lg-4"
                >
                  <AgenteEconomicoCard
                    :agente="agente"
                    @click="viewAgenteDetail(agente)"
                    mode="grid"
                  />
                </div>
              </div>

              <!-- Vista de lista -->
              <div v-else class="row">
                <div class="col-12">
                  <q-list bordered separator class="rounded-borders">
                    <q-item
                      v-for="agente in agentesEconomicos"
                      :key="agente.id"
                      clickable
                      v-ripple
                      @click="viewAgenteDetail(agente)"
                      class="q-mb-sm"
                    >
                      <q-item-section avatar>
                        <q-avatar :color="getTipoAgenteColor(agente.tipo)" text-color="white">
                          <q-icon name="business" />
                        </q-avatar>
                      </q-item-section>
                      <q-item-section>
                        <q-item-label class="text-weight-bold">{{ agente.nombre }}</q-item-label>
                        <q-item-label caption lines="2">{{ agente.descripcion || 'Sin descripción' }}</q-item-label>
                        <q-item-label caption class="q-mt-xs">
                          <q-badge :color="getTipoAgenteColor(agente.tipo)" class="q-mr-sm">
                            {{ getTipoAgenteLabel(agente.tipo) }}
                          </q-badge>
                          <q-badge :color="getEstadoColor(agente.estado)" class="q-mr-sm">
                            {{ getEstadoLabel(agente.estado) }}
                          </q-badge>
                          <q-badge v-if="agente.codigo" color="info" class="q-mr-sm">
                            {{ agente.codigo }}
                          </q-badge>
                          <q-badge v-if="agente.destacado" color="warning" class="q-mr-sm">
                            Destacado
                          </q-badge>
                        </q-item-label>
                      </q-item-section>
                      <q-item-section side>
                        <q-btn flat round dense icon="visibility" color="secondary">
                          <q-tooltip>Ver detalles</q-tooltip>
                        </q-btn>
                      </q-item-section>
                    </q-item>
                  </q-list>
                </div>
              </div>

              <!-- Paginación -->
              <div v-if="agentePagination.totalPages > 1" class="row justify-center q-mt-xl">
                <q-pagination
                  v-model="agentePagination.currentPage"
                  :max="agentePagination.totalPages"
                  :max-pages="6"
                  direction-links
                  boundary-links
                  color="secondary"
                  @update:model-value="loadAgentesEconomicos"
                />
              </div>
            </div>

            <!-- Sin resultados -->
            <div v-else class="text-center q-py-xl empty-state">
              <q-icon name="business" size="64px" color="grey-5" />
              <div class="text-h6 text-grey-7 q-mt-md">
                No se encontraron agentes económicos
              </div>
              <p class="text-grey-6 q-mt-sm">
                Intenta con otros términos de búsqueda o filtros
              </p>
            </div>
          </div>
        </section>

        <!-- Sección Contacto -->
        <section id="contacto" class="section-content q-px-lg q-py-xl bg-grey-2">
          <div class="container">
            <div class="row items-center q-mb-lg">
              <div class="col">
                <div class="text-h4 text-info q-mb-none section-title">
                  <q-icon name="contact_mail" class="q-mr-md" />
                  Contacto
                </div>
                <p class="text-grey-7 section-subtitle">
                  Contáctanos para más información sobre el programa
                </p>
              </div>
            </div>

            <!-- Información de contacto -->
            <div class="row q-col-gutter-lg">
              <!-- Información de contacto -->
              <div class="col-12 col-md-6">
                <q-card class="contact-card hover-card">
                  <q-card-section>
                    <h6 class="text-h6 q-mb-md text-primary">
                      <q-icon name="location_on" class="q-mr-sm" />
                      Información de Contacto
                    </h6>
                    <q-list separator class="contact-list">
                      <q-item>
                        <q-item-section avatar>
                          <q-avatar color="primary" text-color="white" icon="location_on" />
                        </q-item-section>
                        <q-item-section>
                          <q-item-label class="text-weight-medium">Dirección</q-item-label>
                          <q-item-label caption lines="2">
                            Av. República de Panamá 3569, San Isidro, Lima, Perú
                          </q-item-label>
                        </q-item-section>
                      </q-item>
                      <q-item>
                        <q-item-section avatar>
                          <q-avatar color="secondary" text-color="white" icon="phone" />
                        </q-item-section>
                        <q-item-section>
                          <q-item-label class="text-weight-medium">Teléfono</q-item-label>
                          <q-item-label caption>(01) 616-2222</q-item-label>
                        </q-item-section>
                      </q-item>
                      <q-item>
                        <q-item-section avatar>
                          <q-avatar color="accent" text-color="white" icon="email" />
                        </q-item-section>
                        <q-item-section>
                          <q-item-label class="text-weight-medium">Email</q-item-label>
                          <q-item-label caption>procompite@produce.gob.pe</q-item-label>
                        </q-item-section>
                      </q-item>
                    </q-list>
                  </q-card-section>
                </q-card>
              </div>

              <!-- Horario de atención -->
              <div class="col-12 col-md-6">
                <q-card class="contact-card hover-card">
                  <q-card-section>
                    <h6 class="text-h6 q-mb-md text-secondary">
                      <q-icon name="schedule" class="q-mr-sm" />
                      Horario de Atención
                    </h6>
                    <q-list separator class="contact-list">
                      <q-item>
                        <q-item-section>
                          <q-item-label class="text-weight-medium">Lunes a Viernes</q-item-label>
                          <q-item-label caption>8:30 AM - 5:30 PM</q-item-label>
                        </q-item-section>
                      </q-item>
                      <q-item>
                        <q-item-section>
                          <q-item-label class="text-weight-medium">Sábados</q-item-label>
                          <q-item-label caption>9:00 AM - 1:00 PM</q-item-label>
                        </q-item-section>
                      </q-item>
                      <q-item>
                        <q-item-section>
                          <q-item-label class="text-weight-medium">Domingos y Feriados</q-item-label>
                          <q-item-label caption>Cerrado</q-item-label>
                        </q-item-section>
                      </q-item>
                    </q-list>
                  </q-card-section>
                </q-card>
              </div>
            </div>
          </div>
        </section>
      </div>
    </q-page-container>

    <!-- FOOTER -->
    <footer class="footer bg-primary text-white">
      <div class="container q-px-lg q-py-xl">
        <div class="row q-col-gutter-lg">
          <!-- Columna 1: Logo y descripción -->
          <div class="col-12 col-md-4">
            <q-img
              src="https://procompite.produce.gob.pe/wp-content/uploads/2025/02/logo_procompie_encabezado2.jpg"
              alt="Logo ProCompite"
              style="height: 50px; width: 200px; object-fit: contain; margin-bottom: 1rem;"
              loading="lazy"
            />
            <p class="text-caption footer-description">
              Programa de Compensaciones para la Competitividad - PROCOMPITE
              <br>
              <span class="opacity-80">Sistema de gestión de comunicados y agentes económicos</span>
            </p>
          </div>

          <!-- Columna 2: Enlaces rápidos -->
          <div class="col-12 col-md-4">
            <h6 class="text-h6 q-mb-md">Enlaces Rápidos</h6>
            <q-list dense class="footer-links">
              <q-item clickable @click="scrollToSection('home')" class="footer-link-item">
                <q-item-section avatar>
                  <q-icon name="home" size="xs" />
                </q-item-section>
                <q-item-section>Inicio</q-item-section>
              </q-item>
              <q-item clickable @click="scrollToSection('comunicados')" class="footer-link-item">
                <q-item-section avatar>
                  <q-icon name="announcement" size="xs" />
                </q-item-section>
                <q-item-section>Comunicados</q-item-section>
              </q-item>
              <q-item clickable @click="scrollToSection('agentes-economicos')" class="footer-link-item">
                <q-item-section avatar>
                  <q-icon name="business" size="xs" />
                </q-item-section>
                <q-item-section>Agentes Económicos</q-item-section>
              </q-item>
              <q-item clickable @click="scrollToSection('contacto')" class="footer-link-item">
                <q-item-section avatar>
                  <q-icon name="contact_mail" size="xs" />
                </q-item-section>
                <q-item-section>Contacto</q-item-section>
              </q-item>
            </q-list>
          </div>

          <!-- Columna 3: Contacto -->
          <div class="col-12 col-md-4">
            <h6 class="text-h6 q-mb-md">Contacto</h6>
            <q-list dense class="footer-contact-list">
              <q-item class="footer-contact-item">
                <q-item-section avatar>
                  <q-icon name="location_on" size="xs" />
                </q-item-section>
                <q-item-section>
                  <div class="text-caption">
                    Av. República de Panamá 3569, San Isidro, Lima
                  </div>
                </q-item-section>
              </q-item>
              <q-item class="footer-contact-item">
                <q-item-section avatar>
                  <q-icon name="phone" size="xs" />
                </q-item-section>
                <q-item-section>
                  <div class="text-caption">(01) 616-2222</div>
                </q-item-section>
              </q-item>
              <q-item class="footer-contact-item">
                <q-item-section avatar>
                  <q-icon name="email" size="xs" />
                </q-item-section>
                <q-item-section>
                  <div class="text-caption">procompite@produce.gob.pe</div>
                </q-item-section>
              </q-item>
            </q-list>
          </div>
        </div>

        <q-separator class="q-my-lg bg-white-20" />

        <!-- Copyright -->
        <div class="row justify-between items-center">
          <div class="col-12 col-md-6">
            <div class="text-caption footer-copyright">
              © 2025 Ministerio de la Producción - PRODUCE. Todos los derechos
              reservados.
            </div>
          </div>
        </div>
      </div>
    </footer>

    <!-- MODALES Y DIALOGS -->
    <!-- Modal de Detalle de Comunicado -->
    <q-dialog v-model="dialogs.comunicado" full-width :maximized="$q.screen.lt.md">
      <q-card class="detail-dialog">
        <q-card-section class="bg-primary text-white">
          <div class="row items-center no-wrap">
            <div class="col">
              <div class="text-h6">{{ selectedComunicado?.titulo }}</div>
              <div class="text-caption">
                {{ formatDate(selectedComunicado?.fecha_publicacion) }}
              </div>
            </div>
            <div class="col-auto">
              <q-btn flat round dense icon="close" v-close-popup />
            </div>
          </div>
        </q-card-section>

        <q-card-section class="q-pt-none">
          <div class="row q-col-gutter-lg">
            <!-- Imagen de portada -->
            <div class="col-12" v-if="selectedComunicado?.imagen_portada">
              <q-img
                :src="selectedComunicado.imagen_portada"
                :alt="selectedComunicado.titulo"
                style="max-height: 400px; border-radius: 8px;"
                class="q-mb-md"
              />
            </div>

            <div class="col-12">
              <div class="text-subtitle1 q-mb-sm">Contenido:</div>
              <div class="comunicado-content q-pa-md bg-grey-2 rounded-borders">
                {{ selectedComunicado?.contenido }}
              </div>
            </div>

            <!-- Resumen si existe -->
            <div class="col-12" v-if="selectedComunicado?.resumen">
              <div class="text-subtitle1 q-mb-sm">Resumen:</div>
              <q-card flat bordered class="bg-blue-1">
                <q-card-section>
                  {{ selectedComunicado.resumen }}
                </q-card-section>
              </q-card>
            </div>

            <!-- Archivos adjuntos -->
            <div class="col-12 col-md-6" v-if="selectedComunicado?.nombre_archivo">
              <div class="text-subtitle1 q-mb-sm">Archivo adjunto:</div>
              <q-list bordered separator>
                <q-item
                  clickable
                  v-ripple
                  @click="downloadAdjunto(selectedComunicado)"
                >
                  <q-item-section avatar>
                    <q-icon :name="getFileIcon(selectedComunicado.tipo_archivo)" />
                  </q-item-section>
                  <q-item-section>
                    <div>{{ selectedComunicado.nombre_archivo }}</div>
                    <div class="text-caption">
                      {{ selectedComunicado.tipo_archivo }} •
                      {{ formatFileSize(selectedComunicado.tamanio_archivo) }}
                    </div>
                  </q-item-section>
                </q-item>
              </q-list>
            </div>

            <!-- Información adicional -->
            <div class="col-12 col-md-6">
              <div class="text-subtitle1 q-mb-sm">Información adicional:</div>
              <q-list bordered separator>
                <q-item>
                  <q-item-section>Categoría:</q-item-section>
                  <q-item-section side>
                    <q-badge :color="getCategoriaColor(selectedComunicado?.categoria)">
                      {{ selectedComunicado?.categoria || 'No especificada' }}
                    </q-badge>
                  </q-item-section>
                </q-item>
                <q-item>
                  <q-item-section>Estado:</q-item-section>
                  <q-item-section side>
                    <q-badge :color="getEstadoColor(selectedComunicado?.estado)">
                      {{ getEstadoLabel(selectedComunicado?.estado) }}
                    </q-badge>
                  </q-item-section>
                </q-item>
                <q-item>
                  <q-item-section>Prioridad:</q-item-section>
                  <q-item-section side>
                    <!-- <q-badge :color="getPrioridadColor(selectedComunicado?.prioridad)">
                      {{ selectedComunicado?.prioridad || 'Normal' }}
                    </q-badge> -->
                    <q-badge :color="getPrioridadColor(selectedComunicado?.prioridad || '')">
                      {{ selectedComunicado?.prioridad || 'Normal' }}
                    </q-badge>
                  </q-item-section>
                </q-item>
                <q-item>
                  <q-item-section>Destacado:</q-item-section>
                  <q-item-section side>
                    <q-icon
                      :name="selectedComunicado?.destacado ? 'star' : 'star_border'"
                      :color="selectedComunicado?.destacado ? 'warning' : 'grey'"
                    />
                  </q-item-section>
                </q-item>
                <q-item v-if="getTagsArray(selectedComunicado?.tags).length > 0">
                  <q-item-section>Etiquetas:</q-item-section>
                  <q-item-section side>
                    <div class="q-gutter-xs">
                      <q-badge
                        v-for="tag in getTagsArray(selectedComunicado?.tags)"
                        :key="tag"
                        outline
                        color="primary"
                      >
                        {{ tag }}
                      </q-badge>
                    </div>
                  </q-item-section>
                </q-item>
                <q-item>
                  <q-item-section>Vistas:</q-item-section>
                  <q-item-section side>
                    <q-badge color="grey">
                      {{ selectedComunicado?.vistas || 0 }}
                    </q-badge>
                  </q-item-section>
                </q-item>
                <q-item>
                  <q-item-section>Última actualización:</q-item-section>
                  <q-item-section side>
                    {{ formatDate(selectedComunicado?.updated_at) }}
                  </q-item-section>
                </q-item>
              </q-list>
            </div>
          </div>
        </q-card-section>

        <q-card-actions align="right">
          <q-btn flat label="Cerrar" color="primary" v-close-popup />
        </q-card-actions>
      </q-card>
    </q-dialog>

    <!-- Modal de Detalle de Agente Económico -->
    <!-- Modal de Detalle de Agente Económico - CON SECCIONES DE IMÁGENES Y DOCUMENTOS -->
    <q-dialog v-model="dialogs.agente" full-width :maximized="$q.screen.lt.md">
      <q-card class="detail-dialog">
        <q-card-section class="bg-secondary text-white">
          <div class="row items-center no-wrap">
            <div class="col">
              <div class="text-h6">{{ selectedAgente?.nombre }}</div>
              <div class="text-caption">
                {{ getTipoAgenteLabel(selectedAgente?.tipo) }}
              </div>
            </div>
            <div class="col-auto">
              <q-btn flat round dense icon="close" v-close-popup />
            </div>
          </div>
        </q-card-section>

        <q-tabs
          v-model="agenteActiveTab"
          dense
          class="bg-grey-2 text-primary"
          align="left"
          narrow-indicator
        >
          <q-tab name="info" icon="info" label="Información" />
          <q-tab name="contacto" icon="contact_mail" label="Contacto" />
          <q-tab name="representante" icon="person" label="Representante" />
          <q-tab name="imagenes" icon="photo_library" :label="`Imágenes (${selectedAgente?.imagenes?.length || 0})`" />
          <q-tab name="documentos" icon="description" :label="`Documentos (${selectedAgente?.documentos?.length || 0})`" />
        </q-tabs>

        <q-separator />

        <q-tab-panels v-model="agenteActiveTab" animated class="bg-white">
          <!-- Pestaña: Información Básica -->
          <q-tab-panel name="info" class="q-pa-none">
            <q-card-section class="q-pt-none">
              <div class="row q-col-gutter-lg">
                <!-- Logo principal -->
                <div class="col-12" v-if="selectedAgente?.logo">
                  <div class="text-subtitle1 q-mb-sm">Logo:</div>
                  <div class="text-center">
                    <q-img
                      :src="selectedAgente.logo"
                      :alt="selectedAgente.nombre"
                      style="max-height: 150px; max-width: 300px; border-radius: 8px;"
                      class="q-mb-md"
                    />
                  </div>
                </div>

                <!-- Información básica -->
                <div class="col-12">
                  <div class="text-subtitle1 q-mb-sm">Información del Agente:</div>
                  <q-list bordered separator class="rounded-borders">
                    <q-item>
                      <q-item-section>Código/RUC:</q-item-section>
                      <q-item-section side class="text-weight-medium">
                        {{ selectedAgente?.codigo || 'No disponible' }}
                      </q-item-section>
                    </q-item>
                    <q-item>
                      <q-item-section>Tipo:</q-item-section>
                      <q-item-section side>
                        <q-badge :color="getTipoAgenteColor(selectedAgente?.tipo)">
                          {{ getTipoAgenteLabel(selectedAgente?.tipo) }}
                        </q-badge>
                      </q-item-section>
                    </q-item>
                    <q-item>
                      <q-item-section>Estado:</q-item-section>
                      <q-item-section side>
                        <q-badge :color="getEstadoColor(selectedAgente?.estado)">
                          {{ getEstadoLabel(selectedAgente?.estado) }}
                        </q-badge>
                      </q-item-section>
                    </q-item>
                    <q-item>
                      <q-item-section>Destacado:</q-item-section>
                      <q-item-section side>
                        <q-icon
                          :name="selectedAgente?.destacado ? 'star' : 'star_border'"
                          :color="selectedAgente?.destacado ? 'warning' : 'grey'"
                        />
                      </q-item-section>
                    </q-item>
                    <q-item>
                      <q-item-section>País:</q-item-section>
                      <q-item-section side>
                        {{ selectedAgente?.pais || 'Perú' }}
                      </q-item-section>
                    </q-item>
                    <q-item>
                      <q-item-section>Fecha de registro:</q-item-section>
                      <q-item-section side>
                        {{ formatDate(selectedAgente?.created_at) }}
                      </q-item-section>
                    </q-item>
                    <q-item>
                      <q-item-section>Última actualización:</q-item-section>
                      <q-item-section side>
                        {{ formatDate(selectedAgente?.updated_at) }}
                      </q-item-section>
                    </q-item>
                  </q-list>
                </div>

                <!-- Descripción -->
                <div class="col-12" v-if="selectedAgente?.descripcion">
                  <div class="text-subtitle1 q-mb-sm">Descripción:</div>
                  <q-card flat bordered class="bg-grey-1">
                    <q-card-section>
                      <p class="q-mb-none">{{ selectedAgente.descripcion }}</p>
                    </q-card-section>
                  </q-card>
                </div>

                <!-- Ubigeo información -->
                <div class="col-12" v-if="selectedAgente?.ubigeo_id">
                  <div class="text-subtitle1 q-mb-sm">Ubicación geográfica:</div>
                  <q-badge color="info">
                    Ubigeo ID: {{ selectedAgente.ubigeo_id }}
                  </q-badge>
                </div>
              </div>
            </q-card-section>
          </q-tab-panel>

          <!-- Pestaña: Contacto -->
          <q-tab-panel name="contacto" class="q-pa-none">
            <q-card-section class="q-pt-none">
              <div class="row q-col-gutter-lg">
                <!-- Información de contacto -->
                <div class="col-12">
                  <div class="text-subtitle1 q-mb-sm">Contacto:</div>
                  <q-list bordered separator class="rounded-borders">
                    <q-item>
                      <q-item-section avatar>
                        <q-icon name="location_on" color="primary" />
                      </q-item-section>
                      <q-item-section>
                        <div class="text-weight-medium">Dirección:</div>
                        <div>{{ selectedAgente?.direccion || 'No disponible' }}</div>
                        <div class="text-caption q-mt-xs" v-if="selectedAgente?.referencia">
                          Referencia: {{ selectedAgente.referencia }}
                        </div>
                      </q-item-section>
                    </q-item>
                    <q-item>
                      <q-item-section avatar>
                        <q-icon name="phone" color="secondary" />
                      </q-item-section>
                      <q-item-section>
                        <div class="text-weight-medium">Teléfono:</div>
                        <div>{{ selectedAgente?.telefono || 'No disponible' }}</div>
                      </q-item-section>
                    </q-item>
                    <q-item>
                      <q-item-section avatar>
                        <q-icon name="email" color="accent" />
                      </q-item-section>
                      <q-item-section>
                        <div class="text-weight-medium">Email:</div>
                        <div>{{ selectedAgente?.email || 'No disponible' }}</div>
                      </q-item-section>
                    </q-item>
                    <q-item v-if="selectedAgente?.sitio_web">
                      <q-item-section avatar>
                        <q-icon name="language" color="info" />
                      </q-item-section>
                      <q-item-section>
                        <div class="text-weight-medium">Sitio Web:</div>
                        <div>
                          <a :href="selectedAgente.sitio_web" target="_blank" class="text-primary">
                            {{ selectedAgente.sitio_web }}
                          </a>
                        </div>
                      </q-item-section>
                    </q-item>
                  </q-list>
                </div>
              </div>
            </q-card-section>
          </q-tab-panel>

          <!-- Pestaña: Representante -->
          <q-tab-panel name="representante" class="q-pa-none">
            <q-card-section class="q-pt-none">
              <div class="row q-col-gutter-lg">
                <div class="col-12" v-if="selectedAgente?.representante_nombre">
                  <div class="text-subtitle1 q-mb-sm">Representante Legal:</div>
                  <q-list bordered separator class="rounded-borders">
                    <q-item>
                      <q-item-section avatar>
                        <q-icon name="person" color="primary" />
                      </q-item-section>
                      <q-item-section>
                        <div class="text-weight-medium">Nombre:</div>
                        <div>{{ selectedAgente.representante_nombre }}</div>
                        <div class="text-caption">{{ selectedAgente.representante_cargo || 'Representante' }}</div>
                      </q-item-section>
                    </q-item>
                    <q-item v-if="selectedAgente.representante_tipo_documento">
                      <q-item-section>Documento:</q-item-section>
                      <q-item-section side>
                        {{ selectedAgente.representante_tipo_documento }}: {{ selectedAgente.representante_numero_documento }}
                      </q-item-section>
                    </q-item>
                    <q-item v-if="selectedAgente.representante_email">
                      <q-item-section avatar>
                        <q-icon name="email" />
                      </q-item-section>
                      <q-item-section>
                        <div>{{ selectedAgente.representante_email }}</div>
                      </q-item-section>
                    </q-item>
                    <q-item v-if="selectedAgente.representante_telefono">
                      <q-item-section avatar>
                        <q-icon name="phone" />
                      </q-item-section>
                      <q-item-section>
                        <div>{{ selectedAgente.representante_telefono }}</div>
                      </q-item-section>
                    </q-item>
                    <q-item v-if="selectedAgente.representante_fecha_nacimiento">
                      <q-item-section>Fecha nacimiento:</q-item-section>
                      <q-item-section side>
                        {{ formatDate(selectedAgente.representante_fecha_nacimiento) }}
                      </q-item-section>
                    </q-item>
                    <q-item v-if="selectedAgente.representante_nacionalidad">
                      <q-item-section>Nacionalidad:</q-item-section>
                      <q-item-section side>
                        {{ selectedAgente.representante_nacionalidad }}
                      </q-item-section>
                    </q-item>
                    <q-item v-if="selectedAgente.representante_estado_civil">
                      <q-item-section>Estado civil:</q-item-section>
                      <q-item-section side>
                        {{ selectedAgente.representante_estado_civil }}
                      </q-item-section>
                    </q-item>
                  </q-list>
                </div>
                <div class="col-12" v-else>
                  <div class="text-center q-py-xl">
                    <q-icon name="person_off" size="64px" color="grey-5" />
                    <div class="text-h6 text-grey-7 q-mt-md">
                      No hay información del representante
                    </div>
                  </div>
                </div>
              </div>
            </q-card-section>
          </q-tab-panel>

          <!-- Pestaña: Imágenes -->
          <q-tab-panel name="imagenes" class="q-pa-none">
            <q-card-section class="q-pt-none">
              <div class="row q-col-gutter-lg">
                <div class="col-12" v-if="selectedAgente?.imagenes && selectedAgente.imagenes.length > 0">
                  <!-- Filtro de vistas para imágenes -->
                  <div class="row justify-between items-center q-mb-md">
                    <div class="col">
                      <div class="text-subtitle1">Galería de Imágenes</div>
                      <div class="text-caption text-grey-7">
                        {{ selectedAgente.imagenes.length }} imagen{{ selectedAgente.imagenes.length !== 1 ? 'es' : '' }}
                      </div>
                    </div>
                    <div class="col-auto">
                      <q-btn-toggle
                        v-model="imagenesViewMode"
                        :options="[
                          { label: 'Cuadrícula', value: 'grid', icon: 'grid_view' },
                          { label: 'Lista', value: 'list', icon: 'list' }
                        ]"
                        flat
                        dense
                        size="sm"
                      />
                    </div>
                  </div>

                  <!-- Vista de cuadrícula -->
                  <div v-if="imagenesViewMode === 'grid'" class="row q-col-gutter-md">
                    <div
                      v-for="(imagen, index) in selectedAgente.imagenes"
                      :key="index"
                      class="col-6 col-sm-4 col-md-3"
                    >
                      <q-card class="imagen-card cursor-pointer" @click="verImagen(imagen)">
                        <q-img
                          :src="imagen.url"
                          :alt="imagen.descripcion || `Imagen ${index + 1}`"
                          style="height: 150px;"
                          class="rounded-borders"
                        >
                          <template v-slot:loading>
                            <div class="absolute-full flex flex-center bg-grey-2">
                              <q-spinner-gears color="primary" size="40px" />
                            </div>
                          </template>
                        </q-img>
                        <q-card-section class="q-pa-sm">
                          <div class="text-caption text-center text-truncate">
                            {{ imagen.descripcion || `Imagen ${index + 1}` }}
                          </div>
                          <div class="text-caption text-center text-grey-6">
                            {{ imagen.tipo || 'Imagen' }}
                          </div>
                        </q-card-section>
                      </q-card>
                    </div>
                  </div>

                  <!-- Vista de lista -->
                  <div v-else>
                    <q-list bordered separator class="rounded-borders">
                      <q-item
                        v-for="(imagen, index) in selectedAgente.imagenes"
                        :key="index"
                        clickable
                        v-ripple
                        @click="verImagen(imagen)"
                        class="q-mb-sm"
                      >
                        <q-item-section avatar>
                          <q-avatar>
                            <q-img :src="imagen.url" style="height: 50px; width: 50px;" />
                          </q-avatar>
                        </q-item-section>
                        <q-item-section>
                          <q-item-label class="text-weight-medium">
                            {{ imagen.descripcion || `Imagen ${index + 1}` }}
                          </q-item-label>
                          <q-item-label caption>
                            {{ imagen.tipo || 'Imagen' }} •
                            {{ imagen.fecha ? formatDate(imagen.fecha) : '' }}
                          </q-item-label>
                        </q-item-section>
                        <q-item-section side>
                          <q-btn flat round dense icon="visibility" color="primary">
                            <q-tooltip>Ver imagen</q-tooltip>
                          </q-btn>
                        </q-item-section>
                      </q-item>
                    </q-list>
                  </div>
                </div>
                <div class="col-12" v-else>
                  <div class="text-center q-py-xl">
                    <q-icon name="photo_library" size="64px" color="grey-5" />
                    <div class="text-h6 text-grey-7 q-mt-md">
                      No hay imágenes disponibles
                    </div>
                  </div>
                </div>
              </div>
            </q-card-section>
          </q-tab-panel>

          <!-- Pestaña: Documentos -->
          <q-tab-panel name="documentos" class="q-pa-none">
            <q-card-section class="q-pt-none">
              <div class="row q-col-gutter-lg">
                <div class="col-12" v-if="selectedAgente?.documentos && selectedAgente.documentos.length > 0">
                  <!-- Filtro de documentos -->
                  <div class="row justify-between items-center q-mb-md">
                    <div class="col">
                      <div class="text-subtitle1">Documentos Adjuntos</div>
                      <div class="text-caption text-grey-7">
                        {{ selectedAgente.documentos.length }} documento{{ selectedAgente.documentos.length !== 1 ? 's' : '' }}
                      </div>
                    </div>
                    <div class="col-auto">
                      <q-input
                        v-model="documentoSearch"
                        placeholder="Buscar documento..."
                        outlined
                        dense
                        clearable
                        style="width: 200px;"
                      >
                        <template v-slot:prepend>
                          <q-icon name="search" />
                        </template>
                      </q-input>
                    </div>
                  </div>

                  <!-- Lista de documentos -->
                  <q-list bordered separator class="rounded-borders">
                    <q-item
                      v-for="(documento, index) in filteredDocumentos"
                      :key="index"
                      clickable
                      v-ripple
                      @click="descargarDocumento(documento)"
                      class="q-mb-sm"
                    >
                      <q-item-section avatar>
                        <q-avatar :color="getDocumentoColor(documento.tipo)" text-color="white">
                          <q-icon :name="getFileIcon(documento.tipo)" />
                        </q-avatar>
                      </q-item-section>
                      <q-item-section>
                        <q-item-label class="text-weight-medium">
                          {{ documento.nombre || documento.nombre_archivo || `Documento ${index + 1}` }}
                        </q-item-label>
                        <q-item-label caption>
                          {{ documento.descripcion || 'Sin descripción' }}
                        </q-item-label>
                        <q-item-label caption class="q-mt-xs">
                          <q-badge :color="getDocumentoColor(documento.tipo)" class="q-mr-sm">
                            {{ documento.tipo || 'Documento' }}
                          </q-badge>
                          <q-badge v-if="documento.estado" :color="getEstadoColor(documento.estado)" class="q-mr-sm">
                            {{ documento.estado }}
                          </q-badge>
                          <span class="text-grey-6">
                            {{ documento.fecha ? formatDate(documento.fecha) : '' }}
                            {{ documento.tamanio ? ` • ${formatFileSize(documento.tamanio)}` : '' }}
                          </span>
                        </q-item-label>
                      </q-item-section>
                      <q-item-section side>
                        <div class="row q-gutter-xs">
                          <q-btn flat round dense icon="visibility" color="info" @click.stop="verDocumento(documento)">
                            <q-tooltip>Vista previa</q-tooltip>
                          </q-btn>
                          <q-btn flat round dense icon="download" color="primary">
                            <q-tooltip>Descargar</q-tooltip>
                          </q-btn>
                        </div>
                      </q-item-section>
                    </q-item>
                  </q-list>
                </div>
                <div class="col-12" v-else>
                  <div class="text-center q-py-xl">
                    <q-icon name="description" size="64px" color="grey-5" />
                    <div class="text-h6 text-grey-7 q-mt-md">
                      No hay documentos disponibles
                    </div>
                  </div>
                </div>
              </div>
            </q-card-section>
          </q-tab-panel>
        </q-tab-panels>

        <q-card-actions align="right" class="bg-grey-1">
          <q-btn flat label="Cerrar" color="secondary" v-close-popup />
        </q-card-actions>
      </q-card>
    </q-dialog>

<!-- Modal para vista de imagen -->
<q-dialog v-model="imageViewer.open" full-width full-height>
  <q-card class="image-viewer-dialog">
    <q-card-section class="bg-dark text-white">
      <div class="row items-center no-wrap">
        <div class="col">
          <div class="text-h6">{{ imageViewer.currentImage?.descripcion || 'Imagen' }}</div>
        </div>
        <div class="col-auto">
          <q-btn flat round dense icon="close" v-close-popup />
        </div>
      </div>
    </q-card-section>

    <q-card-section class="text-center">
      <q-img
        :src="imageViewer.currentImage?.url"
        :alt="imageViewer.currentImage?.descripcion"
        style="max-height: 70vh; max-width: 100%;"
        class="rounded-borders"
      >
        <template v-slot:loading>
          <div class="absolute-full flex flex-center bg-grey-2">
            <q-spinner-gears color="primary" size="50px" />
          </div>
        </template>
      </q-img>
    </q-card-section>

    <q-card-actions align="center" v-if="selectedAgente?.imagenes && selectedAgente.imagenes.length > 1">
      <q-btn
        flat
        round
        dense
        icon="chevron_left"
        :disable="imageViewer.currentIndex === 0"
        @click="prevImage"
      />
      <div class="text-caption q-mx-md">
        {{ imageViewer.currentIndex + 1 }} / {{ selectedAgente.imagenes.length }}
      </div>
      <q-btn
        flat
        round
        dense
        icon="chevron_right"
        :disable="imageViewer.currentIndex === selectedAgente.imagenes.length - 1"
        @click="nextImage"
      />
    </q-card-actions>
  </q-card>
</q-dialog>


  </q-layout>
</template>

<script setup>
import { ref, onMounted, onBeforeUnmount, watch, computed } from 'vue'
import { useQuasar } from 'quasar'
import { publicService } from 'src/api/services/public.service'
import { aeoService } from 'src/api/services/aeo.service'
import AgenteEconomicoCard from 'src/components/cards/AEOCard.vue'
import ComunicadoCard from 'src/components/cards/ComunicadoCard.vue'

const $q = useQuasar()

// Estados
const leftDrawerOpen = ref(false)
const activeSection = ref('home')
const viewMode = ref('grid')
const agenteViewMode = ref('grid')

// Datos
const comunicados = ref([])
const agentesEconomicos = ref([])

// Estadísticas
const stats = ref({
  comunicados: 0,
  agentes: 0,
  proyectos: 0,
  inversion: 'S/ 0'
})

// Loading states
const loading = ref({
  comunicados: false,
  agentesEconomicos: false
})

// Filtros mejorados
const filters = ref({
  comunicados: {
    search: '',
    categoria: null,
    prioridad: null,
    estado: null,
    destacado: null,
    orden: 'fecha_desc',
    fecha_inicio: null,
    fecha_fin: null
  },
  agentes: {
    search: '',
    tipo: null,
    estado: null,
    pais: null,
    destacado: null,
    orden: 'nombre_asc'
  }
})

// Paginación
const pagination = ref({
  currentPage: 1,
  totalPages: 1,
  perPage: 12,
  totalItems: 0
})

const agentePagination = ref({
  currentPage: 1,
  totalPages: 1,
  perPage: 12,
  totalItems: 0
})

// Objetos seleccionados
const selectedComunicado = ref(null)
const selectedAgente = ref(null)

// Opciones de filtros basadas en datos reales de la tabla
const categoriaComunicadoOptions = computed(() => {
  const categorias = [...new Set(comunicados.value.map(c => c.categoria).filter(Boolean))]
  return [
    { label: 'Todas las categorías', value: null },
    ...categorias.map(cat => ({ label: cat, value: cat }))
  ]
})

const tipoAgenteOptions = computed(() => {
  const tipos = [...new Set(agentesEconomicos.value.map(a => a.tipo).filter(Boolean))]
  return [
    { label: 'Todos los tipos', value: null },
    ...tipos.map(tipo => ({
      label: getTipoAgenteLabel(tipo),
      value: tipo
    }))
  ]
})

// Dialogs
const dialogs = ref({
  comunicado: false,
  agente: false
})

// Métodos principales
const goToHome = () => {
  activeSection.value = 'home'
  leftDrawerOpen.value = false
  window.scrollTo({ top: 0, behavior: 'smooth' })
}

const scrollToSection = (section) => {
  activeSection.value = section
  leftDrawerOpen.value = false

  const element = document.getElementById(section)
  if (element) {
    setTimeout(() => {
      element.scrollIntoView({ behavior: 'smooth', block: 'start' })
    }, 100)
  }
}

// Carga de datos
const loadComunicados = async () => {
  try {
    loading.value.comunicados = true
    const response = await publicService.getComunicados({
      search: filters.value.comunicados.search,
      categoria: filters.value.comunicados.categoria,
      estado: filters.value.comunicados.estado,
      destacado: filters.value.comunicados.destacado,
      orden: filters.value.comunicados.orden,
      page: pagination.value.currentPage,
      perPage: pagination.value.perPage
    })

    comunicados.value = response.data.data || []
    pagination.value.totalPages = response.data.meta?.totalPages || 1
    pagination.value.totalItems = response.data.meta?.totalItems || 0

    // Actualizar estadísticas
    if (pagination.value.currentPage === 1) {
      stats.value.comunicados = pagination.value.totalItems
    }
  } catch (error) {
    console.error('Error loading comunicados:', error)
    $q.notify({
      type: 'negative',
      message: 'Error al cargar los comunicados',
      position: 'top'
    })
  } finally {
    loading.value.comunicados = false
  }
}
// En la sección de estados, agrega:
const agenteActiveTab = ref('info')
const imagenesViewMode = ref('grid')
const documentoSearch = ref('')
const imageViewer = ref({
  open: false,
  currentImage: null,
  currentIndex: 0
})

// Computed para filtrar documentos
const filteredDocumentos = computed(() => {
  if (!selectedAgente.value?.documentos) return []

  if (!documentoSearch.value) return selectedAgente.value.documentos

  const search = documentoSearch.value.toLowerCase()
  return selectedAgente.value.documentos.filter(doc =>
    (doc.nombre && doc.nombre.toLowerCase().includes(search)) ||
    (doc.descripcion && doc.descripcion.toLowerCase().includes(search)) ||
    (doc.tipo && doc.tipo.toLowerCase().includes(search))
  )
})

// Métodos nuevos
const verImagen = (imagen) => {
  const index = selectedAgente.value.imagenes.findIndex(img => img.url === imagen.url)
  imageViewer.value = {
    open: true,
    currentImage: imagen,
    currentIndex: index >= 0 ? index : 0
  }
}

const prevImage = () => {
  if (imageViewer.value.currentIndex > 0) {
    imageViewer.value.currentIndex--
    imageViewer.value.currentImage = selectedAgente.value.imagenes[imageViewer.value.currentIndex]
  }
}

const nextImage = () => {
  if (selectedAgente.value.imagenes &&
      imageViewer.value.currentIndex < selectedAgente.value.imagenes.length - 1) {
    imageViewer.value.currentIndex++
    imageViewer.value.currentImage = selectedAgente.value.imagenes[imageViewer.value.currentIndex]
  }
}

const descargarDocumento = (documento) => {
  if (!documento || !documento.url) {
    $q.notify({
      type: 'warning',
      message: 'No hay archivo disponible para descargar',
      position: 'top'
    })
    return
  }

  $q.notify({
    type: 'info',
    message: `Descargando: ${documento.nombre || documento.nombre_archivo}`,
    position: 'top'
  })

  const link = document.createElement('a')
  link.href = documento.url
  link.download = documento.nombre || documento.nombre_archivo || 'documento'
  link.target = '_blank'
  document.body.appendChild(link)
  link.click()
  document.body.removeChild(link)
}

const verDocumento = (documento) => {
  if (!documento || !documento.url) {
    $q.notify({
      type: 'warning',
      message: 'No hay vista previa disponible',
      position: 'top'
    })
    return
  }

  window.open(documento.url, '_blank')
}

const getDocumentoColor = (tipo) => {
  const colors = {
    'pdf': 'red',
    'word': 'blue',
    'excel': 'green',
    'imagen': 'purple',
    'contrato': 'orange',
    'certificado': 'teal',
    'legal': 'brown'
  }

  if (!tipo) return 'grey'

  const tipoLower = tipo.toLowerCase()
  for (const [key, color] of Object.entries(colors)) {
    if (tipoLower.includes(key)) return color
  }

  return 'grey'
}

// Modifica el método viewAgenteDetail para inicializar las pestañas
// const viewAgenteDetail = (agente) => {
//   selectedAgente.value = agente
//   agenteActiveTab.value = 'info'
//   documentoSearch.value = ''
//   dialogs.value.agente = true
// }
// Método para obtener etiquetas como array
const getTagsArray = (tags) => {
  if (!tags) return []

  if (Array.isArray(tags)) {
    return tags.filter(tag => tag && tag.trim())
  }

  if (typeof tags === 'string') {
    return tags.split(',').map(tag => tag.trim()).filter(tag => tag)
  }

  if (typeof tags === 'number' || typeof tags === 'boolean') {
    return [tags.toString()]
  }

  return []
}

const loadAgentesEconomicos = async () => {
  try {
    loading.value.agentesEconomicos = true
    const response = await aeoService.getPublicos({
      search: filters.value.agentes.search,
      tipo: filters.value.agentes.tipo,
      estado: filters.value.agentes.estado,
      pais: filters.value.agentes.pais,
      destacado: filters.value.agentes.destacado,
      orden: filters.value.agentes.orden,
      page: agentePagination.value.currentPage,
      perPage: agentePagination.value.perPage
    })

    agentesEconomicos.value = response.data.data || []
    agentePagination.value.totalPages = response.data.meta?.totalPages || 1
    agentePagination.value.totalItems = response.data.meta?.totalItems || 0

    // Actualizar estadísticas
    if (agentePagination.value.currentPage === 1) {
      stats.value.agentes = agentePagination.value.totalItems
    }
  } catch (error) {
    console.error('Error loading agentes económicos:', error)
    $q.notify({
      type: 'negative',
      message: 'Error al cargar los agentes económicos',
      position: 'top'
    })
  } finally {
    loading.value.agentesEconomicos = false
  }
}

// Handlers de búsqueda con debounce
let comunicadoSearchTimeout
const handleComunicadoSearch = () => {
  clearTimeout(comunicadoSearchTimeout)
  comunicadoSearchTimeout = setTimeout(() => {
    pagination.value.currentPage = 1
    loadComunicados()
  }, 300)
}

let agenteSearchTimeout
const handleAgentesSearch = () => {
  clearTimeout(agenteSearchTimeout)
  agenteSearchTimeout = setTimeout(() => {
    agentePagination.value.currentPage = 1
    loadAgentesEconomicos()
  }, 300)
}

// Funciones de utilidad
const getCategoriaColor = (categoria) => {
  const colors = {
    'anuncio': 'primary',
    'aviso': 'warning',
    'actualizacion': 'info',
    'recordatorio': 'accent',
    'emergencia': 'negative',
    'general': 'grey',
    'importante': 'orange',
    'urgente': 'red'
  }

  if (!categoria) return 'primary'
  const categoriaStr = String(categoria).toLowerCase()
  return colors[categoriaStr] || 'primary'
}

const getTipoAgenteLabel = (tipo) => {
  const labels = {
    'productor': 'Productor Individual',
    'asociacion': 'Asociación de Productores',
    'cooperativa': 'Cooperativa',
    'empresa': 'Empresa',
    'ong': 'Organización No Gubernamental',
    'comunidad': 'Comunidad Campesina',
    'individual': 'Individual',
    'juridica': 'Persona Jurídica',
    'natural': 'Persona Natural'
  }
  return labels[tipo] || tipo || 'Agente Económico'
}

const getTipoAgenteColor = (tipo) => {
  const colors = {
    'productor': 'primary',
    'asociacion': 'secondary',
    'cooperativa': 'accent',
    'empresa': 'positive',
    'ong': 'warning',
    'comunidad': 'info',
    'individual': 'blue',
    'juridica': 'purple',
    'natural': 'teal'
  }

  if (!tipo) return 'grey'
  const tipoStr = String(tipo).toLowerCase()
  return colors[tipoStr] || 'grey'
}

const getEstadoColor = (estado) => {
  const colors = {
    'activo': 'positive',
    'inactivo': 'grey',
    'pendiente': 'warning',
    'suspendido': 'negative',
    'publicado': 'positive',
    'borrador': 'grey',
    'revision': 'orange',
    'aprobado': 'green',
    'rechazado': 'red'
  }
  return colors[estado] || 'grey'
}

const getEstadoLabel = (estado) => {
  const labels = {
    'activo': 'Activo',
    'inactivo': 'Inactivo',
    'pendiente': 'Pendiente',
    'suspendido': 'Suspendido',
    'publicado': 'Publicado',
    'borrador': 'Borrador',
    'revision': 'En Revisión',
    'aprobado': 'Aprobado',
    'rechazado': 'Rechazado'
  }
  return labels[estado] || estado || 'Desconocido'
}

// const getPrioridadColor = (prioridad) => {
//   const colors = {
//     'alta': 'negative',
//     'media': 'warning',
//     'baja': 'positive',
//     'normal': 'grey'
//   }
//   return colors[prioridad?.toLowerCase()] || 'grey'
// }
const getPrioridadColor = (prioridad) => {
  const colors = {
    'alta': 'negative',
    'media': 'warning',
    'baja': 'positive',
    'normal': 'grey'
  }

  // Handle null/undefined cases
  if (!prioridad) return 'grey'

  // Ensure prioridad is a string before calling toLowerCase
  const prioridadStr = String(prioridad).toLowerCase()
  return colors[prioridadStr] || 'grey'
}
const getFileIcon = (tipoArchivo) => {
  if (!tipoArchivo) return 'insert_drive_file'

  if (tipoArchivo.includes('pdf')) return 'picture_as_pdf'
  if (tipoArchivo.includes('word') || tipoArchivo.includes('doc')) return 'description'
  if (tipoArchivo.includes('excel') || tipoArchivo.includes('xls')) return 'table_chart'
  if (tipoArchivo.includes('image')) return 'image'
  if (tipoArchivo.includes('zip') || tipoArchivo.includes('rar')) return 'folder_zip'
  if (tipoArchivo.includes('text') || tipoArchivo.includes('txt')) return 'text_snippet'

  return 'insert_drive_file'
}

const formatFileSize = (bytes) => {
  if (!bytes || bytes === 0) return '0 Bytes'

  const k = 1024
  const sizes = ['Bytes', 'KB', 'MB', 'GB']
  const i = Math.floor(Math.log(bytes) / Math.log(k))

  return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i]
}

// Detalles
const viewComunicadoDetail = (comunicado) => {
  selectedComunicado.value = comunicado
  dialogs.value.comunicado = true

  // Incrementar contador de vistas (simulado)
  if (comunicado.vistas !== undefined) {
    comunicado.vistas = (comunicado.vistas || 0) + 1
  }
}

const viewAgenteDetail = (agente) => {
  selectedAgente.value = agente
  dialogs.value.agente = true
}

// Funciones de acción
const downloadAdjunto = (comunicado) => {
  if (!comunicado || !comunicado.archivo_adjunto || !comunicado.nombre_archivo) {
    $q.notify({
      type: 'warning',
      message: 'No hay archivo adjunto disponible',
      position: 'top'
    })
    return
  }

  $q.notify({
    type: 'info',
    message: `Descargando: ${comunicado.nombre_archivo}`,
    position: 'top'
  })

  // Crear enlace temporal para descarga
  const link = document.createElement('a')
  link.href = comunicado.archivo_adjunto
  link.download = comunicado.nombre_archivo
  document.body.appendChild(link)
  link.click()
  document.body.removeChild(link)
}

// Utilidades
const formatDate = (date) => {
  if (!date) return 'No disponible'

  try {
    const dateObj = new Date(date)
    return dateObj.toLocaleDateString('es-PE', {
      year: 'numeric',
      month: 'long',
      day: 'numeric',
      hour: '2-digit',
      minute: '2-digit'
    })
  } catch {
    return date
  }
}

// Inicialización
let observer = null

onMounted(async () => {
  // Cargar datos iniciales
  await Promise.all([
    loadComunicados(),
    loadAgentesEconomicos()
  ]).catch(err => {
    console.error('Error loading initial data:', err)
    $q.notify({
      type: 'negative',
      message: 'Error al cargar datos iniciales',
      position: 'top'
    })
  })

  // Observar scroll para cambiar sección activa
  observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        activeSection.value = entry.target.id
      }
    })
  }, {
    threshold: 0.3,
    rootMargin: '-100px 0px -100px 0px'
  })

  // Observar todas las secciones
  document.querySelectorAll('section[id]').forEach(section => {
    observer.observe(section)
  })
})

onBeforeUnmount(() => {
  if (observer) {
    observer.disconnect()
  }
  clearTimeout(comunicadoSearchTimeout)
  clearTimeout(agenteSearchTimeout)
})

// Watchers
watch(() => $q.screen.width, (width) => {
  if (width < 768) {
    viewMode.value = 'list'
    agenteViewMode.value = 'list'
  }
}, { immediate: true })
</script>

<style scoped>


/* Estilos para el modal de agente económico */
.detail-dialog {
  border-radius: 12px;
  max-height: 90vh;
  overflow-y: auto;
}

.imagen-card {
  transition: transform 0.3s ease, box-shadow 0.3s ease;
  border: 1px solid #e0e0e0;
}

.imagen-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 20px rgba(0,0,0,0.15);
}

.image-viewer-dialog {
  background: #000;
}

.image-viewer-dialog .q-card-section {
  padding: 16px;
}

/* Estilos para las pestañas */
.q-tab-panel {
  max-height: 60vh;
  overflow-y: auto;
}

/* Responsive para imágenes */
@media (max-width: 768px) {
  .col-6.col-sm-4.col-md-3 {
    flex: 0 0 50%;
    max-width: 50%;
  }
}

@media (max-width: 480px) {
  .col-6.col-sm-4.col-md-3 {
    flex: 0 0 100%;
    max-width: 100%;
  }
}

/* Estilos optimizados */
.container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 15px;
}

.section-content {
  padding: 60px 0;
}

.section-title {
  margin-bottom: 10px;
}

.section-subtitle {
  margin-bottom: 30px;
  font-size: 1.1rem;
}

/* Hero section */
/* .hero-section {
  background: linear-gradient(135deg, #1a237e 0%, #0d47a1 100%);
  color: white;
  min-height: 80vh;
  display: flex;
  align-items: center;
} */
.hero-section {
  background: linear-gradient(135deg,
    #1a237e 0%,
    #283593 25%,
    #3949ab 50%,
    #1e88e5 75%,
    #4fc3f7 100%);
  /* ... resto de propiedades ... */
}
.stat-card {
  border-radius: 12px;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
  border: 1px solid #e0e0e0;
}

.stat-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 20px rgba(0,0,0,0.1);
}

.glow-effect {
  position: relative;
  overflow: hidden;
}

.glow-effect::after {
  content: '';
  position: absolute;
  top: -50%;
  left: -50%;
  width: 200%;
  height: 200%;
  background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
  opacity: 0;
  transition: opacity 0.3s;
}

.glow-effect:hover::after {
  opacity: 1;
}

.btn-action {
  transition: all 0.3s ease;
  border-radius: 8px;
}

.btn-action:hover {
  transform: scale(1.05);
  box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

/* Grid de 3 columnas */
.row.q-col-gutter-lg {
  margin-left: -12px;
  margin-right: -12px;
}

.row.q-col-gutter-lg > div {
  padding-left: 12px;
  padding-right: 12px;
}

.col-lg-4 {
  flex: 0 0 33.333333%;
  max-width: 33.333333%;
}

@media (max-width: 992px) {
  .col-md-6 {
    flex: 0 0 50%;
    max-width: 50%;
  }
}

@media (max-width: 768px) {
  .col-12 {
    flex: 0 0 100%;
    max-width: 100%;
  }

  .hero-section {
    min-height: 70vh;
    padding: 40px 20px !important;
  }

  .section-content {
    padding: 40px 0;
  }
}

/* Filtros y búsqueda */
.filter-card {
  border-radius: 12px;
  border: 1px solid #e0e0e0;
}

.search-input {
  border-radius: 8px;
}

.filter-select {
  border-radius: 8px;
}

/* Vista de lista */
.view-toggle {
  border: 1px solid #e0e0e0;
  border-radius: 6px;
}

/* Contacto */
.contact-card {
  border-radius: 12px;
  height: 100%;
  border: 1px solid #e0e0e0;
  transition: transform 0.3s ease;
}

.contact-card:hover {
  transform: translateY(-5px);
}

.contact-list .q-item {
  padding: 12px 16px;
}

/* Footer */
.footer {
  background: linear-gradient(135deg, #1a237e 0%, #0d47a1 100%);
  margin-top: 60px;
}

.footer-description {
  opacity: 0.9;
  line-height: 1.6;
  font-size: 0.9rem;
}

.footer-links .q-item {
  padding: 8px 0;
}

.footer-link-item {
  transition: all 0.3s ease;
  border-radius: 4px;
}

.footer-link-item:hover {
  background: rgba(255,255,255,0.1);
  padding-left: 8px;
}

.footer-contact-list .q-item {
  padding: 6px 0;
}

/* Modal */
.detail-dialog {
  border-radius: 12px;
  max-height: 90vh;
  overflow-y: auto;
}

.comunicado-content {
  white-space: pre-line;
  line-height: 1.6;
  font-size: 1rem;
  max-height: 400px;
  overflow-y: auto;
}

/* Loading y estados vacíos */
.empty-state {
  padding: 60px 20px;
  background: #f8f9fa;
  border-radius: 12px;
  border: 2px dashed #e0e0e0;
}

.loading-container {
  padding: 60px 20px;
}

/* Paginación */
.q-pagination {
  margin-top: 30px;
}

/* Responsive adicional */
@media (max-width: 480px) {
  .text-h3 {
    font-size: 1.75rem;
  }

  .text-h4 {
    font-size: 1.5rem;
  }

  .text-h6 {
    font-size: 1rem;
  }

  .btn-action {
    width: 100%;
    margin-bottom: 10px;
  }
}

/* Animaciones */
@keyframes fadeIn {
  from {
    opacity: 0;
    transform: translateY(20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.section-content {
  animation: fadeIn 0.5s ease-out;
}

/* Scroll personalizado */
.comunicado-content::-webkit-scrollbar {
  width: 8px;
}

.comunicado-content::-webkit-scrollbar-track {
  background: #f1f1f1;
  border-radius: 4px;
}

.comunicado-content::-webkit-scrollbar-thumb {
  background: #888;
  border-radius: 4px;
}

.comunicado-content::-webkit-scrollbar-thumb:hover {
  background: #555;
}
</style>
