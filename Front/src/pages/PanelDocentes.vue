<template>
  <q-page class="page-wrapper">

    <div class="fade-in-up" style="display:flex;align-items:flex-start;justify-content:space-between;flex-wrap:wrap;gap:16px;margin-bottom:24px;">
      <div>
        <div class="page-title">Panel Docente</div>
        <div class="page-subtitle">Gestión de docentes y asistencia</div>
      </div>
      <q-btn class="btn-gradient" icon="person_add" label="Nuevo Docente" unelevated @click="openNew" />
    </div>

    <div class="row q-col-gutter-md">

      <!-- Teacher List -->
      <div class="col-12 col-lg-4 fade-in-up delay-1">
        <q-card flat class="content-card">
          <div class="content-card__header">
            <div class="content-card__title">Docentes</div>
          </div>
          <div v-if="loadingTeachers" style="padding:32px;text-align:center;">
            <q-spinner-dots color="indigo" size="32px" />
          </div>
          <div v-else-if="!teachers.length" style="padding:32px;text-align:center;color:rgba(255,255,255,0.3);font-size:14px;">
            <q-icon name="person_off" size="40px" style="display:block;margin:0 auto 8px;opacity:0.3;" />
            Sin docentes registrados
          </div>
          <q-list v-else>
            <q-item v-for="t in teachers" :key="t.id" clickable v-ripple
              :style="selectedTeacher?.id===t.id?'background:rgba(99,102,241,0.12);':''"
              @click="selectTeacher(t)"
            >
              <q-item-section avatar>
                <q-avatar size="40px" style="background:linear-gradient(135deg,#6366f1,#8b5cf6);color:#fff;font-weight:700;font-size:14px;">
                  {{ t.avatar }}
                </q-avatar>
              </q-item-section>
              <q-item-section>
                <q-item-label style="color:rgba(255,255,255,0.9);font-weight:500;">{{ t.name }}</q-item-label>
                <q-item-label caption style="color:rgba(255,255,255,0.4);">
                  {{ t.subject }} · {{ t.courses_count ?? 0 }} cursos
                </q-item-label>
              </q-item-section>
              <q-item-section side>
                <div style="display:flex;flex-direction:column;align-items:flex-end;gap:4px;">
                  <span :class="t.status==='active'?'badge-active':'badge-inactive'" style="font-size:10px;padding:2px 8px;">
                    {{ t.status==='active'?'Activo':'Inactivo' }}
                  </span>
                  <div style="display:flex;gap:4px;">
                    <q-btn flat round dense icon="edit" size="xs" color="cyan-4" @click.stop="openEdit(t)">
                      <q-tooltip>Editar</q-tooltip>
                    </q-btn>
                    <q-btn flat round dense icon="delete" size="xs" color="red-4" @click.stop="confirmDelete(t)">
                      <q-tooltip>Eliminar</q-tooltip>
                    </q-btn>
                  </div>
                </div>
              </q-item-section>
            </q-item>
          </q-list>
        </q-card>
      </div>

      <!-- Right Panel -->
      <div class="col-12 col-lg-8">

        <!-- Selected teacher info -->
        <q-card v-if="selectedTeacher" flat class="content-card fade-in-up delay-2 q-mb-md">
          <q-card-section style="padding:20px 24px;display:flex;align-items:center;gap:16px;flex-wrap:wrap;">
            <q-avatar size="56px" style="background:linear-gradient(135deg,#6366f1,#ec4899);color:#fff;font-weight:700;font-size:18px;">
              {{ selectedTeacher.avatar }}
            </q-avatar>
            <div style="flex:1;min-width:180px;">
              <div style="font-size:18px;font-weight:700;color:#fff;">{{ selectedTeacher.name }}</div>
              <div style="font-size:13px;color:rgba(255,255,255,0.5);">{{ selectedTeacher.subject }}{{ selectedTeacher.specialty ? ' · ' + selectedTeacher.specialty : '' }}</div>
              <div style="font-size:12px;color:rgba(255,255,255,0.35);margin-top:2px;">
                <q-icon name="email" size="12px" /> {{ selectedTeacher.email }}
              </div>
            </div>
            <div class="row q-col-gutter-sm">
              <div class="col-auto" v-for="s in teacherMiniStats" :key="s.label">
                <div style="text-align:center;padding:10px 16px;background:rgba(255,255,255,0.04);border-radius:12px;border:1px solid rgba(255,255,255,0.08);">
                  <div style="font-size:22px;font-weight:800;color:#fff;">{{ s.value }}</div>
                  <div style="font-size:11px;color:rgba(255,255,255,0.4);">{{ s.label }}</div>
                </div>
              </div>
            </div>
          </q-card-section>
          <q-card-section v-if="selectedTeacher.bio" style="padding-top:0;padding-bottom:20px;">
            <p style="font-size:13px;color:rgba(255,255,255,0.5);margin:0;padding:0 24px;">
              <q-icon name="format_quote" color="indigo-3" size="16px" /> {{ selectedTeacher.bio }}
            </p>
          </q-card-section>
        </q-card>

        <!-- Attendance Register -->
        <q-card flat class="content-card fade-in-up delay-3">
          <div class="content-card__header">
            <div class="content-card__title">Registro de Asistencia</div>
            <div style="display:flex;gap:8px;align-items:center;">
              <q-input v-model="attendDate" type="date" dark dense outlined color="indigo-4" style="width:160px;" @update:model-value="loadAttendance" />
              <q-btn class="btn-gradient" label="Guardar" unelevated size="sm" icon="save" :loading="savingAttend" @click="saveAttendance" />
            </div>
          </div>
          <q-card-section style="padding-top:0;">
            <!-- Legend -->
            <div style="display:flex;gap:16px;flex-wrap:wrap;padding:12px 0 16px;border-bottom:1px solid rgba(255,255,255,0.06);margin-bottom:8px;">
              <div v-for="leg in legend" :key="leg.label" style="display:flex;align-items:center;gap:6px;">
                <div :style="`width:10px;height:10px;border-radius:50%;background:${leg.color};`"></div>
                <span style="font-size:12px;color:rgba(255,255,255,0.5);">{{ leg.label }}</span>
              </div>
            </div>

            <!-- No teacher selected -->
            <div v-if="!selectedTeacher" style="text-align:center;padding:32px;color:rgba(255,255,255,0.3);font-size:14px;">
              <q-icon name="touch_app" size="40px" style="display:block;margin:0 auto 8px;opacity:0.3;" />
              Selecciona un docente para registrar asistencia
            </div>

            <!-- Loading attendance -->
            <div v-else-if="loadingAttend" style="text-align:center;padding:32px;">
              <q-spinner-dots color="indigo" size="32px" />
            </div>

            <!-- Student rows -->
            <template v-else-if="attendanceStudents.length">
              <div v-for="s in attendanceStudents" :key="s.id"
                style="display:flex;align-items:center;justify-content:space-between;padding:10px 0;border-bottom:1px solid rgba(255,255,255,0.04);">
                <div style="display:flex;align-items:center;gap:10px;">
                  <q-avatar size="34px" class="user-avatar" style="font-size:12px;">{{ s.avatar }}</q-avatar>
                  <div>
                    <div style="font-size:14px;font-weight:500;color:rgba(255,255,255,0.9);">{{ s.name }}</div>
                    <div style="font-size:11px;color:rgba(255,255,255,0.4);">{{ s.code }}</div>
                  </div>
                </div>
                <div style="display:flex;gap:8px;">
                  <q-btn round unelevated size="sm" icon="check"
                    :class="['attend-btn', attendance[s.id]==='present'?'attend-btn--present':'attend-btn--none']"
                    @click="setAttend(s.id,'present')"><q-tooltip>Presente</q-tooltip>
                  </q-btn>
                  <q-btn round unelevated size="sm" icon="close"
                    :class="['attend-btn', attendance[s.id]==='absent'?'attend-btn--absent':'attend-btn--none']"
                    @click="setAttend(s.id,'absent')"><q-tooltip>Ausente</q-tooltip>
                  </q-btn>
                  <q-btn round unelevated size="sm" icon="schedule"
                    :class="['attend-btn', attendance[s.id]==='late'?'attend-btn--late':'attend-btn--none']"
                    @click="setAttend(s.id,'late')"><q-tooltip>Tardanza</q-tooltip>
                  </q-btn>
                </div>
              </div>

              <!-- Summary -->
              <div style="display:flex;gap:20px;padding-top:16px;justify-content:flex-end;">
                <div v-for="s in summary" :key="s.label" style="text-align:center;">
                  <div style="font-size:22px;font-weight:800;" :style="`color:${s.color};`">{{ s.value }}</div>
                  <div style="font-size:11px;color:rgba(255,255,255,0.4);">{{ s.label }}</div>
                </div>
              </div>
            </template>

            <div v-else style="text-align:center;padding:32px;color:rgba(255,255,255,0.3);font-size:14px;">
              <q-icon name="people_outline" size="40px" style="display:block;margin:0 auto 8px;opacity:0.3;" />
              No hay estudiantes matriculados en los cursos de este docente
            </div>
          </q-card-section>
        </q-card>
      </div>
    </div>

    <!-- Teacher Form Dialog -->
    <q-dialog v-model="dialog" persistent>
      <q-card style="width:480px;max-width:95vw;background:#1e293b;border:1px solid rgba(255,255,255,0.1);border-radius:16px;">
        <q-card-section style="padding:24px 24px 16px;">
          <div style="font-size:18px;font-weight:700;color:#fff;">{{ editing ? 'Editar Docente' : 'Nuevo Docente' }}</div>
        </q-card-section>
        <q-card-section style="padding:0 24px 8px;display:flex;flex-direction:column;gap:14px;">
          <q-input v-model="form.name" dark dense outlined label="Nombre completo *" color="indigo-4" :rules="[v=>!!v||'Requerido']" no-error-icon />
          <q-input v-model="form.email" dark dense outlined label="Correo electrónico *" type="email" color="indigo-4" :rules="[v=>!!v||'Requerido']" no-error-icon />
          <q-input v-model="form.phone" dark dense outlined label="Teléfono" color="indigo-4" />
          <q-input v-model="form.subject" dark dense outlined label="Materia principal *" color="indigo-4" :rules="[v=>!!v||'Requerido']" no-error-icon />
          <q-select v-model="form.status" dark dense outlined :options="[{label:'Activo',value:'active'},{label:'Inactivo',value:'inactive'}]" label="Estado" color="indigo-4" emit-value map-options />
        </q-card-section>
        <q-card-actions align="right" style="padding:16px 24px 24px;gap:8px;">
          <q-btn flat label="Cancelar" color="grey-5" v-close-popup :disable="saving" />
          <q-btn class="btn-gradient" :label="editing?'Guardar Cambios':'Crear Docente'" unelevated :loading="saving" @click="saveTeacher" />
        </q-card-actions>
      </q-card>
    </q-dialog>

    <!-- Delete confirmation -->
    <q-dialog v-model="deleteDialog">
      <q-card style="background:#1e293b;border:1px solid rgba(239,68,68,0.3);border-radius:16px;min-width:320px;">
        <q-card-section style="padding:24px;">
          <div style="font-size:18px;font-weight:700;color:#fff;margin-bottom:8px;">Eliminar Docente</div>
          <div style="font-size:14px;color:rgba(255,255,255,0.6);">
            ¿Eliminar a <strong style="color:#fff;">{{ deletingTeacher?.name }}</strong>? Esta acción no se puede deshacer.
          </div>
        </q-card-section>
        <q-card-actions align="right" style="padding:0 24px 24px;gap:8px;">
          <q-btn flat label="Cancelar" color="grey-5" v-close-popup />
          <q-btn unelevated label="Eliminar" color="red" :loading="deleting" @click="deleteTeacher" />
        </q-card-actions>
      </q-card>
    </q-dialog>
  </q-page>
</template>

<script setup>
import { ref, reactive, computed, onMounted } from 'vue'
import { useQuasar } from 'quasar'
import { teacherApi, attendanceApi } from 'src/services/api.js'

const $q = useQuasar()

const teachers        = ref([])
const selectedTeacher = ref(null)
const loadingTeachers = ref(false)
const loadingAttend   = ref(false)
const savingAttend    = ref(false)

const attendDate         = ref(new Date().toISOString().split('T')[0])
const attendanceStudents = ref([])
const attendance         = reactive({})

const dialog        = ref(false)
const saving        = ref(false)
const editing       = ref(null)
const deleteDialog  = ref(false)
const deleting      = ref(false)
const deletingTeacher = ref(null)

const emptyForm = { name:'', email:'', phone:'', subject:'', status:'active' }
const form = reactive({ ...emptyForm })

const legend = [
  { label:'Presente', color:'#10b981' },
  { label:'Ausente',  color:'#ef4444' },
  { label:'Tardanza', color:'#f59e0b' },
]

const teacherMiniStats = computed(() => [
  { label:'Cursos',      value: selectedTeacher.value?.courses_count   ?? 0 },
  { label:'Estudiantes', value: selectedTeacher.value?.total_students  ?? 0 },
])

const summary = computed(() => {
  const vals = Object.values(attendance)
  return [
    { label:'Presentes', value: vals.filter(v=>v==='present').length, color:'#10b981' },
    { label:'Ausentes',  value: vals.filter(v=>v==='absent').length,  color:'#ef4444' },
    { label:'Tardanzas', value: vals.filter(v=>v==='late').length,    color:'#f59e0b' },
  ]
})

async function loadTeachers() {
  loadingTeachers.value = true
  try {
    const { data } = await teacherApi.list()
    teachers.value = data
    if (data.length) selectTeacher(data[0])
  } catch {
    $q.notify({ type:'negative', message:'Error al cargar docentes', position:'top-right' })
  } finally {
    loadingTeachers.value = false
  }
}

async function selectTeacher(t) {
  selectedTeacher.value = t
  await loadAttendance()
}

async function loadAttendance() {
  if (!selectedTeacher.value) return
  loadingAttend.value = true
  Object.keys(attendance).forEach(k => delete attendance[k])
  try {
    // Get students through teacher's courses
    const detail = await teacherApi.show(selectedTeacher.value.id)
    const allStudents = []
    const seen = new Set()
    for (const course of detail.data.courses ?? []) {
      for (const s of course.students ?? []) {
        if (!seen.has(s.id)) { seen.add(s.id); allStudents.push(s) }
      }
    }
    attendanceStudents.value = allStudents.map(s => ({
      ...s,
      avatar: s.name.split(' ').slice(0,2).map(w=>w[0]).join('').toUpperCase(),
    }))

    // Load existing attendance records for this date
    if (allStudents.length) {
      const { data } = await attendanceApi.list({ date: attendDate.value })
      data.forEach(r => { attendance[r.student_id] = r.status })
    }
  } catch {
    $q.notify({ type:'negative', message:'Error al cargar asistencia', position:'top-right' })
  } finally {
    loadingAttend.value = false
  }
}

function setAttend(studentId, status) {
  if (attendance[studentId] === status) delete attendance[studentId]
  else attendance[studentId] = status
}

async function saveAttendance() {
  if (!selectedTeacher.value || !attendanceStudents.value.length) return
  savingAttend.value = true
  try {
    const courseId = (await teacherApi.show(selectedTeacher.value.id)).data.courses?.[0]?.id
    if (!courseId) { $q.notify({ type:'warning', message:'Sin cursos asignados', position:'top-right' }); return }

    const records = attendanceStudents.value
      .filter(s => attendance[s.id])
      .map(s => ({ student_id: s.id, course_id: courseId, date: attendDate.value, status: attendance[s.id] }))

    if (!records.length) { $q.notify({ type:'warning', message:'Marca al menos un estudiante', position:'top-right' }); return }

    await attendanceApi.save(records)
    $q.notify({ type:'positive', message:'Asistencia guardada correctamente', position:'top-right', timeout:2500 })
  } catch {
    $q.notify({ type:'negative', message:'Error al guardar asistencia', position:'top-right' })
  } finally {
    savingAttend.value = false
  }
}

function openNew() {
  editing.value = null
  Object.assign(form, emptyForm)
  dialog.value = true
}

function openEdit(t) {
  editing.value = t.id
  Object.assign(form, { name:t.name, email:t.email, phone:t.phone??'', subject:t.subject, status:t.status })
  dialog.value = true
}

async function saveTeacher() {
  if (!form.name || !form.email || !form.subject) {
    $q.notify({ type:'warning', message:'Completa los campos requeridos', position:'top-right' }); return
  }
  saving.value = true
  try {
    if (editing.value) { await teacherApi.update(editing.value, form) }
    else { await teacherApi.create(form) }
    $q.notify({ type:'positive', message: editing.value ? 'Docente actualizado' : 'Docente creado', position:'top-right' })
    dialog.value = false
    loadTeachers()
  } catch (err) {
    $q.notify({ type:'negative', message: err.response?.data?.message ?? 'Error al guardar', position:'top-right' })
  } finally {
    saving.value = false
  }
}

function confirmDelete(t) { deletingTeacher.value = t; deleteDialog.value = true }

async function deleteTeacher() {
  deleting.value = true
  try {
    await teacherApi.destroy(deletingTeacher.value.id)
    $q.notify({ type:'positive', message:'Docente eliminado', position:'top-right' })
    deleteDialog.value = false
    if (selectedTeacher.value?.id === deletingTeacher.value.id) selectedTeacher.value = null
    loadTeachers()
  } catch {
    $q.notify({ type:'negative', message:'Error al eliminar', position:'top-right' })
  } finally {
    deleting.value = false
  }
}

onMounted(loadTeachers)
</script>
