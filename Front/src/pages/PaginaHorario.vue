<template>
  <q-page class="page-wrapper">
    <div class="fade-in-up" style="margin-bottom: 24px;">
      <div class="page-title">Horarios</div>
      <div class="page-subtitle">Distribución de clases semanales</div>
    </div>
    <q-card flat class="content-card fade-in-up delay-1">
      <q-card-section>
        <div style="overflow-x: auto;">
          <table style="width: 100%; border-collapse: collapse;">
            <thead>
              <tr>
                <th style="padding: 12px 16px; color: rgba(255,255,255,0.4); font-size: 12px; text-align: left; border-bottom: 1px solid rgba(255,255,255,0.08);">Hora</th>
                <th v-for="d in days" :key="d" style="padding: 12px 16px; color: rgba(255,255,255,0.4); font-size: 12px; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.08);">{{ d }}</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="(row, ri) in schedule" :key="ri">
                <td style="padding: 10px 16px; font-size: 13px; color: rgba(255,255,255,0.5); white-space: nowrap; border-bottom: 1px solid rgba(255,255,255,0.04);">{{ row.time }}</td>
                <td v-for="(cell, ci) in row.cells" :key="ci" style="padding: 8px; border-bottom: 1px solid rgba(255,255,255,0.04);">
                  <div v-if="cell" :style="`background: ${cell.color}22; border-left: 3px solid ${cell.color}; border-radius: 6px; padding: 8px 10px;`">
                    <div style="font-size: 13px; font-weight: 600; color: #fff;">{{ cell.subject }}</div>
                    <div style="font-size: 11px; color: rgba(255,255,255,0.5);">{{ cell.room }}</div>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </q-card-section>
    </q-card>
  </q-page>
</template>
<script setup>
const days = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes']
const schedule = [
  { time: '07:00 – 08:00', cells: [{ subject: 'Matemáticas', room: 'Aula 101', color: '#6366f1' }, null, { subject: 'Matemáticas', room: 'Aula 101', color: '#6366f1' }, null, { subject: 'Matemáticas', room: 'Aula 101', color: '#6366f1' }] },
  { time: '08:00 – 09:00', cells: [null, { subject: 'Física', room: 'Lab 02', color: '#06b6d4' }, null, { subject: 'Física', room: 'Lab 02', color: '#06b6d4' }, null] },
  { time: '09:00 – 10:00', cells: [{ subject: 'Química', room: 'Lab 01', color: '#10b981' }, null, { subject: 'Química', room: 'Lab 01', color: '#10b981' }, null, { subject: 'Química', room: 'Lab 01', color: '#10b981' }] },
  { time: '10:00 – 11:00', cells: [null, { subject: 'Historia', room: 'Aula 203', color: '#f59e0b' }, null, { subject: 'Historia', room: 'Aula 203', color: '#f59e0b' }, null] },
  { time: '11:00 – 12:00', cells: [{ subject: 'Literatura', room: 'Aula 105', color: '#ec4899' }, null, { subject: 'Literatura', room: 'Aula 105', color: '#ec4899' }, null, { subject: 'Literatura', room: 'Aula 105', color: '#ec4899' }] },
  { time: '14:00 – 15:00', cells: [null, { subject: 'Ed. Física', room: 'Patio', color: '#f97316' }, null, { subject: 'Ed. Física', room: 'Patio', color: '#f97316' }, null] },
]
</script>
