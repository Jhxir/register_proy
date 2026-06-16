<template>
  <q-page class="page-wrapper">

    <!-- Back -->
    <q-btn flat icon="arrow_back" label="Estudiantes" color="grey-5" style="margin-bottom:20px;" to="/students" />

    <!-- Loading -->
    <div v-if="loading" class="row q-col-gutter-md">
      <div class="col-12 col-lg-4">
        <q-card flat class="content-card" style="height:280px;">
          <q-card-section>
            <q-skeleton type="circle" size="80px" dark style="margin:0 auto 16px;" />
            <q-skeleton type="text" dark style="width:60%;margin:0 auto 8px;" />
            <q-skeleton type="text" dark style="width:40%;margin:0 auto;" />
          </q-card-section>
        </q-card>
      </div>
    </div>

    <div v-else-if="student" class="row q-col-gutter-md fade-in-up">

      <!-- Profile Card -->
      <div class="col-12 col-lg-4">
        <q-card flat class="content-card">
          <q-card-section style="text-align:center;padding:32px 24px;">
            <q-avatar size="88px" style="background:linear-gradient(135deg,#6366f1,#ec4899);font-size:28px;font-weight:800;color:#fff;margin-bottom:16px;">
              {{ student.avatar }}
            </q-avatar>
            <div style="font-size:20px;font-weight:700;color:#fff;">{{ student.name }}</div>
            <div style="font-size:14px;color:rgba(255,255,255,0.4);margin-top:4px;">{{ student.code }}</div>
            <div style="margin-top:12px;">
              <span :class="statusBadge(student.status)" style="font-size:13px;">{{ statusLabel(student.status) }}</span>
            </div>

            <div class="row q-col-gutter-sm q-mt-lg">
              <div class="col-4" v-for="s in miniStats" :key="s.label">
                <div style="background:rgba(255,255,255,0.04);border-radius:12px;padding:12px 8px;border:1px solid rgba(255,255,255,0.06);">
                  <div style="font-size:18px;font-weight:800;" :style="`color:${s.color};`">{{ s.value }}</div>
                  <div style="font-size:10px;color:rgba(255,255,255,0.4);margin-top:2px;">{{ s.label }}</div>
                </div>
              </div>
            </div>
          </q-card-section>

          <!-- Contact info -->
          <q-separator dark style="opacity:0.08;" />
          <q-card-section>
            <div v-for="info in contactInfo" :key="info.label" style="display:flex;align-items:center;gap:10px;padding:8px 0;border-bottom:1px solid rgba(255,255,255,0.04);">
              <q-icon :name="info.icon" color="indigo-4" size="16px" style="flex-shrink:0;" />
              <div>
                <div style="font-size:11px;color:rgba(255,255,255,0.3);text-transform:uppercase;letter-spacing:0.8px;">{{ info.label }}</div>
                <div style="font-size:13px;color:rgba(255,255,255,0.8);margin-top:1px;">{{ info.value || '—' }}</div>
              </div>
            </div>
          </q-card-section>
        </q-card>
      </div>

      <!-- Right panels -->
      <div class="col-12 col-lg-8">

        <!-- Courses enrolled -->
        <q-card flat class="content-card q-mb-md">
          <div class="content-card__header">
            <div class="content-card__title">Cursos Matriculados</div>
            <q-badge color="indigo" :label="student.courses?.length ?? 0" />
          </div>
          <q-card-section v-if="student.courses?.length">
            <div class="row q-col-gutter-sm">
              <div class="col-12 col-sm-6" v-for="c in student.courses" :key="c.id">
                <div style="background:rgba(255,255,255,0.04);border-radius:12px;padding:14px;border:1px solid rgba(255,255,255,0.06);">
                  <div style="font-size:14px;font-weight:600;color:#fff;margin-bottom:4px;">{{ c.name }}</div>
                  <div style="font-size:12px;color:rgba(255,255,255,0.4);">{{ c.teacher?.name ?? 'Sin docente' }}</div>
                  <div style="font-size:12px;color:rgba(255,255,255,0.4);margin-top:2px;">
                    <q-icon name="schedule" size="12px" /> {{ c.schedule ?? 'Sin horario' }}
                  </div>
                </div>
              </div>
            </div>
          </q-card-section>
          <q-card-section v-else>
            <div style="text-align:center;padding:24px;color:rgba(255,255,255,0.3);font-size:14px;">
              <q-icon name="book_outline" size="36px" style="display:block;margin:0 auto 8px;opacity:0.3;" />
              No está matriculado en ningún curso
            </div>
          </q-card-section>
        </q-card>

        <!-- Grades -->
        <q-card flat class="content-card q-mb-md">
          <div class="content-card__header">
            <div class="content-card__title">Calificaciones</div>
            <q-badge v-if="student.grades?.length" color="indigo" :label="'Prom: ' + student.gpa" />
          </div>
          <q-card-section v-if="student.grades?.length" style="padding-top:0;">
            <q-table :rows="student.grades" :columns="gradeColumns" row-key="id"
              flat dark class="custom-table" hide-bottom :rows-per-page-options="[]">
              <template #body-cell-final_grade="props">
                <q-td :props="props">
                  <span style="font-weight:700;" :style="{color:gpaColor(props.row.final_grade)}">
                    {{ props.row.final_grade ?? '—' }}
                  </span>
                </q-td>
              </template>
            </q-table>
          </q-card-section>
          <q-card-section v-else>
            <div style="text-align:center;padding:24px;color:rgba(255,255,255,0.3);font-size:14px;">
              <q-icon name="grade" size="36px" style="display:block;margin:0 auto 8px;opacity:0.3;" />
              Sin calificaciones registradas
            </div>
          </q-card-section>
        </q-card>

        <!-- Payments -->
        <q-card flat class="content-card">
          <div class="content-card__header">
            <div class="content-card__title">Historial de Pagos</div>
          </div>
          <q-card-section v-if="student.payments?.length" style="padding-top:0;">
            <div v-for="p in student.payments" :key="p.id"
              style="display:flex;align-items:center;justify-content:space-between;padding:10px 0;border-bottom:1px solid rgba(255,255,255,0.04);">
              <div>
                <div style="font-size:14px;font-weight:500;color:rgba(255,255,255,0.9);">{{ p.concept }}</div>
                <div style="font-size:12px;color:rgba(255,255,255,0.4);">{{ p.receipt_number }} · Vence {{ p.due_date }}</div>
              </div>
              <div style="text-align:right;">
                <div style="font-size:15px;font-weight:700;color:#10b981;">$ {{ p.amount }}</div>
                <span :class="p.status==='paid'?'badge-active':p.status==='pending'?'badge-pending':'badge-danger'"
                  style="font-size:10px;padding:2px 8px;">
                  {{ p.status==='paid'?'Pagado':p.status==='pending'?'Pendiente':'Vencido' }}
                </span>
              </div>
            </div>
          </q-card-section>
          <q-card-section v-else>
            <div style="text-align:center;padding:24px;color:rgba(255,255,255,0.3);font-size:14px;">
              <q-icon name="receipt_long" size="36px" style="display:block;margin:0 auto 8px;opacity:0.3;" />
              Sin pagos registrados
            </div>
          </q-card-section>
        </q-card>
      </div>
    </div>

    <!-- Not found -->
    <div v-else style="text-align:center;padding:80px 24px;">
      <q-icon name="person_off" size="64px" style="color:rgba(255,255,255,0.2);display:block;margin:0 auto 16px;" />
      <div style="font-size:20px;color:rgba(255,255,255,0.5);">Estudiante no encontrado</div>
      <q-btn class="btn-gradient q-mt-lg" unelevated label="Volver a Estudiantes" to="/students" />
    </div>
  </q-page>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import { useQuasar } from 'quasar'
import { studentApi } from 'src/services/api.js'

const route   = useRoute()
const $q      = useQuasar()
const loading = ref(true)
const student = ref(null)

const miniStats = computed(() => [
  { label:'Promedio', value: student.value?.gpa     ?? '—',  color:'#6366f1' },
  { label:'Asistencia',value:(student.value?.attendance_pct ?? '—')+'%', color:'#10b981' },
  { label:'Cursos',  value: student.value?.courses?.length ?? 0, color:'#06b6d4' },
])

const contactInfo = computed(() => [
  { icon:'alternate_email', label:'Email',          value: student.value?.email },
  { icon:'phone',           label:'Teléfono',       value: student.value?.phone },
  { icon:'location_on',     label:'Dirección',      value: student.value?.address },
  { icon:'cake',            label:'Fecha de nac.',  value: student.value?.birth_date },
  { icon:'supervisor_account', label:'Representante', value: student.value?.guardian_name },
  { icon:'phone_in_talk',   label:'Tel. Representante', value: student.value?.guardian_phone },
  { icon:'school',          label:'Carrera',        value: student.value?.career },
  { icon:'class',           label:'Grado',          value: student.value ? student.value.grade + '° ' + student.value.section : '' },
])

const gradeColumns = [
  { name:'course', label:'Curso', field:r=>r.course?.name, align:'left' },
  { name:'period', label:'Período', field:'period', align:'center' },
  { name:'grade1', label:'Nota 1', field:'grade1', align:'center' },
  { name:'grade2', label:'Nota 2', field:'grade2', align:'center' },
  { name:'grade3', label:'Nota 3', field:'grade3', align:'center' },
  { name:'final_grade', label:'Final', field:'final_grade', align:'center' },
]

function statusBadge(s) { return s==='active'?'badge-active':s==='pending'?'badge-pending':'badge-inactive' }
function statusLabel(s)  { return s==='active'?'Activo':s==='pending'?'Pendiente':'Inactivo' }
function gpaColor(gpa)   {
  if (!gpa) return 'rgba(255,255,255,0.4)'
  if (gpa>=9) return '#10b981'; if (gpa>=7) return '#6366f1'; if (gpa>=5) return '#f59e0b'; return '#ef4444'
}

async function loadStudent() {
  loading.value = true
  try {
    const { data } = await studentApi.show(route.params.id)
    student.value = data
  } catch {
    $q.notify({ type:'negative', message:'No se pudo cargar el estudiante', position:'top-right' })
    student.value = null
  } finally {
    loading.value = false
  }
}

onMounted(loadStudent)
</script>
