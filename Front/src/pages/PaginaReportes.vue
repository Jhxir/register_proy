<template>
  <q-page class="page-wrapper">
    <div class="fade-in-up" style="margin-bottom: 24px;">
      <div class="page-title">Reportes</div>
      <div class="page-subtitle">Vista previa de datos del sistema</div>
    </div>

    <!-- Reporte de Calificaciones -->
    <q-card flat class="content-card fade-in-up delay-1 q-mb-md">
      <div class="content-card__header">
        <div style="display:flex;align-items:center;gap:12px;">
          <div style="width:40px;height:40px;border-radius:10px;background:#6366f122;display:flex;align-items:center;justify-content:center;">
            <q-icon name="grade" color="indigo-4" size="20px" />
          </div>
          <div>
            <div class="content-card__title">Calificaciones</div>
            <div style="font-size:12px;color:rgba(255,255,255,0.4);">Notas por estudiante y curso</div>
          </div>
        </div>
        <q-btn flat dense size="sm" :icon="open.grades ? 'expand_less' : 'expand_more'"
          :label="open.grades ? 'Ocultar' : 'Ver reporte'"
          color="indigo-4" @click="toggle('grades')" />
      </div>
      <q-slide-transition>
        <div v-if="open.grades">
          <q-card-section style="padding-top:0;">
            <div v-if="loading.grades" style="text-align:center;padding:32px;">
              <q-spinner-dots color="indigo" size="32px" />
            </div>
            <q-table v-else :rows="data.grades" :columns="colsGrades" row-key="id"
              flat dark class="custom-table" hide-bottom :rows-per-page-options="[]">
              <template #no-data>
                <div style="width:100%;text-align:center;padding:32px;color:rgba(255,255,255,0.3);">
                  Sin calificaciones registradas
                </div>
              </template>
              <template #body-cell-final_grade="props">
                <q-td :props="props">
                  <span style="font-weight:700;" :style="{color:gpaColor(props.row.final_grade)}">
                    {{ props.row.final_grade ?? '—' }}
                  </span>
                </q-td>
              </template>
            </q-table>
          </q-card-section>
        </div>
      </q-slide-transition>
    </q-card>

    <!-- Reporte de Asistencia -->
    <q-card flat class="content-card fade-in-up delay-2 q-mb-md">
      <div class="content-card__header">
        <div style="display:flex;align-items:center;gap:12px;">
          <div style="width:40px;height:40px;border-radius:10px;background:#10b98122;display:flex;align-items:center;justify-content:center;">
            <q-icon name="fact_check" color="green-4" size="20px" />
          </div>
          <div>
            <div class="content-card__title">Asistencia</div>
            <div style="font-size:12px;color:rgba(255,255,255,0.4);">Porcentaje de asistencia por estudiante</div>
          </div>
        </div>
        <q-btn flat dense size="sm" :icon="open.attendance ? 'expand_less' : 'expand_more'"
          :label="open.attendance ? 'Ocultar' : 'Ver reporte'"
          color="green-4" @click="toggle('attendance')" />
      </div>
      <q-slide-transition>
        <div v-if="open.attendance">
          <q-card-section style="padding-top:0;">
            <div v-if="loading.attendance" style="text-align:center;padding:32px;">
              <q-spinner-dots color="green" size="32px" />
            </div>
            <q-table v-else :rows="data.attendance" :columns="colsAttendance" row-key="student_id"
              flat dark class="custom-table" hide-bottom :rows-per-page-options="[]">
              <template #no-data>
                <div style="width:100%;text-align:center;padding:32px;color:rgba(255,255,255,0.3);">
                  Sin registros de asistencia
                </div>
              </template>
              <template #body-cell-pct="props">
                <q-td :props="props">
                  <div style="display:flex;align-items:center;gap:10px;">
                    <div class="progress-bar-wrap" style="width:80px;">
                      <div class="progress-fill" :style="{width:props.row.pct+'%', background: props.row.pct>=80?'#10b981':props.row.pct>=60?'#f59e0b':'#ef4444'}"></div>
                    </div>
                    <span style="font-weight:600;" :style="{color: props.row.pct>=80?'#10b981':props.row.pct>=60?'#f59e0b':'#ef4444'}">
                      {{ props.row.pct }}%
                    </span>
                  </div>
                </q-td>
              </template>
            </q-table>
          </q-card-section>
        </div>
      </q-slide-transition>
    </q-card>

    <!-- Rendimiento Académico -->
    <q-card flat class="content-card fade-in-up delay-3 q-mb-md">
      <div class="content-card__header">
        <div style="display:flex;align-items:center;gap:12px;">
          <div style="width:40px;height:40px;border-radius:10px;background:#ec489922;display:flex;align-items:center;justify-content:center;">
            <q-icon name="trending_up" color="pink-4" size="20px" />
          </div>
          <div>
            <div class="content-card__title">Rendimiento Académico</div>
            <div style="font-size:12px;color:rgba(255,255,255,0.4);">Promedio general por curso</div>
          </div>
        </div>
        <q-btn flat dense size="sm" :icon="open.performance ? 'expand_less' : 'expand_more'"
          :label="open.performance ? 'Ocultar' : 'Ver reporte'"
          color="pink-4" @click="toggle('performance')" />
      </div>
      <q-slide-transition>
        <div v-if="open.performance">
          <q-card-section style="padding-top:0;">
            <div v-if="loading.performance" style="text-align:center;padding:32px;">
              <q-spinner-dots color="pink" size="32px" />
            </div>
            <div v-else-if="!data.performance.length" style="text-align:center;padding:32px;color:rgba(255,255,255,0.3);">
              Sin datos de rendimiento
            </div>
            <div v-else style="display:flex;flex-direction:column;gap:14px;padding:8px 0;">
              <div v-for="c in data.performance" :key="c.id">
                <div style="display:flex;justify-content:space-between;margin-bottom:6px;">
                  <span style="font-size:13px;color:rgba(255,255,255,0.8);">{{ c.name }}</span>
                  <span style="font-size:13px;font-weight:700;" :style="{color:gpaColor(c.avg)}">
                    {{ c.avg ?? '—' }}
                  </span>
                </div>
                <div class="progress-bar-wrap">
                  <div class="progress-fill" :style="{width:(c.avg ? c.avg/20*100 : 0)+'%', background:`linear-gradient(90deg,${gpaColor(c.avg)},${gpaColor(c.avg)}99)`}"></div>
                </div>
              </div>
            </div>
          </q-card-section>
        </div>
      </q-slide-transition>
    </q-card>

    <!-- Reporte de Docentes -->
    <q-card flat class="content-card fade-in-up delay-4 q-mb-md">
      <div class="content-card__header">
        <div style="display:flex;align-items:center;gap:12px;">
          <div style="width:40px;height:40px;border-radius:10px;background:#06b6d422;display:flex;align-items:center;justify-content:center;">
            <q-icon name="person" color="cyan-4" size="20px" />
          </div>
          <div>
            <div class="content-card__title">Docentes</div>
            <div style="font-size:12px;color:rgba(255,255,255,0.4);">Carga académica por docente</div>
          </div>
        </div>
        <q-btn flat dense size="sm" :icon="open.teachers ? 'expand_less' : 'expand_more'"
          :label="open.teachers ? 'Ocultar' : 'Ver reporte'"
          color="cyan-4" @click="toggle('teachers')" />
      </div>
      <q-slide-transition>
        <div v-if="open.teachers">
          <q-card-section style="padding-top:0;">
            <div v-if="loading.teachers" style="text-align:center;padding:32px;">
              <q-spinner-dots color="cyan" size="32px" />
            </div>
            <q-table v-else :rows="data.teachers" :columns="colsTeachers" row-key="id"
              flat dark class="custom-table" hide-bottom :rows-per-page-options="[]">
              <template #no-data>
                <div style="width:100%;text-align:center;padding:32px;color:rgba(255,255,255,0.3);">
                  Sin docentes registrados
                </div>
              </template>
              <template #body-cell-status="props">
                <q-td :props="props">
                  <span :class="props.row.status==='active'?'badge-active':'badge-inactive'">
                    {{ props.row.status==='active'?'Activo':'Inactivo' }}
                  </span>
                </q-td>
              </template>
            </q-table>
          </q-card-section>
        </div>
      </q-slide-transition>
    </q-card>

    <!-- Inscripciones Nuevas -->
    <q-card flat class="content-card fade-in-up delay-5 q-mb-md">
      <div class="content-card__header">
        <div style="display:flex;align-items:center;gap:12px;">
          <div style="width:40px;height:40px;border-radius:10px;background:#8b5cf622;display:flex;align-items:center;justify-content:center;">
            <q-icon name="person_add" color="purple-4" size="20px" />
          </div>
          <div>
            <div class="content-card__title">Estudiantes Registrados</div>
            <div style="font-size:12px;color:rgba(255,255,255,0.4);">Listado completo de estudiantes</div>
          </div>
        </div>
        <q-btn flat dense size="sm" :icon="open.students ? 'expand_less' : 'expand_more'"
          :label="open.students ? 'Ocultar' : 'Ver reporte'"
          color="purple-4" @click="toggle('students')" />
      </div>
      <q-slide-transition>
        <div v-if="open.students">
          <q-card-section style="padding-top:0;">
            <div v-if="loading.students" style="text-align:center;padding:32px;">
              <q-spinner-dots color="purple" size="32px" />
            </div>
            <q-table v-else :rows="data.students" :columns="colsStudents" row-key="id"
              flat dark class="custom-table" hide-bottom :rows-per-page-options="[]">
              <template #no-data>
                <div style="width:100%;text-align:center;padding:32px;color:rgba(255,255,255,0.3);">
                  Sin estudiantes registrados
                </div>
              </template>
              <template #body-cell-status="props">
                <q-td :props="props">
                  <span :class="props.row.status==='active'?'badge-active':props.row.status==='pending'?'badge-pending':'badge-inactive'">
                    {{ props.row.status==='active'?'Activo':props.row.status==='pending'?'Pendiente':'Inactivo' }}
                  </span>
                </q-td>
              </template>
            </q-table>
          </q-card-section>
        </div>
      </q-slide-transition>
    </q-card>

  </q-page>
</template>

<script setup>
import { reactive } from 'vue'
import { useQuasar } from 'quasar'
import { gradeApi, attendanceApi, courseApi, teacherApi, studentApi } from 'src/services/api.js'

const $q = useQuasar()

const open = reactive({ grades: false, attendance: false, performance: false, teachers: false, students: false })
const loading = reactive({ grades: false, attendance: false, performance: false, teachers: false, students: false })
const data = reactive({ grades: [], attendance: [], performance: [], teachers: [], students: [] })

async function toggle(key) {
  open[key] = !open[key]
  if (open[key] && !data[key].length) await load(key)
}

async function load(key) {
  loading[key] = true
  try {
    if (key === 'grades') {
      const { data: d } = await gradeApi.list()
      data.grades = d
    } else if (key === 'attendance') {
      const { data: d } = await attendanceApi.list()
      const map = {}
      d.forEach(r => {
        if (!map[r.student_id]) map[r.student_id] = { student_id: r.student_id, name: r.student?.name ?? '—', code: r.student?.code ?? '—', total: 0, present: 0 }
        map[r.student_id].total++
        if (r.status === 'present') map[r.student_id].present++
      })
      data.attendance = Object.values(map).map(s => ({ ...s, pct: s.total ? Math.round(s.present / s.total * 100) : 0 }))
    } else if (key === 'performance') {
      const { data: d } = await courseApi.list()
      data.performance = d.map(c => ({ id: c.id, name: c.name, avg: c.avg_grade ?? null }))
    } else if (key === 'teachers') {
      const { data: d } = await teacherApi.list()
      data.teachers = d
    } else if (key === 'students') {
      const { data: d } = await studentApi.list({ per_page: 100 })
      data.students = d.data ?? d
    }
  } catch {
    $q.notify({ type: 'negative', message: 'Error al cargar el reporte', position: 'top-right' })
  } finally {
    loading[key] = false
  }
}

function gpaColor(g) {
  if (g == null) return 'rgba(255,255,255,0.4)'
  if (g >= 14) return '#10b981'
  if (g >= 11) return '#6366f1'
  if (g >= 8)  return '#f59e0b'
  return '#ef4444'
}

const colsGrades = [
  { name:'student',     label:'Estudiante', field: r => r.student?.name ?? '—', align:'left' },
  { name:'course',      label:'Curso',      field: r => r.course?.name  ?? '—', align:'left' },
  { name:'grade1',      label:'Nota 1',     field:'grade1',      align:'center' },
  { name:'grade2',      label:'Nota 2',     field:'grade2',      align:'center' },
  { name:'final_grade', label:'Promedio',   field:'final_grade', align:'center', sortable:true },
]

const colsAttendance = [
  { name:'name',  label:'Estudiante', field:'name', align:'left' },
  { name:'code',  label:'Código',     field:'code', align:'left' },
  { name:'total', label:'Clases',     field:'total', align:'center' },
  { name:'pct',   label:'Asistencia', field:'pct',  align:'left' },
]

const colsTeachers = [
  { name:'name',          label:'Docente',   field:'name',          align:'left' },
  { name:'subject',       label:'Materia',   field:'subject',       align:'left' },
  { name:'courses_count', label:'Cursos',    field:'courses_count', align:'center' },
  { name:'status',        label:'Estado',    field:'status',        align:'center' },
]

const colsStudents = [
  { name:'name',   label:'Estudiante', field:'name',   align:'left' },
  { name:'code',   label:'Código',     field:'code',   align:'left' },
  { name:'email',  label:'Email',      field:'email',  align:'left' },
  { name:'career', label:'Carrera',    field:'career', align:'left' },
  { name:'status', label:'Estado',     field:'status', align:'center' },
]
</script>
