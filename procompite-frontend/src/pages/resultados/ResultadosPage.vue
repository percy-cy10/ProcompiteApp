<template>
  <div class="dev-page">
    <div class="dev-card">

      <!-- Icono -->
      <q-icon
        name="engineering"
        size="80px"
        color="primary"
        class="engineer-icon"
      />

      <!-- Título -->
      <div class="text-h4 q-mt-md">
        Sección en desarrollo
      </div>

      <!-- Texto institucional -->
      <div class="text-subtitle1 text-grey-7 q-mt-sm">
        El equipo de <strong>PROCOMPITE</strong> se encuentra codificando esta funcionalidad
      </div>

      <!-- Editor -->
      <div class="code-editor q-mt-lg">
        <pre><code v-html="displayedCode"></code></pre>
      </div>

      <!-- Estado -->
      <div class="status-text">
        Codificando<span class="cursor">|</span>
      </div>

    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'

const fullCode = `
function desarrollarModulo() {
  const estado = 'en desarrollo'

  if (estado === 'en desarrollo') {
    iniciarConstruccion()
    validarProcesos()
    desplegarSistema()
  }
}

desarrollarModulo()
`

const displayedCode = ref('')
let index = 0

onMounted(() => {
  const interval = setInterval(() => {
    displayedCode.value += fullCode[index]
    index++
    if (index >= fullCode.length) {
      clearInterval(interval)
    }
  }, 40) // velocidad de escritura
})
</script>

<style scoped>
.dev-page {
  min-height: auto;
  display: flex;
  align-items: center;
  justify-content: center;
  background: linear-gradient(180deg, #f8fafc, #ffffff);
}

.dev-card {
  max-width: auto;
  width: 100%;
  padding: 48px;
  text-align: center;
  background: #ffffff;
  border-radius: 16px;
  box-shadow: 0 10px 28px rgba(0, 0, 0, 0.08);
}

/* Icono flotante */
.engineer-icon {
  animation: float 3s ease-in-out infinite;
}

/* Editor estilo IDE */
.code-editor {
  background: #0f172a;
  color: #e5e7eb;
  border-radius: 12px;
  padding: 22px;
  text-align: left;
  font-family: 'Courier New', monospace;
  font-size: 14px;
  max-height: auto;
  overflow-y: auto;
}

.code-editor pre {
  margin: 0;
  white-space: pre-wrap;
}

/* Estado */
.status-text {
  margin-top: 16px;
  font-family: monospace;
  color: #475569;
}

/* Cursor */
.cursor {
  animation: blink 1s infinite;
}

/* Animaciones */
@keyframes blink {
  0%, 50% { opacity: 1 }
  51%, 100% { opacity: 0 }
}

@keyframes float {
  0% { transform: translateY(0); }
  50% { transform: translateY(-6px); }
  100% { transform: translateY(0); }
}
</style>
