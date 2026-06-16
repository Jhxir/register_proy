<template>
  <q-page class="page-wrapper">

    <!-- Header -->
    <div class="fade-in-up" style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;flex-wrap:wrap;gap:12px;">
      <div>
        <div class="page-title">Eventos</div>
        <div class="page-subtitle">Calendario de actividades académicas</div>
      </div>
      <q-btn class="btn-gradient" unelevated icon="add" label="Nuevo Evento" @click="openAdd" />
    </div>

    <!-- Filters -->
    <div class="fade-in-up delay-1" style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:20px;">
      <q-select v-model="filterType" dark dense outlined :options="typeOptions" label="Tipo" color="indigo-4"
        style="min-width:160px;" emit-value map-options clearable @update:model-value="loadEvents" />
      <q-select v-model="filterStatus" dark dense outlined :options="statusOptions" label="Estado" color="indigo-4"
        style="min-width:160px;" emit-value map-options clearable @update:model-value="loadEvents" />
    </div>

    <div class="row q-col-gutter-md fade-in-up delay-2">

      <!-- Event list -->
      <div class="col-12 col-lg-8">
        <q-card flat class="content-card">
          <div class="content-card__header">
            <div class="content-card__title">Próximos Eventos</div>
          </div>
          <q-card-section style="padding:0 0 8px;">
            <div v-if="loading" style="text-align:center;padding:48px 0;">
              <q-spinner-dots size="36px" color="indigo-4" />
            </div>
            <div v-else-if="events.length === 0" style="text-align:center;padding:48px 0;color:rgba(255,255,255,0.3);">
              <q-icon name="event_busy" size="40px" style="opacity:0.3;display:block;margin:0 auto 10px;" />
              No hay eventos registrados
            </div>
            <div v-for="e in events" :key="e.id"
              style="display:flex;gap:16px;align-items:center;padding:14px 20px;border-bottom:1px solid rgba(255,255,255,0.05);">
              <!-- Date badge -->
              <div :style="`min-width:52px;height:52px;border-radius:12px;background:${e.color ?? '#6366f1'}22;border:1px solid ${e.color ?? '#6366f1'}44;display:flex;flex-direction:column;align-items:center;justify-content:center;flex-shrink:0;`">
                <div :style="`font-size:18px;font-weight:800;color:${e.color ?? '#6366f1'};`">{{ fmtDay(e.event_date) }}</div>
                <div style="font-size:10px;color:rgba(255,255,255,0.4);text-transform:uppercase;">{{ fmtMonth(e.event_date) }}</div>
              </div>
              <!-- Info -->
              <div style="flex:1;min-width:0;">
                <div style="font-size:15px;font-weight:600;color:#fff;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ e.title }}</div>
                <div style="font-size:12px;color:rgba(255,255,255,0.4);">{{ e.description ?? e.location ?? '—' }}</div>
              </div>
              <!-- Right -->
              <div style="text-align:right;flex-shrink:0;">
                <div style="font-size:12px;color:rgba(255,255,255,0.5);margin-bottom:4px;">{{ e.time ?? '' }}</div>
                <span :style="`font-size:10px;padding:2px 8px;border-radius:6px;background:${statusColor(e.status)}22;color:${statusColor(e.status)};`">
                  {{ statusLabel(e.status) }}
                </span>
              </div>
              <!-- Actions -->
              <div style="display:flex;gap:4px;flex-shrink:0;">
                <q-btn flat round dense icon="edit" size="sm" color="indigo-3" @click="openEdit(e)">
                  <q-tooltip>Editar</q-tooltip>
                </q-btn>
                <q-btn flat round dense icon="delete_outline" size="sm" color="red-4" @click="confirmDelete(e)">
                  <q-tooltip>Eliminar</q-tooltip>
                </q-btn>
              </div>
            </div>
          </q-card-section>
        </q-card>
      </div>

      <!-- Summary -->
      <div class="col-12 col-lg-4">
        <q-card flat class="content-card">
          <div class="content-card__header"><div class="content-card__title">Resumen</div></div>
          <q-card-section>
            <div v-for="s in summary" :key="s.label"
              style="display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid rgba(255,255,255,0.05);">
              <span style="font-size:14px;color:rgba(255,255,255,0.6);">{{ s.label }}</span>
              <span style="font-size:14px;font-weight:700;" :style="`color:${s.color};`">{{ s.value }}</span>
            </div>
          </q-card-section>
        </q-card>
      </div>
    </div>

    <!-- Add/Edit dialog -->
    <q-dialog v-model="dialog" persistent>
      <q-card flat style="min-width:460px;max-width:95vw;background:#1e1f2e;border-radius:16px;border:1px solid rgba(255,255,255,0.08);">
        <q-card-section style="padding:24px 24px 0;">
          <div style="font-size:18px;font-weight:700;color:#fff;">{{ editId ? 'Editar Evento' : 'Nuevo Evento' }}</div>
        </q-card-section>
        <q-card-section style="display:flex;flex-direction:column;gap:14px;padding:20px 24px;">
          <q-input v-model="form.title" dark dense outlined label="Título *" color="indigo-4" />
          <q-input v-model="form.description" dark dense outlined label="Descripción" type="textarea" rows="2" color="indigo-4" />
          <div class="row q-col-gutter-sm">
            <div class="col-7">
              <q-input v-model="form.event_date" dark dense outlined label="Fecha *" type="date" color="indigo-4" />
            </div>
            <div class="col-5">
              <q-input v-model="form.time" dark dense outlined label="Hora" color="indigo-4" placeholder="08:00" />
            </div>
          </div>
          <q-input v-model="form.location" dark dense outlined label="Lugar" color="indigo-4" />
          <div class="row q-col-gutter-sm">
            <div class="col-6">
              <q-select v-model="form.type" dark dense outlined :options="typeOptions" label="Tipo" color="indigo-4" emit-value map-options />
            </div>
            <div class="col-6">
              <q-select v-model="form.status" dark dense outlined :options="statusOptions" label="Estado" color="indigo-4" emit-value map-options />
            </div>
          </div>
          <div style="display:flex;align-items:center;gap:12px;">
            <span style="font-size:13px;color:rgba(255,255,255,0.6);">Color:</span>
            <div v-for="c in colors" :key="c"
              :style="`width:24px;height:24px;border-radius:50%;background:${c};cursor:pointer;border:2px solid ${form.color===c?'#fff':'transparent'};`"
              @click="form.color = c"
            />
          </div>
        </q-card-section>
        <q-card-actions align="right" style="padding:0 24px 20px;gap:8px;">
          <q-btn flat label="Cancelar" color="grey-5" v-close-popup />
          <q-btn class="btn-gradient" unelevated :label="editId ? 'Guardar' : 'Crear'" :loading="saving" @click="save" />
        </q-card-actions>
      </q-card>
    </q-dialog>

    <!-- Delete confirm -->
    <q-dialog v-model="delDialog" persistent>
      <q-card flat style="min-width:340px;background:#1e1f2e;border-radius:16px;border:1px solid rgba(255,255,255,0.08);">
        <q-card-section style="padding:24px;">
          <div style="font-size:17px;font-weight:700;color:#fff;margin-bottom:8px;">¿Eliminar evento?</div>
          <div style="font-size:14px;color:rgba(255,255,255,0.5);">Se eliminará <b style="color:#fff;">{{ delTarget?.title }}</b> de forma permanente.</div>
        </q-card-section>
        <q-card-actions align="right" style="padding:0 24px 20px;gap:8px;">
          <q-btn flat label="Cancelar" color="grey-5" v-close-popup />
          <q-btn unelevated label="Eliminar" color="red-7" :loading="deleting" @click="doDelete" />
        </q-card-actions>
      </q-card>
    </q-dialog>

  </q-page>
</template>

<script setup>
import { ref, reactive, computed, onMounted } from 'vue'
import { useQuasar } from 'quasar'
import { eventApi } from 'src/services/api.js'

const $q = useQuasar()

const events  = ref([])
const loading = ref(false)

const filterType   = ref(null)
const filterStatus = ref(null)

const typeOptions = [
  { label: 'Académico',      value: 'academico' },
  { label: 'Cultural',       value: 'cultural' },
  { label: 'Deportivo',      value: 'deportivo' },
  { label: 'Administrativo', value: 'administrativo' },
]
const statusOptions = [
  { label: 'Planificado', value: 'planificado' },
  { label: 'Confirmado',  value: 'confirmado' },
  { label: 'Cancelado',   value: 'cancelado' },
]
const colors = ['#6366f1','#ef4444','#10b981','#f59e0b','#ec4899','#06b6d4','#8b5cf6','#f97316']

// Summary computed
const summary = computed(() => [
  { label: 'Total eventos',  value: events.value.length, color: '#6366f1' },
  { label: 'Confirmados',    value: events.value.filter(e => e.status === 'confirmado').length,  color: '#10b981' },
  { label: 'Planificados',   value: events.value.filter(e => e.status === 'planificado').length, color: '#f59e0b' },
  { label: 'Cancelados',     value: events.value.filter(e => e.status === 'cancelado').length,   color: '#ef4444' },
])

// Dialog state
const dialog    = ref(false)
const editId    = ref(null)
const saving    = ref(false)
const delDialog = ref(false)
const delTarget = ref(null)
const deleting  = ref(false)

const emptyForm = () => ({
  title: '', description: '', event_date: '', time: '',
  location: '', type: 'academico', status: 'planificado', color: '#6366f1',
})
const form = reactive(emptyForm())

function fmtDay(d)   { return d ? new Date(d + 'T00:00').getDate().toString().padStart(2,'0') : '--' }
function fmtMonth(d) {
  if (!d) return ''
  return new Date(d + 'T00:00').toLocaleString('es', { month: 'short' }).toUpperCase()
}

function statusLabel(s) {
  return s === 'confirmado' ? 'Confirmado' : s === 'cancelado' ? 'Cancelado' : 'Planificado'
}
function statusColor(s) {
  return s === 'confirmado' ? '#10b981' : s === 'cancelado' ? '#ef4444' : '#f59e0b'
}

async function loadEvents() {
  loading.value = true
  try {
    const params = {}
    if (filterType.value)   params.type   = filterType.value
    if (filterStatus.value) params.status = filterStatus.value
    const { data } = await eventApi.list(params)
    events.value = Array.isArray(data) ? data : (data.data ?? [])
  } catch {
    events.value = []
  } finally {
    loading.value = false
  }
}

function openAdd() {
  Object.assign(form, emptyForm())
  editId.value = null
  dialog.value = true
}

function openEdit(e) {
  Object.assign(form, {
    title: e.title, description: e.description ?? '',
    event_date: e.event_date?.slice(0,10) ?? '',
    time: e.time ?? '', location: e.location ?? '',
    type: e.type ?? 'academico', status: e.status ?? 'planificado',
    color: e.color ?? '#6366f1',
  })
  editId.value = e.id
  dialog.value = true
}

async function save() {
  if (!form.title || !form.event_date) {
    $q.notify({ type:'warning', message:'Título y fecha son obligatorios', position:'top-right' }); return
  }
  saving.value = true
  try {
    if (editId.value) {
      await eventApi.update(editId.value, form)
      $q.notify({ type:'positive', message:'Evento actualizado', position:'top-right' })
    } else {
      await eventApi.create(form)
      $q.notify({ type:'positive', message:'Evento creado', position:'top-right' })
    }
    dialog.value = false
    loadEvents()
  } catch {
    $q.notify({ type:'negative', message:'Error al guardar el evento', position:'top-right' })
  } finally {
    saving.value = false
  }
}

function confirmDelete(e) {
  delTarget.value = e
  delDialog.value = true
}

async function doDelete() {
  deleting.value = true
  try {
    await eventApi.destroy(delTarget.value.id)
    $q.notify({ type:'positive', message:'Evento eliminado', position:'top-right' })
    delDialog.value = false
    loadEvents()
  } catch {
    $q.notify({ type:'negative', message:'Error al eliminar', position:'top-right' })
  } finally {
    deleting.value = false
  }
}

onMounted(loadEvents)
</script>
