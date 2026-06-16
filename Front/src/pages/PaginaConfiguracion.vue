<template>
  <q-page class="page-wrapper">
    <div class="fade-in-up" style="margin-bottom: 24px;">
      <div class="page-title">Configuración</div>
      <div class="page-subtitle">Preferencias del sistema</div>
    </div>
    <div class="row q-col-gutter-md">
      <div class="col-12 col-lg-8">
        <q-card flat class="content-card fade-in-up delay-1 q-mb-md" v-for="group in settingsGroups" :key="group.title">
          <div class="content-card__header"><div class="content-card__title">{{ group.title }}</div></div>
          <q-card-section>
            <div v-for="item in group.items" :key="item.label" style="display: flex; align-items: center; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid rgba(255,255,255,0.05);">
              <div>
                <div style="font-size: 14px; color: rgba(255,255,255,0.85); font-weight: 500;">{{ item.label }}</div>
                <div style="font-size: 12px; color: rgba(255,255,255,0.4);">{{ item.description }}</div>
              </div>
              <q-toggle v-model="item.value" color="indigo" />
            </div>
          </q-card-section>
        </q-card>
        <div class="fade-in-up delay-3" style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 8px;">
          <q-btn class="btn-outline-light" flat label="Restaurar valores" />
          <q-btn class="btn-gradient" unelevated label="Guardar cambios" icon="save" />
        </div>
      </div>
    </div>
  </q-page>
</template>
<script setup>
import { reactive } from 'vue'
const settingsGroups = reactive([
  {
    title: 'Notificaciones',
    items: [
      { label:'Notificaciones por email', description:'Recibe alertas importantes por correo', value:true },
    ]
  },
  {
    title: 'Privacidad',
    items: [
      { label:'Perfil público',    description:'Muestra tu perfil a otros usuarios',    value:false },
      { label:'Historial de accesos', description:'Guarda registro de inicios de sesión', value:true },
    ]
  },
  {
    title: 'Apariencia',
    items: [
      { label:'Modo oscuro',   description:'Usar tema oscuro (activo por defecto)',  value:true },
      { label:'Animaciones',   description:'Habilitar animaciones de transición',    value:true },
    ]
  },
])
</script>
