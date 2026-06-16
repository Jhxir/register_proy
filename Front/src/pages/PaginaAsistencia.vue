<template>
  <q-page class="page-wrapper">
    <div class="fade-in-up" style="margin-bottom: 24px;">
      <div class="page-title">Asistencia</div>
      <div class="page-subtitle">Control de asistencia general</div>
    </div>
    <q-card flat class="content-card fade-in-up delay-1">
      <q-table :rows="students" :columns="cols" row-key="id" flat dark class="custom-table"
        hide-bottom :rows-per-page-options="[]">
        <template #body-cell-attendance="props">
          <q-td :props="props">
            <div class="progress-bar-wrap" style="width: 80px; display: inline-block; margin-right: 8px;">
              <div class="progress-fill" :style="{ width: props.row.attendance + '%' }"></div>
            </div>
            {{ props.row.attendance }}%
          </q-td>
        </template>
      </q-table>
    </q-card>
  </q-page>
</template>
<script setup>
import { students } from 'src/data/mock.js'
const cols = [
  { name: 'name',       label: 'Estudiante', field: 'name',       align: 'left' },
  { name: 'code',       label: 'Código',     field: 'code',       align: 'left' },
  { name: 'attendance', label: 'Asistencia', field: 'attendance', align: 'left' },
]
</script>
