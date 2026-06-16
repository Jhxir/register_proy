<template>
  <q-page class="page-wrapper">

    <div class="fade-in-up" style="display:flex;align-items:flex-start;justify-content:space-between;flex-wrap:wrap;gap:16px;margin-bottom:24px;">
      <div>
        <div class="page-title">Cursos</div>
        <div class="page-subtitle">{{ courses.length }} cursos registrados</div>
      </div>
      <q-btn class="btn-gradient" icon="add" label="Nuevo Curso" unelevated @click="openNew" />
    </div>

    <!-- Loading -->
    <div v-if="loading" class="row q-col-gutter-md">
      <div class="col-12 col-sm-6 col-lg-4" v-for="i in 6" :key="i">
        <q-card flat class="content-card" style="height:160px;">
          <q-card-section>
            <q-skeleton dark type="rect" style="height:20px;width:70%;margin-bottom:12px;" />
            <q-skeleton dark type="text" style="width:50%;" />
          </q-card-section>
        </q-card>
      </div>
    </div>

    <!-- Empty state -->
    <div v-else-if="!courses.length" style="text-align:center;padding:80px 24px;color:rgba(255,255,255,0.3);">
      <q-icon name="book_outline" size="64px" style="display:block;margin:0 auto 16px;opacity:0.3;" />
      <div style="font-size:18px;">No hay cursos registrados</div>
      <q-btn class="btn-gradient q-mt-lg" unelevated label="Crear primer curso" icon="add" @click="openNew" />
    </div>

    <!-- Cards grid -->
    <div v-else class="row q-col-gutter-md">
      <div class="col-12 col-sm-6 col-lg-4 fade-in-up" v-for="(c,i) in courses" :key="c.id" :class="`delay-${(i%6)+1}`">
        <q-card flat class="content-card" style="height:100%;">
          <q-card-section style="padding:20px;">
            <div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:16px;">
              <div style="display:flex;align-items:center;gap:12px;">
                <div style="width:44px;height:44px;border-radius:12px;background:linear-gradient(135deg,#f97316,#ef4444);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                  <q-icon name="book" color="white" size="20px" />
                </div>
                <div>
                  <div style="font-size:15px;font-weight:600;color:#fff;line-height:1.3;">{{ c.name }}</div>
                  <div style="font-size:12px;color:rgba(255,255,255,0.4);">{{ c.code }}</div>
                </div>
              </div>
              <span :class="c.status==='active'?'badge-active':'badge-inactive'" style="font-size:10px;padding:2px 8px;flex-shrink:0;">
                {{ c.status==='active'?'Activo':'Inactivo' }}
              </span>
            </div>

            <div v-for="info in courseInfo(c)" :key="info.label" style="display:flex;align-items:center;gap:8px;margin-bottom:7px;">
              <q-icon :name="info.icon" size="14px" style="color:rgba(255,255,255,0.35);flex-shrink:0;" />
              <span style="font-size:13px;color:rgba(255,255,255,0.6);">{{ info.value || '—' }}</span>
            </div>

            <div style="display:flex;justify-content:space-between;align-items:center;margin-top:14px;padding-top:12px;border-top:1px solid rgba(255,255,255,0.06);">
              <div style="display:flex;align-items:center;gap:6px;">
                <q-icon name="people" size="14px" style="color:rgba(255,255,255,0.4);" />
                <span style="font-size:13px;color:rgba(255,255,255,0.6);">{{ c.students_count ?? 0 }} estudiantes</span>
              </div>
              <div style="display:flex;gap:4px;">
                <q-btn flat round dense icon="edit" size="xs" color="cyan-4" @click="openEdit(c)"><q-tooltip>Editar</q-tooltip></q-btn>
                <q-btn flat round dense icon="delete" size="xs" color="red-4" @click="confirmDelete(c)"><q-tooltip>Eliminar</q-tooltip></q-btn>
              </div>
            </div>
          </q-card-section>
        </q-card>
      </div>
    </div>

    <!-- Course Form Dialog -->
    <q-dialog v-model="dialog" persistent>
      <q-card style="width:480px;max-width:95vw;background:#1e293b;border:1px solid rgba(255,255,255,0.1);border-radius:16px;">
        <q-card-section style="padding:24px 24px 16px;">
          <div style="font-size:18px;font-weight:700;color:#fff;">{{ editing ? 'Editar Curso' : 'Nuevo Curso' }}</div>
        </q-card-section>
        <q-card-section style="padding:0 24px 8px;display:flex;flex-direction:column;gap:14px;">
          <q-input v-model="form.name" dark dense outlined label="Nombre del curso *" color="indigo-4" :rules="[v=>!!v||'Requerido']" no-error-icon />
          <q-select v-model="form.teacher_id" dark dense outlined :options="teacherOptions" label="Docente *" color="indigo-4" emit-value map-options :rules="[v=>!!v||'Requerido']" no-error-icon />
          <div class="row q-col-gutter-sm">
            <div class="col-6">
              <q-select v-model="form.grade" dark dense outlined :options="['8','9','10','11','12']" label="Grado *" color="indigo-4" :rules="[v=>!!v||'Requerido']" no-error-icon />
            </div>
            <div class="col-6">
              <q-select v-model="form.section" dark dense outlined :options="['A','B','C']" label="Sección *" color="indigo-4" :rules="[v=>!!v||'Requerido']" no-error-icon />
            </div>
          </div>
          <q-input v-model="form.schedule" dark dense outlined label="Horario" placeholder="Lun/Mié/Vie 08:00" color="indigo-4" />
          <q-input v-model="form.classroom" dark dense outlined label="Aula" color="indigo-4" />
          <q-select v-model="form.status" dark dense outlined :options="[{label:'Activo',value:'active'},{label:'Inactivo',value:'inactive'}]" label="Estado" color="indigo-4" emit-value map-options />
        </q-card-section>
        <q-card-actions align="right" style="padding:16px 24px 24px;gap:8px;">
          <q-btn flat label="Cancelar" color="grey-5" v-close-popup :disable="saving" />
          <q-btn class="btn-gradient" :label="editing?'Guardar Cambios':'Crear Curso'" unelevated :loading="saving" @click="save" />
        </q-card-actions>
      </q-card>
    </q-dialog>

    <!-- Delete dialog -->
    <q-dialog v-model="deleteDialog">
      <q-card style="background:#1e293b;border:1px solid rgba(239,68,68,0.3);border-radius:16px;min-width:300px;">
        <q-card-section style="padding:24px;">
          <div style="font-size:17px;font-weight:700;color:#fff;margin-bottom:8px;">Eliminar Curso</div>
          <div style="font-size:14px;color:rgba(255,255,255,0.6);">¿Eliminar <strong style="color:#fff;">{{ deletingItem?.name }}</strong>? Se perderán las inscripciones asociadas.</div>
        </q-card-section>
        <q-card-actions align="right" style="padding:0 24px 24px;gap:8px;">
          <q-btn flat label="Cancelar" color="grey-5" v-close-popup />
          <q-btn unelevated label="Eliminar" color="red" :loading="deleting" @click="deleteCourse" />
        </q-card-actions>
      </q-card>
    </q-dialog>
  </q-page>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue'
import { useQuasar } from 'quasar'
import { courseApi, teacherApi } from 'src/services/api.js'

const $q = useQuasar()
const courses       = ref([])
const loading       = ref(false)
const teacherOptions = ref([])

const dialog      = ref(false)
const saving      = ref(false)
const editing     = ref(null)
const deleteDialog = ref(false)
const deleting    = ref(false)
const deletingItem = ref(null)

const emptyForm = { name:'', teacher_id:null, grade:null, section:null, schedule:'', classroom:'', status:'active' }
const form = reactive({ ...emptyForm })

function courseInfo(c) {
  return [
    { icon:'person',   value: c.teacher?.name ?? 'Sin docente asignado' },
    { icon:'class',    value: `Grado ${c.grade}° Sección ${c.section}` },
    { icon:'schedule', value: c.schedule },
    { icon:'room',     value: c.classroom },
  ]
}

async function load() {
  loading.value = true
  try {
    const { data } = await courseApi.list()
    courses.value = data
  } catch {
    $q.notify({ type:'negative', message:'Error al cargar cursos', position:'top-right' })
  } finally { loading.value = false }
}

async function loadTeachers() {
  const { data } = await teacherApi.list({ status:'active' })
  teacherOptions.value = data.map(t => ({ label:t.name, value:t.id }))
}

function openNew() { editing.value = null; Object.assign(form, emptyForm); dialog.value = true }

function openEdit(c) {
  editing.value = c.id
  Object.assign(form, { name:c.name, teacher_id:c.teacher_id, grade:c.grade, section:c.section, schedule:c.schedule??'', classroom:c.classroom??'', status:c.status })
  dialog.value = true
}

async function save() {
  if (!form.name || !form.teacher_id || !form.grade || !form.section) {
    $q.notify({ type:'warning', message:'Completa los campos requeridos', position:'top-right' }); return
  }
  saving.value = true
  try {
    if (editing.value) { await courseApi.update(editing.value, form) }
    else { await courseApi.create(form) }
    $q.notify({ type:'positive', message: editing.value ? 'Curso actualizado' : 'Curso creado', position:'top-right' })
    dialog.value = false; load()
  } catch (err) {
    $q.notify({ type:'negative', message: err.response?.data?.message ?? 'Error al guardar', position:'top-right' })
  } finally { saving.value = false }
}

function confirmDelete(c) { deletingItem.value = c; deleteDialog.value = true }

async function deleteCourse() {
  deleting.value = true
  try {
    await courseApi.destroy(deletingItem.value.id)
    $q.notify({ type:'positive', message:'Curso eliminado', position:'top-right' })
    deleteDialog.value = false; load()
  } catch {
    $q.notify({ type:'negative', message:'Error al eliminar', position:'top-right' })
  } finally { deleting.value = false }
}

onMounted(() => { load(); loadTeachers() })
</script>
