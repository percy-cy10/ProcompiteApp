<template>
  <div class="dashboard-page q-pa-lg">
    <div class="text-h5 q-mb-lg">Dashboard Principal</div>

    <!-- Tarjetas de estadísticas -->
    <div class="row q-col-gutter-md q-mb-lg">
      <div class="col-12 col-sm-6 col-md-3">
        <q-card class="stat-card">
          <q-card-section>
            <div class="text-h6">Convocatorias</div>
            <div class="text-h4 text-primary">12</div>
            <div class="text-caption text-grey-6">Activas</div>
          </q-card-section>
        </q-card>
      </div>
      <div class="col-12 col-sm-6 col-md-3">
        <q-card class="stat-card">
          <q-card-section>
            <div class="text-h6">AEO</div>
            <div class="text-h4 text-green">48</div>
            <div class="text-caption text-grey-6">Registrados</div>
          </q-card-section>
        </q-card>
      </div>
      <div class="col-12 col-sm-6 col-md-3">
        <q-card class="stat-card">
          <q-card-section>
            <div class="text-h6">Proyectos</div>
            <div class="text-h4 text-orange">156</div>
            <div class="text-caption text-grey-6">En evaluación</div>
          </q-card-section>
        </q-card>
      </div>
      <div class="col-12 col-sm-6 col-md-3">
        <q-card class="stat-card">
          <q-card-section>
            <div class="text-h6">Usuarios</div>
            <div class="text-h4 text-blue">24</div>
            <div class="text-caption text-grey-6">Activos</div>
          </q-card-section>
        </q-card>
      </div>
    </div>

    <!-- Contenido principal -->
    <q-card>
      <q-card-section>
        <div class="text-h6">Bienvenido al Sistema PROCOMPITE</div>
        <div class="text-body1 q-mt-md">
          Este es el panel de control principal del sistema. Desde aquí puedes gestionar:
        </div>
        <q-list class="q-mt-md">
          <q-item>
            <q-item-section avatar>
              <q-icon name="check" color="green" />
            </q-item-section>
            <q-item-section>
              Convocatorias y proyectos
            </q-item-section>
          </q-item>
          <q-item>
            <q-item-section avatar>
              <q-icon name="check" color="green" />
            </q-item-section>
            <q-item-section>
              AEO (Agentes de Extensión Organizacional)
            </q-item-section>
          </q-item>
          <q-item>
            <q-item-section avatar>
              <q-icon name="check" color="green" />
            </q-item-section>
            <q-item-section>
              Procesos de evaluación
            </q-item-section>
          </q-item>
          <q-item>
            <q-item-section avatar>
              <q-icon name="check" color="green" />
            </q-item-section>
            <q-item-section>
              Configuración del sistema
            </q-item-section>
          </q-item>
        </q-list>
      </q-card-section>
    </q-card>
  </div>
</template>

<script setup>
// Lógica del dashboard
</script>

<style scoped>
.dashboard-page {
  max-width: 1200px;
  margin: 0 auto;
}

.stat-card {
  border-radius: 12px;
  transition: transform 0.3s ease;
}

.stat-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 20px rgba(0,0,0,0.1);
}

.text-green {
  color: #4caf50;
}

.text-orange {
  color: #ff9800;
}

.text-blue {
  color: #2196f3;
}
</style>
