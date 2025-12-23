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
              <q-item-label caption v-if="comunicados.length > 0">
                {{ comunicados.length }} disponibles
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
              <q-item-label caption v-if="agentesEconomicos.length > 0">
                {{ agentesEconomicos.length }} registrados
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
                    style="max-width: 400px; margin: 0 auto 2rem;"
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

                  <!-- Filtro por tipo -->
                  <div class="col-12 col-md-4">
                    <q-select
                      v-model="filters.comunicados.tipo"
                      :options="tipoComunicadoOptions"
                      label="Tipo de Comunicado"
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
              </div>

              <!-- Vista de cuadrícula - 3 columnas de 4 elementos -->
              <div class="row q-col-gutter-lg">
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
                      placeholder="Buscar agentes económicos..."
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
              </div>

              <!-- Vista de cuadrícula - 3 columnas de 4 elementos -->
              <div class="row q-col-gutter-lg">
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
            <div class="col-12">
              <div class="text-subtitle1 q-mb-sm">Contenido:</div>
              <div class="comunicado-content q-pa-md bg-grey-2 rounded-borders">
                {{ selectedComunicado?.contenido }}
              </div>
            </div>

            <div class="col-12 col-md-6" v-if="selectedComunicado?.adjuntos?.length">
              <div class="text-subtitle1 q-mb-sm">Archivos adjuntos:</div>
              <q-list bordered separator>
                <q-item
                  v-for="(adjunto, index) in selectedComunicado.adjuntos"
                  :key="index"
                  clickable
                  v-ripple
                  @click="downloadAdjunto(adjunto)"
                >
                  <q-item-section avatar>
                    <q-icon :name="getFileIcon(adjunto.tipo)" />
                  </q-item-section>
                  <q-item-section>
                    {{ adjunto.nombre }}
                  </q-item-section>
                </q-item>
              </q-list>
            </div>

            <div class="col-12 col-md-6">
              <div class="text-subtitle1 q-mb-sm">Información adicional:</div>
              <q-list bordered separator>
                <q-item>
                  <q-item-section>Tipo:</q-item-section>
                  <q-item-section side>
                    <q-badge :color="getTipoComunicadoColor(selectedComunicado?.tipo)">
                      {{ getTipoComunicadoLabel(selectedComunicado?.tipo) }}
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
                  <q-item-section>Publicado por:</q-item-section>
                  <q-item-section side>
                    {{ selectedComunicado?.autor || 'Sistema PROCOMPITE' }}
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

        <q-card-section class="q-pt-none">
          <div class="row q-col-gutter-lg">
            <!-- Información básica -->
            <div class="col-12 col-md-6">
              <div class="text-subtitle1 q-mb-sm">Información del Agente:</div>
              <q-list bordered separator>
                <q-item>
                  <q-item-section>RUC:</q-item-section>
                  <q-item-section side class="text-weight-medium">
                    {{ selectedAgente?.ruc || 'No disponible' }}
                  </q-item-section>
                </q-item>
                <q-item>
                  <q-item-section>Tipo:</q-item-section>
                  <q-item-section side>
                    <q-badge :color="getAgenteColor(selectedAgente?.tipo)">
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
                  <q-item-section>Fecha de registro:</q-item-section>
                  <q-item-section side>
                    {{ formatDate(selectedAgente?.fecha_registro) }}
                  </q-item-section>
                </q-item>
              </q-list>
            </div>

            <!-- Información de contacto -->
            <div class="col-12 col-md-6">
              <div class="text-subtitle1 q-mb-sm">Contacto:</div>
              <q-list bordered separator>
                <q-item>
                  <q-item-section avatar>
                    <q-icon name="location_on" />
                  </q-item-section>
                  <q-item-section>
                    <div>{{ selectedAgente?.direccion || 'No disponible' }}</div>
                    <div class="text-caption">{{ selectedAgente?.departamento }}, {{ selectedAgente?.provincia }}</div>
                  </q-item-section>
                </q-item>
                <q-item>
                  <q-item-section avatar>
                    <q-icon name="phone" />
                  </q-item-section>
                  <q-item-section>
                    {{ selectedAgente?.telefono || 'No disponible' }}
                  </q-item-section>
                </q-item>
                <q-item>
                  <q-item-section avatar>
                    <q-icon name="email" />
                  </q-item-section>
                  <q-item-section>
                    {{ selectedAgente?.email || 'No disponible' }}
                  </q-item-section>
                </q-item>
                <q-item>
                  <q-item-section avatar>
                    <q-icon name="person" />
                  </q-item-section>
                  <q-item-section>
                    {{ selectedAgente?.representante || 'No disponible' }}
                    <div class="text-caption">Representante legal</div>
                  </q-item-section>
                </q-item>
              </q-list>
            </div>

            <!-- Descripción -->
            <div class="col-12" v-if="selectedAgente?.descripcion">
              <div class="text-subtitle1 q-mb-sm">Descripción:</div>
              <q-card flat bordered class="bg-grey-2">
                <q-card-section>
                  {{ selectedAgente.descripcion }}
                </q-card-section>
              </q-card>
            </div>

            <!-- Actividades -->
            <div class="col-12" v-if="selectedAgente?.actividades?.length">
              <div class="text-subtitle1 q-mb-sm">Actividades principales:</div>
              <div class="row q-col-gutter-sm">
                <div
                  v-for="(actividad, index) in selectedAgente.actividades"
                  :key="index"
                  class="col-12 col-sm-6 col-md-4"
                >
                  <q-card flat bordered>
                    <q-card-section class="text-center">
                      <q-icon name="work" size="sm" class="q-mb-xs" />
                      <div class="text-caption">{{ actividad }}</div>
                    </q-card-section>
                  </q-card>
                </div>
              </div>
            </div>
          </div>
        </q-card-section>

        <q-card-actions align="right">
          <q-btn flat label="Cerrar" color="secondary" v-close-popup />
        </q-card-actions>
      </q-card>
    </q-dialog>
  </q-layout>
</template>

<script setup>
import { ref, onMounted, onBeforeUnmount, watch } from 'vue'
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

// Estadísticas actualizadas
const stats = ref({
  comunicados: 24,
  agentes: 156,
  proyectos: 45,
  inversion: 'S/ 5.2M'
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
    tipo: null,
    prioridad: null,
    orden: 'fecha_desc',
    fecha: null
  },
  agentes: {
    search: '',
    tipo: null,
    estado: null,
    departamento: null,
    orden: 'nombre_asc'
  }
})

// Paginación - 12 elementos por página
const pagination = ref({
  currentPage: 1,
  totalPages: 1,
  perPage: 12
})

const agentePagination = ref({
  currentPage: 1,
  totalPages: 1,
  perPage: 12
})

// Objetos seleccionados
const selectedComunicado = ref(null)
const selectedAgente = ref(null)

// Opciones de filtros
const tipoComunicadoOptions = [
  { label: 'Todos', value: null },
  { label: 'Anuncio General', value: 'anuncio' },
  { label: 'Aviso Importante', value: 'aviso' },
  { label: 'Actualización', value: 'actualizacion' },
  { label: 'Recordatorio', value: 'recordatorio' },
  { label: 'Emergencia', value: 'emergencia' }
]

// const prioridadOptions = [
//   { label: 'Todas', value: null },
//   { label: 'Alta', value: 'alta' },
//   { label: 'Media', value: 'media' },
//   { label: 'Baja', value: 'baja' }
// ]

// const ordenOptions = [
//   { label: 'Más reciente primero', value: 'fecha_desc' },
//   { label: 'Más antiguo primero', value: 'fecha_asc' },
//   { label: 'Prioridad alta primero', value: 'prioridad_desc' },
//   { label: 'Alfabéticamente', value: 'titulo_asc' }
// ]

const tipoAgenteOptions = [
  { label: 'Todos', value: null },
  { label: 'Productor Individual', value: 'productor' },
  { label: 'Asociación de Productores', value: 'asociacion' },
  { label: 'Cooperativa', value: 'cooperativa' },
  { label: 'Empresa', value: 'empresa' },
  { label: 'Organización No Gubernamental', value: 'ong' },
  { label: 'Comunidad Campesina', value: 'comunidad' }
]

// const estadoAgenteOptions = [
//   { label: 'Todos', value: null },
//   { label: 'Activo', value: 'activo' },
//   { label: 'Inactivo', value: 'inactivo' },
//   { label: 'Pendiente', value: 'pendiente' },
//   { label: 'Suspendido', value: 'suspendido' }
// ]

// const departamentoOptions = [
//   { label: 'Todos', value: null },
//   { label: 'Lima', value: 'lima' },
//   { label: 'Arequipa', value: 'arequipa' },
//   { label: 'Cusco', value: 'cusco' },
//   { label: 'Piura', value: 'piura' },
//   { label: 'La Libertad', value: 'la_libertad' },
//   { label: 'Lambayeque', value: 'lambayeque' },
//   { label: 'Junín', value: 'junin' }
// ]

// const ordenAgenteOptions = [
//   { label: 'Nombre A-Z', value: 'nombre_asc' },
//   { label: 'Nombre Z-A', value: 'nombre_desc' },
//   { label: 'Más reciente primero', value: 'fecha_desc' },
//   { label: 'Más antiguo primero', value: 'fecha_asc' }
// ]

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
      tipo: filters.value.comunicados.tipo,
      prioridad: filters.value.comunicados.prioridad,
      orden: filters.value.comunicados.orden,
      fecha: filters.value.comunicados.fecha,
      page: pagination.value.currentPage,
      perPage: pagination.value.perPage
    })

    comunicados.value = response.data.data || []
    pagination.value.totalPages = response.data.meta?.totalPages || 1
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

const loadAgentesEconomicos = async () => {
  try {
    loading.value.agentesEconomicos = true
    const response = await aeoService.getPublicos({
      search: filters.value.agentes.search,
      tipo: filters.value.agentes.tipo,
      estado: filters.value.agentes.estado,
      departamento: filters.value.agentes.departamento,
      orden: filters.value.agentes.orden,
      page: agentePagination.value.currentPage,
      perPage: agentePagination.value.perPage
    })

    agentesEconomicos.value = response.data.data || []
    agentePagination.value.totalPages = response.data.meta?.totalPages || 1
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

// Limpiar filtros
// const clearComunicadoSearch = () => {
//   filters.value.comunicados.search = ''
//   loadComunicados()
// }

// const clearAgenteSearch = () => {
//   filters.value.agentes.search = ''
//   loadAgentesEconomicos()
// }

// const clearAllFilters = () => {
//   filters.value.comunicados = {
//     search: '',
//     tipo: null,
//     prioridad: null,
//     orden: 'fecha_desc',
//     fecha: null
//   }
//   loadComunicados()
// }

// const clearAgenteFilters = () => {
//   filters.value.agentes = {
//     search: '',
//     tipo: null,
//     estado: null,
//     departamento: null,
//     orden: 'nombre_asc'
//   }
//   loadAgentesEconomicos()
// }

// Funciones de utilidad
// const getTipoComunicadoIcon = (tipo) => {
//   const icons = {
//     anuncio: 'campaign',
//     aviso: 'warning',
//     actualizacion: 'update',
//     recordatorio: 'notifications',
//     emergencia: 'emergency'
//   }
//   return icons[tipo] || 'announcement'
// }

const getTipoComunicadoLabel = (tipo) => {
  const labels = {
    anuncio: 'Anuncio General',
    aviso: 'Aviso Importante',
    actualizacion: 'Actualización',
    recordatorio: 'Recordatorio',
    emergencia: 'Emergencia'
  }
  return labels[tipo] || 'Comunicado'
}

const getTipoComunicadoColor = (tipo) => {
  const colors = {
    anuncio: 'primary',
    aviso: 'warning',
    actualizacion: 'info',
    recordatorio: 'accent',
    emergencia: 'negative'
  }
  return colors[tipo] || 'grey'
}

// const getPrioridadColor = (prioridad) => {
//   const colors = {
//     alta: 'negative',
//     media: 'warning',
//     baja: 'positive'
//   }
//   return colors[prioridad] || 'grey'
// }

// const getTipoAgenteIcon = (tipo) => {
//   const icons = {
//     productor: 'person',
//     asociacion: 'groups',
//     cooperativa: 'store',
//     empresa: 'business',
//     ong: 'volunteer_activism',
//     comunidad: 'house'
//   }
//   return icons[tipo] || 'business'
// }

const getTipoAgenteLabel = (tipo) => {
  const labels = {
    productor: 'Productor Individual',
    asociacion: 'Asociación de Productores',
    cooperativa: 'Cooperativa',
    empresa: 'Empresa',
    ong: 'Organización No Gubernamental',
    comunidad: 'Comunidad Campesina'
  }
  return labels[tipo] || 'Agente Económico'
}

const getAgenteColor = (tipo) => {
  const colors = {
    productor: 'primary',
    asociacion: 'secondary',
    cooperativa: 'accent',
    empresa: 'positive',
    ong: 'warning',
    comunidad: 'info'
  }
  return colors[tipo] || 'grey'
}

const getEstadoColor = (estado) => {
  const colors = {
    activo: 'positive',
    inactivo: 'grey',
    pendiente: 'warning',
    suspendido: 'negative',
    publicado: 'positive',
    borrador: 'grey'
  }
  return colors[estado] || 'grey'
}

const getEstadoLabel = (estado) => {
  const labels = {
    activo: 'Activo',
    inactivo: 'Inactivo',
    pendiente: 'Pendiente',
    suspendido: 'Suspendido',
    publicado: 'Publicado',
    borrador: 'Borrador'
  }
  return labels[estado] || 'Desconocido'
}

const getFileIcon = (tipo) => {
  if (!tipo) return 'insert_drive_file'

  if (tipo.includes('pdf')) return 'picture_as_pdf'
  if (tipo.includes('word') || tipo.includes('doc')) return 'description'
  if (tipo.includes('excel') || tipo.includes('xls')) return 'table_chart'
  if (tipo.includes('image')) return 'image'
  if (tipo.includes('zip') || tipo.includes('rar')) return 'folder_zip'

  return 'insert_drive_file'
}

// Detalles
const viewComunicadoDetail = (comunicado) => {
  selectedComunicado.value = comunicado
  dialogs.value.comunicado = true
}

const viewAgenteDetail = (agente) => {
  selectedAgente.value = agente
  dialogs.value.agente = true
}

// Funciones de acción
const downloadAdjunto = (adjunto) => {
  $q.notify({
    type: 'info',
    message: `Descargando: ${adjunto.nombre}`,
    position: 'top'
  })
  // Implementar lógica de descarga
}


// Utilidades
const formatDate = (date) => {
  if (!date) return 'N/A'
  return new Date(date).toLocaleDateString('es-PE', {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  })
}

// Inicialización
let observer = null

onMounted(() => {
  // Cargar datos iniciales
  Promise.all([
    loadComunicados(),
    loadAgentesEconomicos()
  ]).catch(err => {
    console.error('Error loading initial data:', err)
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
})
</script>

<style scoped>
/* Estilos simplificados para solo visualización */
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
}

/* Estilos de tarjetas */
.stat-card {
  border-radius: 12px;
  transition: transform 0.3s;
}

.stat-card:hover {
  transform: translateY(-5px);
}

.filter-card {
  border-radius: 12px;
}

.contact-card {
  border-radius: 12px;
  height: 100%;
}

/* Footer */
.footer {
  background: linear-gradient(135deg, #1a237e 0%, #0d47a1 100%);
}

.footer-description {
  opacity: 0.9;
  line-height: 1.6;
}

/* Modal */
.detail-dialog {
  border-radius: 12px;
}

.comunicado-content {
  white-space: pre-line;
  line-height: 1.6;
}

/* Paginación */
.q-pagination {
  margin-top: 30px;
}

/* Estados vacíos */
.empty-state {
  padding: 60px 20px;
}

.loading-container {
  padding: 60px 20px;
}

/* Responsive */
@media (max-width: 768px) {
  .section-content {
    padding: 40px 0;
  }

  .hero-section {
    padding: 40px 20px !important;
  }
}
</style>
