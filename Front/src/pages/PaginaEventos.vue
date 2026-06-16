<template>
  <q-page class="page-wrapper">
    <div class="fade-in-up" style="margin-bottom: 24px;">
      <div class="page-title">Eventos</div>
      <div class="page-subtitle">Calendario de actividades académicas</div>
    </div>
    <div class="row q-col-gutter-md">
      <div class="col-12 col-lg-8 fade-in-up delay-1">
        <q-card flat class="content-card">
          <div class="content-card__header"><div class="content-card__title">Próximos Eventos</div></div>
          <q-card-section>
            <div v-for="e in events" :key="e.id" style="display: flex; gap: 16px; align-items: center; padding: 14px 0; border-bottom: 1px solid rgba(255,255,255,0.05);">
              <div :style="`min-width: 52px; height: 52px; border-radius: 12px; background: ${e.color}22; border: 1px solid ${e.color}44; display: flex; flex-direction: column; align-items: center; justify-content: center;`">
                <div :style="`font-size: 18px; font-weight: 800; color: ${e.color};`">{{ e.day }}</div>
                <div style="font-size: 10px; color: rgba(255,255,255,0.4); text-transform: uppercase;">{{ e.month }}</div>
              </div>
              <div style="flex: 1;">
                <div style="font-size: 15px; font-weight: 600; color: #fff;">{{ e.title }}</div>
                <div style="font-size: 12px; color: rgba(255,255,255,0.4);">{{ e.description }}</div>
              </div>
              <div style="text-align: right;">
                <div style="font-size: 12px; color: rgba(255,255,255,0.5);">{{ e.time }}</div>
                <span :class="`badge-${e.type}`" style="font-size: 10px; padding: 2px 8px;">{{ e.typeLabel }}</span>
              </div>
            </div>
          </q-card-section>
        </q-card>
      </div>
      <div class="col-12 col-lg-4 fade-in-up delay-2">
        <q-card flat class="content-card">
          <div class="content-card__header"><div class="content-card__title">Resumen</div></div>
          <q-card-section>
            <div v-for="s in summary" :key="s.label" style="display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid rgba(255,255,255,0.05);">
              <span style="font-size: 14px; color: rgba(255,255,255,0.6);">{{ s.label }}</span>
              <span style="font-size: 14px; font-weight: 700;" :style="`color: ${s.color};`">{{ s.value }}</span>
            </div>
          </q-card-section>
        </q-card>
      </div>
    </div>
  </q-page>
</template>
<script setup>
const events = [
  { id:1, day:'05', month:'Jun', title:'Exámenes Parciales',        description:'Primer período 2025',    time:'07:00 – 17:00', color:'#ef4444', type:'danger',  typeLabel:'Urgente' },
  { id:2, day:'10', month:'Jun', title:'Reunión de Docentes',       description:'Sala de conferencias',   time:'15:00 – 17:00', color:'#6366f1', type:'active',  typeLabel:'Confirmado' },
  { id:3, day:'15', month:'Jun', title:'Día del Estudiante',        description:'Actividades especiales', time:'Todo el día',   color:'#ec4899', type:'pending', typeLabel:'Planificado' },
  { id:4, day:'20', month:'Jun', title:'Entrega de Calificaciones', description:'Portal de notas abierto',time:'08:00',         color:'#10b981', type:'active',  typeLabel:'Confirmado' },
  { id:5, day:'28', month:'Jun', title:'Clausura del Período',      description:'Acto de cierre',         time:'10:00',         color:'#f59e0b', type:'pending', typeLabel:'Planificado' },
]
const summary = [
  { label:'Eventos este mes', value:'8',  color:'#6366f1' },
  { label:'Confirmados',      value:'5',  color:'#10b981' },
  { label:'Pendientes',       value:'3',  color:'#f59e0b' },
  { label:'Participantes',    value:'240',color:'#06b6d4' },
]
</script>
