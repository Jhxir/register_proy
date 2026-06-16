<template>
  <q-page class="page-wrapper">

    <!-- Header -->
    <div class="fade-in-up" style="display:flex;align-items:flex-start;justify-content:space-between;flex-wrap:wrap;gap:16px;margin-bottom:24px;">
      <div>
        <div class="page-title">Estudiantes</div>
        <div class="page-subtitle">{{ meta.total ?? 0 }} registros en total</div>
      </div>
      <q-btn class="btn-gradient" icon="person_add" label="Nuevo Estudiante" unelevated @click="openNew" />
    </div>

    <!-- Filters -->
    <q-card flat class="content-card fade-in-up delay-1 q-mb-md">
      <q-card-section style="padding:16px 20px;">
        <div class="row q-col-gutter-md">
          <div class="col-12 col-sm-4">
            <q-input v-model="filters.search" dark dense outlined placeholder="Nombre, código o email…" color="indigo-4" debounce="350" @update:model-value="loadStudents(1)">
              <template #prepend><q-icon name="search" color="grey-6" size="18px" /></template>
              <template #append>
                <q-btn v-if="filters.search" flat round dense icon="close" size="xs" color="grey-5" @click="filters.search=''; loadStudents(1)" />
              </template>
            </q-input>
          </div>
          <div class="col-12 col-sm-4">
            <q-select v-model="filters.status" dark dense outlined :options="statusOptions" label="Estado" clearable color="indigo-4" emit-value map-options @update:model-value="loadStudents(1)" />
          </div>
          <div class="col-12 col-sm-2 flex items-center">
            <q-btn flat dense icon="filter_list_off" color="grey-5" size="sm" @click="clearFilters">Limpiar</q-btn>
          </div>
        </div>
      </q-card-section>
    </q-card>

    <!-- Table -->
    <q-card flat class="content-card fade-in-up delay-2">
      <q-table
        :rows="students"
        :columns="columns"
        row-key="id"
        flat dark
        class="custom-table"
        :loading="loading"
        :rows-per-page-options="[]"
        hide-bottom
      >
        <template #loading>
          <q-inner-loading showing color="indigo" />
        </template>

        <template #no-data>
          <div style="width:100%;text-align:center;padding:48px;color:rgba(255,255,255,0.3);">
            <q-icon name="search_off" size="52px" style="display:block;margin:0 auto 12px;opacity:0.3;" />
            <div style="font-size:15px;">No se encontraron estudiantes</div>
            <div style="font-size:13px;margin-top:4px;">Intenta ajustar los filtros</div>
          </div>
        </template>

        <template #body-cell-name="props">
          <q-td :props="props">
            <div style="display:flex;align-items:center;gap:10px;">
              <q-avatar size="34px" class="user-avatar" style="font-size:12px;flex-shrink:0;">{{ props.row.avatar }}</q-avatar>
              <div>
                <div style="font-weight:500;color:rgba(255,255,255,0.9);">{{ props.row.name }}</div>
                <div style="font-size:11px;color:rgba(255,255,255,0.4);">{{ props.row.career || '—' }}</div>
              </div>
            </div>
          </q-td>
        </template>

        <template #body-cell-gpa="props">
          <q-td :props="props">
            <div style="display:flex;align-items:center;gap:8px;">
              <span style="font-weight:700;font-size:15px;" :style="{color:gpaColor(props.row.gpa)}">
                {{ props.row.gpa ?? '—' }}
              </span>
              <div v-if="props.row.gpa" class="progress-bar-wrap" style="width:50px;">
                <div class="progress-fill" :style="{width:(props.row.gpa/10*100)+'%', background:gpaColor(props.row.gpa)}"></div>
              </div>
            </div>
          </q-td>
        </template>

        <template #body-cell-status="props">
          <q-td :props="props">
            <span :class="statusBadge(props.row.status)">{{ statusLabel(props.row.status) }}</span>
          </q-td>
        </template>

        <template #body-cell-actions="props">
          <q-td :props="props">
            <q-btn flat round dense icon="visibility" size="sm" color="indigo-4" :to="`/students/${props.row.id}`">
              <q-tooltip>Ver detalles</q-tooltip>
            </q-btn>
            <q-btn flat round dense icon="edit" size="sm" color="cyan-4" @click="openEdit(props.row)">
              <q-tooltip>Editar</q-tooltip>
            </q-btn>
            <q-btn flat round dense icon="delete" size="sm" color="red-4" @click="confirmDelete(props.row)">
              <q-tooltip>Eliminar</q-tooltip>
            </q-btn>
          </q-td>
        </template>
      </q-table>

      <!-- Pagination -->
      <div v-if="meta.last_page > 1" style="display:flex;justify-content:center;padding:16px;">
        <q-pagination v-model="currentPage" :max="meta.last_page" color="indigo" active-design="unelevated"
          boundary-numbers direction-links @update:model-value="loadStudents" />
      </div>
    </q-card>

    <!-- Student Form Dialog -->
    <q-dialog v-model="dialog" persistent>
      <q-card style="width:520px;max-width:95vw;background:#1e293b;border:1px solid rgba(255,255,255,0.1);border-radius:16px;">
        <q-card-section style="padding:24px 24px 16px;">
          <div style="font-size:18px;font-weight:700;color:#fff;">{{ editing ? 'Editar Estudiante' : 'Nuevo Estudiante' }}</div>
          <div style="font-size:13px;color:rgba(255,255,255,0.4);margin-top:4px;">
            {{ editing ? 'Actualiza los datos del estudiante' : 'Completa los datos del nuevo estudiante' }}
          </div>
        </q-card-section>

        <q-card-section style="padding:0 24px 8px;display:flex;flex-direction:column;gap:14px;">
          <q-input v-model="form.name" dark dense outlined label="Nombre completo *" color="indigo-4"
            :rules="[v => !!v || 'Requerido']" no-error-icon />
          <q-input v-model="form.email" dark dense outlined label="Correo electrónico *" type="email" color="indigo-4"
            :rules="[v => !!v || 'Requerido', v => /.+@.+/.test(v) || 'Email inválido']" no-error-icon />
          <q-input v-model="form.phone" dark dense outlined label="Teléfono" color="indigo-4" />
          <q-input v-model="form.career" dark dense outlined label="Carrera / Programa" color="indigo-4" />
          <q-select v-model="form.status" dark dense outlined :options="statusOptions" label="Estado" color="indigo-4" emit-value map-options />
        </q-card-section>

        <q-card-actions align="right" style="padding:16px 24px 24px;gap:8px;">
          <q-btn flat label="Cancelar" color="grey-5" v-close-popup :disable="saving" />
          <q-btn class="btn-gradient" :label="editing ? 'Guardar Cambios' : 'Crear Estudiante'" unelevated :loading="saving" @click="saveStudent" />
        </q-card-actions>
      </q-card>
    </q-dialog>

    <!-- Delete confirmation -->
    <q-dialog v-model="deleteDialog">
      <q-card style="background:#1e293b;border:1px solid rgba(239,68,68,0.3);border-radius:16px;min-width:320px;">
        <q-card-section style="padding:24px;">
          <div style="font-size:18px;font-weight:700;color:#fff;margin-bottom:8px;">Eliminar Estudiante</div>
          <div style="font-size:14px;color:rgba(255,255,255,0.6);">
            ¿Estás seguro de eliminar a <strong style="color:#fff;">{{ deletingStudent?.name }}</strong>? Esta acción no se puede deshacer.
          </div>
        </q-card-section>
        <q-card-actions align="right" style="padding:0 24px 24px;gap:8px;">
          <q-btn flat label="Cancelar" color="grey-5" v-close-popup />
          <q-btn unelevated label="Eliminar" color="red" :loading="deleting" @click="deleteStudent" />
        </q-card-actions>
      </q-card>
    </q-dialog>

  </q-page>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue'
import { useQuasar } from 'quasar'
import { studentApi } from 'src/services/api.js'

const $q = useQuasar()

const students    = ref([])
const meta        = ref({ total: 0, last_page: 1 })
const loading     = ref(false)
const currentPage = ref(1)

const filters = reactive({ search: '', status: null })

const dialog        = ref(false)
const saving        = ref(false)
const editing       = ref(null)
const deleteDialog  = ref(false)
const deleting      = ref(false)
const deletingStudent = ref(null)

const emptyForm = { name:'', email:'', phone:'', career:'', status:'active' }
const form = reactive({ ...emptyForm })

const statusOptions = [
  { label:'Activo',   value:'active' },
  { label:'Inactivo', value:'inactive' },
  { label:'Pendiente',value:'pending' },
]

async function loadStudents(page = currentPage.value) {
  loading.value = true
  currentPage.value = page
  try {
    const params = { page, per_page: 10 }
    if (filters.search) params.search = filters.search
    if (filters.status) params.status = filters.status
    const { data } = await studentApi.list(params)
    students.value = data.data
    meta.value = data.meta
  } catch {
    $q.notify({ type:'negative', message:'Error al cargar estudiantes', position:'top-right' })
  } finally {
    loading.value = false
  }
}

function clearFilters() {
  filters.search = ''
  filters.status = null
  loadStudents(1)
}

function openNew() {
  editing.value = null
  Object.assign(form, emptyForm)
  dialog.value = true
}

function openEdit(student) {
  editing.value = student.id
  Object.assign(form, {
    name: student.name, email: student.email, phone: student.phone ?? '',
    career: student.career ?? '', status: student.status,
  })
  dialog.value = true
}

async function saveStudent() {
  if (!form.name || !form.email) {
    $q.notify({ type:'warning', message:'Completa los campos requeridos', position:'top-right' })
    return
  }
  saving.value = true
  try {
    if (editing.value) {
      await studentApi.update(editing.value, form)
      $q.notify({ type:'positive', message:'Estudiante actualizado', position:'top-right' })
    } else {
      await studentApi.create(form)
      $q.notify({ type:'positive', message:'Estudiante creado correctamente', position:'top-right' })
    }
    dialog.value = false
    loadStudents()
  } catch (err) {
    const msg = err.response?.data?.message ?? 'Error al guardar'
    $q.notify({ type:'negative', message: msg, position:'top-right' })
  } finally {
    saving.value = false
  }
}

function confirmDelete(student) {
  deletingStudent.value = student
  deleteDialog.value = true
}

async function deleteStudent() {
  deleting.value = true
  try {
    await studentApi.destroy(deletingStudent.value.id)
    $q.notify({ type:'positive', message:'Estudiante eliminado', position:'top-right' })
    deleteDialog.value = false
    loadStudents()
  } catch {
    $q.notify({ type:'negative', message:'Error al eliminar', position:'top-right' })
  } finally {
    deleting.value = false
  }
}

function gpaColor(gpa) {
  if (!gpa) return 'rgba(255,255,255,0.4)'
  if (gpa >= 9)  return '#10b981'
  if (gpa >= 7)  return '#6366f1'
  if (gpa >= 5)  return '#f59e0b'
  return '#ef4444'
}

function statusBadge(s) {
  return s === 'active' ? 'badge-active' : s === 'pending' ? 'badge-pending' : 'badge-inactive'
}
function statusLabel(s) {
  return s === 'active' ? 'Activo' : s === 'pending' ? 'Pendiente' : 'Inactivo'
}

const columns = [
  { name:'name',    label:'Estudiante',   field:'name',    align:'left',   sortable:true },
  { name:'code',    label:'Código',       field:'code',    align:'left'  },
  { name:'gpa',     label:'Promedio',     field:'gpa',     align:'left',   sortable:true },
  { name:'status',  label:'Estado',       field:'status',  align:'center' },
  { name:'actions', label:'Acciones',     field:'id',      align:'center' },
]

onMounted(() => loadStudents(1))
</script>
