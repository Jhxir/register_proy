<template>
  <div class="notfound-bg">
    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>

    <div class="notfound-content fade-in-up">
      <div class="notfound-code">404</div>
      <div class="notfound-title">Página no encontrada</div>
      <div class="notfound-sub">La página que buscas no existe o fue movida.</div>
      <div style="display:flex;gap:12px;justify-content:center;margin-top:32px;flex-wrap:wrap;">
        <q-btn class="btn-gradient" unelevated icon="home" label="Ir al Dashboard" to="/" no-caps style="border-radius:12px;padding:10px 24px;" />
        <q-btn class="btn-outline-light" flat icon="arrow_back" label="Volver" no-caps style="border-radius:12px;padding:10px 24px;" @click="$router.back()" />
      </div>
    </div>
  </div>
</template>

<style scoped>
.notfound-bg {
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  background: linear-gradient(135deg, #0d1117 0%, #0f172a 50%, #1a1f35 100%);
  padding: 24px;
  position: relative;
  overflow: hidden;
  text-align: center;
}

.blob {
  position: absolute;
  border-radius: 50%;
  filter: blur(80px);
  pointer-events: none;
}
.blob-1 { width: 500px; height: 500px; background: rgba(99,102,241,0.12); top: -150px; left: -150px; }
.blob-2 { width: 400px; height: 400px; background: rgba(236,72,153,0.08); bottom: -100px; right: -100px; }

.notfound-content { position: relative; z-index: 1; }

.notfound-code {
  font-size: clamp(120px, 20vw, 200px);
  font-weight: 900;
  line-height: 1;
  background: linear-gradient(135deg, #6366f1, #ec4899);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
  margin-bottom: 16px;
}

.notfound-title {
  font-size: clamp(24px, 4vw, 36px);
  font-weight: 700;
  color: #fff;
  margin-bottom: 12px;
}

.notfound-sub {
  font-size: 16px;
  color: rgba(255,255,255,0.4);
}
</style>
