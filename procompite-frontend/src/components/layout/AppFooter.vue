<!-- filepath: c:\laragon\www\procompite-app\procompite-frontend\src\components\layout\AppFooter.vue -->
<template>
  <q-footer elevated class="app-footer">
    <q-toolbar class="app-footer__toolbar">
      <div class="app-footer__content">
        <p class="app-footer__text">
          © {{ currentYear }} ProCompite. Todos los derechos reservados.
        </p>
      </div>

      <div class="app-footer__links">
        <a href="#" class="app-footer__link">Privacidad</a>
        <a href="#" class="app-footer__link">Términos</a>
        <a href="#" class="app-footer__link">Contacto</a>
      </div>
    </q-toolbar>
  </q-footer>
</template>

<script setup>
import { ref} from 'vue'

const currentYear = ref(new Date().getFullYear())
</script>

<style scoped lang="scss">
.app-footer {
  background-color: #f5f5f5;
  border-top: 1px solid #e0e0e0;

  &__toolbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 16px 20px;
  }

  &__content {
    flex: 1;
  }

  &__text {
    margin: 0;
    font-size: 12px;
    color: #999;
  }

  &__links {
    display: flex;
    gap: 24px;
  }

  &__link {
    font-size: 12px;
    color: #666;
    text-decoration: none;
    transition: color 0.3s ease;

    &:hover {
      color: #1976d2;
    }
  }
}
</style>
