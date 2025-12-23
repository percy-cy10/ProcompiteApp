<template>
  <div class="publish-page q-pa-md">
    <div class="text-h4 q-mb-md">Publicar Convocatoria</div>
    <q-card>
      <q-card-section>
        <div class="text-h6 q-mb-sm">{{ convocatoria.titulo }}</div>
        <div class="text-caption q-mb-md">ID: {{ convocatoria.id }}</div>

        <div class="q-mb-lg">
          <p>¿Estás seguro de que deseas publicar esta convocatoria?</p>
          <p class="text-negative">Una vez publicada, los usuarios podrán presentar planes de negocio.</p>
        </div>

        <q-form @submit="onPublish" class="q-gutter-md">
          <q-input
            v-model="form.fecha_publicacion"
            label="Fecha de publicación"
            type="date"
            outlined
            required
          />

          <q-input
            v-model="form.notas"
            label="Notas internas"
            type="textarea"
            outlined
            rows="3"
          />

          <div class="row justify-end q-gutter-md">
            <q-btn
              label="Cancelar"
              :to="{ name: 'convocatorias.show', params: { id: convocatoria.id } }"
              flat
            />
            <q-btn
              label="Publicar"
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
