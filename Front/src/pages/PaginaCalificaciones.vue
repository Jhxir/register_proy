<template>
  <q-page class="page-wrapper">
    <div class="fade-in-up" style="display:flex;align-items:flex-start;justify-content:space-between;flex-wrap:wrap;gap:16px;margin-bottom:24px;">
      <div>
        <div class="page-title">Calificaciones</div>
        <div class="page-subtitle">Registro y consulta de notas</div>
      </div>
      <q-btn class="btn-gradient" icon="add" label="Nueva Calificación" unelevated @click="openNew" />
    </div>

    <!-- Filters -->
    <q-card flat class="content-card fade-in-up delay-1 q-mb-md">
      <q-card-section style="padding:14px 20px;">
        <div class="row q-col-gutter-md items-center">
          <div class="col-12 col-sm-5">
            <q-select v-model="filterCourse" dark dense outlined :options="courseOptions" label="Curso" clearable color="indigo-4" emit-value map-options @update:model-value="load" />
          </div>
        </div>
      </q-card-section>
    </q-card>

    <!-- Table -->
    <q-card flat class="content-card fade-in-up delay-2">
      <q-table :rows="grades" :columns="cols" row-key="id" flat dark class="custom-table"
        :loading="loading" hide-bottom :rows-per-page-options="[]">
        <template #loading><q-inner-loading showing color="indigo" /></template>
        <template #no-data>
          <div style="width:100%;text-align:center;padding:48px;color:rgba(255,255,255,0.3);">
            <q-icon name="grade" size="52px" style="display:block;margin:0 auto 12px;opacity:0.3;" />
            <div>Sin calificaciones registradas</div>
            <div style="font-size:13px;margin-top:4px;">Selecciona un curso o agrega calificaciones</div>
          </div>
        </template>

        <template #body-cell-student="props">
          <q-td :props="props">
            <div style="display:flex;align-items:center;gap:10px;">
              <q-avatar size="32px" class="user-avatar" style="font-size:11px;flex-shrink:0;">
                {{ initials(props.row.student?.name) }}
              </q-avatar>
              <div style="font-weight:500;color:rgba(255,255,255,0.9);">{{ props.row.student?.name ?? '—' }}</div>
            </div>
          </q-td>
        </template>

        <template #body-cell-grade1="props">
          <q-td :props="props">
            <span style="font-size:14px;" :style="{color: props.row.grade1 != null ? gpaColor(props.row.grade1) : 'rgba(255,255,255,0.3)'}">
              {{ props.row.grade1 ?? '—' }}
            </span>
          </q-td>
        </template>
        <template #body-cell-grade2="props">
          <q-td :props="props">
            <span style="font-size:14px;" :style="{color: props.row.grade2 != null ? gpaColor(props.row.grade2) : 'rgba(255,255,255,0.3)'}">
              {{ props.row.grade2 ?? '—' }}
            </span>
          </q-td>
        </template>
        <template #body-cell-final_grade="props">
          <q-td :props="props">
            <span style="font-size:16px;font-weight:800;" :style="{color:gpaColor(props.row.final_grade)}">
              {{ props.row.final_grade ?? '—' }}
            </span>
          </q-td>
        </template>

        <template #body-cell-actions="props">
          <q-td :props="props">
            <q-btn flat round dense icon="edit" size="sm" color="cyan-4" @click="openEdit(props.row)">
              <q-tooltip>Editar notas</q-tooltip>
            </q-btn>
          </q-td>
        </template>
      </q-table>
    </q-card>

    <!-- Grade Form Dialog -->
    <q-dialog v-model="dialog" persistent>
      <q-card style="width:440px;max-width:95vw;background:#1e293b;border:1px solid rgba(255,255,255,0.1);border-radius:16px;">
        <q-card-section style="padding:24px 24px 16px;">
          <div style="font-size:18px;font-weight:700;color:#fff;">{{ editing ? 'Editar Calificación' : 'Nueva Calificación' }}</div>
          <div v-if="editing" style="font-size:13px;color:rgba(255,255,255,0.4);margin-top:4px;">
            {{ editing.student?.name }} · {{ editing.course?.name }}
          </div>
        </q-card-section>
        <q-card-section style="padding:0 24px 8px;display:flex;flex-direction:column;gap:14px;">
          <template v-if="!editing">
            <q-select v-model="form.student_id" dark dense outlined :options="studentOptions" label="Estudiante *" color="indigo-4" emit-value map-options use-input :rules="[v=>!!v||'Requerido']" no-error-icon />
            <q-select v-model="form.course_id" dark dense outlined :options="courseOptions" label="Curso *" color="indigo-4" emit-value map-options :rules="[v=>!!v||'Requerido']" no-error-icon />
          </template>
          <div class="row q-col-gutter-sm">
            <div class="col-6">
              <q-input v-model.number="form.grade1" dark dense outlined label="Nota 1" type="number" min="0" max="20" step="0.1" color="indigo-4" />
            </div>
            <div class="col-6">
              <q-input v-model.number="form.grade2" dark dense outlined label="Nota 2" type="number" min="0" max="20" step="0.1" color="indigo-4" />
            </div>
          </div>
          <div v-if="preview" style="text-align:center;padding:12px;background:rgba(99,102,241,0.1);border-radius:10px;border:1px solid rgba(99,102,241,0.2);">
            <span style="font-size:13px;color:rgba(255,255,255,0.5);">Promedio calculado: </span>
            <span style="font-size:18px;font-weight:800;" :style="{color:gpaColor(preview)}">{{ preview }}</span>
          </div>
          <q-input v-model="form.observations" dark dense outlined label="Observaciones" color="indigo-4" autogrow />
        </q-card-section>
        <q-card-actions align="right" style="padding:16px 24px 24px;gap:8px;">
          <q-btn flat label="Cancelar" color="grey-5" v-close-popup :disable="saving" />
          <q-btn class="btn-gradient" label="Guardar" unelevated :loading="saving" @click="save" />
        </q-card-actions>
      </q-card>
    </q-dialog>
  </q-page>
</template>

<script setup>
import { ref, reactive, computed, onMounted } from 'vue'
import { useQuasar } from 'quasar'
import { gradeApi, courseApi, studentApi } from 'src/services/api.js'

const $q = useQuasar()
const grades       = ref([])
const loading      = ref(false)
const filterCourse = ref(null)
const courseOptions  = ref([])
const studentOptions = ref([])

const dialog  = ref(false)
const saving  = ref(false)
const editing = ref(null)

const emptyForm = { student_id:null, course_id:null, grade1:null, grade2:null, observations:'' }
const form = reactive({ ...emptyForm })

const preview = computed(() => {
  const vals = [form.grade1, form.grade2].filter(v => v !== null && v !== '' && !isNaN(v))
  return vals.length ? (vals.reduce((a,b) => a + Number(b), 0) / vals.length).toFixed(2) : null
})

async function load() {
  loading.value = true
  const params = {}
  if (filterCourse.value) params.course_id = filterCourse.value
  try {
    const { data } = await gradeApi.list(params)
    grades.value = data
  } catch {
    $q.notify({ type:'negative', message:'Error al cargar calificaciones', position:'top-right' })
  } finally { loading.value = false }
}

async function loadOptions() {
  const [c, s] = await Promise.all([courseApi.list(), studentApi.list({ per_page:100 })])
  courseOptions.value  = c.data.map(x => ({ label:x.name, value:x.id }))
  studentOptions.value = s.data.data.map(x => ({ label:`${x.name} (${x.code})`, value:x.id }))
}

function openNew()  { editing.value = null; Object.assign(form, emptyForm); dialog.value = true }
function openEdit(g) {
  editing.value = g
  Object.assign(form, { grade1:g.grade1, grade2:g.grade2, observations:g.observations??'' })
  dialog.value = true
}

async function save() {
  saving.value = true
  try {
    if (editing.value) {
      await gradeApi.update(editing.value.id, { grade1:form.grade1, grade2:form.grade2, observations:form.observations })
    } else {
      if (!form.student_id || !form.course_id) {
        $q.notify({ type:'warning', message:'Completa los campos requeridos', position:'top-right' }); saving.value=false; return
      }
      await gradeApi.create(form)
    }
    $q.notify({ type:'positive', message:'Calificación guardada', position:'top-right' })
    dialog.value = false; load()
  } catch (err) {
    $q.notify({ type:'negative', message: err.response?.data?.message ?? 'Error al guardar', position:'top-right' })
  } finally { saving.value = false }
}

function gpaColor(g) {
  if (g == null) return 'rgba(255,255,255,0.4)'
  if (g >= 9) return '#10b981'; if (g >= 7) return '#6366f1'; if (g >= 5) return '#f59e0b'; return '#ef4444'
}
function initials(name) {
  if (!name) return '?'
  return name.split(' ').slice(0,2).map(w=>w[0]).join('').toUpperCase()
}

const cols = [
  { name:'student',     label:'Estudiante', field:'student',          align:'left' },
  { name:'course',      label:'Curso',      field:r=>r.course?.name,  align:'left' },
  { name:'grade1',      label:'Nota 1',     field:'grade1',            align:'center' },
  { name:'grade2',      label:'Nota 2',     field:'grade2',            align:'center' },
  { name:'final_grade', label:'Promedio',   field:'final_grade',       align:'center', sortable:true },
  { name:'actions',     label:'',           field:'id',                align:'center' },
]

onMounted(() => { load(); loadOptions() })
</script>
