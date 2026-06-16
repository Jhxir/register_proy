<template>
  <q-page class="page-wrapper">

    <!-- Header -->
    <div class="fade-in-up" style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;flex-wrap:wrap;gap:12px;">
      <div>
        <div class="page-title">Biblioteca</div>
        <div class="page-subtitle">{{ total }} títulos registrados</div>
      </div>
      <q-btn class="btn-gradient" unelevated icon="add" label="Agregar Libro" @click="openAdd" />
    </div>

    <!-- Filters -->
    <div class="fade-in-up delay-1" style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:20px;">
      <q-input v-model="filterSearch" dark dense outlined placeholder="Buscar título o autor..." color="indigo-4"
        style="min-width:200px;flex:1;" @update:model-value="onFilter" clearable>
        <template #prepend><q-icon name="search" color="grey-5" /></template>
      </q-input>
      <q-select v-model="filterCategory" dark dense outlined :options="categoryOptions" label="Categoría"
        color="indigo-4" style="min-width:160px;" emit-value map-options clearable @update:model-value="loadBooks" />
      <q-select v-model="filterAvail" dark dense outlined :options="availOptions" label="Disponibilidad"
        color="indigo-4" style="min-width:160px;" emit-value map-options clearable @update:model-value="loadBooks" />
    </div>

    <!-- Book grid -->
    <div class="row q-col-gutter-md fade-in-up delay-2">
      <div v-if="loading" class="col-12" style="text-align:center;padding:60px 0;">
        <q-spinner-dots size="40px" color="indigo-4" />
      </div>
      <div v-else-if="books.length === 0" class="col-12" style="text-align:center;padding:60px 0;color:rgba(255,255,255,0.3);">
        <q-icon name="menu_book" size="48px" style="opacity:0.3;display:block;margin:0 auto 12px;" />
        No hay libros que coincidan con los filtros
      </div>
      <div v-for="b in books" :key="b.id" class="col-12 col-sm-6 col-lg-3">
        <q-card flat class="content-card" style="height:100%;cursor:default;">
          <q-card-section>
            <div style="height:90px;border-radius:10px;margin-bottom:12px;display:flex;align-items:center;justify-content:center;"
              :style="`background:${b.color ?? '#6366f1'}22;`">
              <q-icon name="menu_book" size="38px" :style="`color:${b.color ?? '#6366f1'};`" />
            </div>
            <div style="font-size:15px;font-weight:600;color:#fff;margin-bottom:2px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ b.title }}</div>
            <div style="font-size:12px;color:rgba(255,255,255,0.4);margin-bottom:6px;">{{ b.author }}</div>
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
              <span style="font-size:11px;color:rgba(255,255,255,0.4);">{{ b.category }}</span>
              <span :class="b.available > 0 ? 'badge-active' : 'badge-inactive'" style="font-size:10px;padding:2px 8px;">
                {{ b.available > 0 ? `${b.available} disp.` : 'Sin stock' }}
              </span>
            </div>
            <div style="font-size:11px;color:rgba(255,255,255,0.3);">{{ b.copies }} copias totales</div>
          </q-card-section>
          <q-card-actions align="right" style="padding:0 12px 12px;">
            <q-btn flat round dense icon="edit" size="sm" color="indigo-3" @click="openEdit(b)">
              <q-tooltip>Editar</q-tooltip>
            </q-btn>
            <q-btn flat round dense icon="delete_outline" size="sm" color="red-4" @click="confirmDelete(b)">
              <q-tooltip>Eliminar</q-tooltip>
            </q-btn>
          </q-card-actions>
        </q-card>
      </div>
    </div>

    <!-- Pagination -->
    <div v-if="lastPage > 1" style="display:flex;justify-content:center;margin-top:24px;">
      <q-pagination v-model="page" :max="lastPage" :max-pages="6" boundary-numbers color="indigo-4"
        active-color="indigo" @update:model-value="loadBooks" />
    </div>

    <!-- Add/Edit dialog -->
    <q-dialog v-model="dialog" persistent>
      <q-card flat style="min-width:440px;max-width:95vw;background:#1e1f2e;border-radius:16px;border:1px solid rgba(255,255,255,0.08);">
        <q-card-section style="padding:24px 24px 0;">
          <div style="font-size:18px;font-weight:700;color:#fff;">{{ editId ? 'Editar Libro' : 'Agregar Libro' }}</div>
        </q-card-section>
        <q-card-section style="display:flex;flex-direction:column;gap:14px;padding:20px 24px;">
          <q-input v-model="form.title" dark dense outlined label="Título *" color="indigo-4" />
          <q-input v-model="form.author" dark dense outlined label="Autor *" color="indigo-4" />
          <q-input v-model="form.category" dark dense outlined label="Categoría *" color="indigo-4" />
          <q-input v-model="form.isbn" dark dense outlined label="ISBN" color="indigo-4" />
          <div class="row q-col-gutter-sm">
            <div class="col-6">
              <q-input v-model.number="form.copies" dark dense outlined label="Copias totales" type="number" min="1" color="indigo-4" />
            </div>
            <div class="col-6">
              <q-input v-model.number="form.available" dark dense outlined label="Disponibles" type="number" min="0" color="indigo-4" />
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
          <q-btn class="btn-gradient" unelevated :label="editId ? 'Guardar' : 'Agregar'" :loading="saving" @click="save" />
        </q-card-actions>
      </q-card>
    </q-dialog>

    <!-- Delete confirm -->
    <q-dialog v-model="delDialog" persistent>
      <q-card flat style="min-width:340px;background:#1e1f2e;border-radius:16px;border:1px solid rgba(255,255,255,0.08);">
        <q-card-section style="padding:24px;">
          <div style="font-size:17px;font-weight:700;color:#fff;margin-bottom:8px;">¿Eliminar libro?</div>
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
import { ref, reactive, onMounted } from 'vue'
import { useQuasar } from 'quasar'
import { bookApi } from 'src/services/api.js'

const $q = useQuasar()

const books    = ref([])
const total    = ref(0)
const page     = ref(1)
const lastPage = ref(1)
const loading  = ref(false)

const filterSearch   = ref('')
const filterCategory = ref(null)
const filterAvail    = ref(null)

const availOptions   = [
  { label: 'Disponibles', value: 'available' },
  { label: 'Sin stock',   value: 'unavailable' },
]
const categoryOptions = ref([])

const colors = ['#6366f1','#06b6d4','#10b981','#f59e0b','#ec4899','#8b5cf6','#14b8a6','#f97316']

// Dialog state
const dialog   = ref(false)
const editId   = ref(null)
const saving   = ref(false)
const delDialog  = ref(false)
const delTarget  = ref(null)
const deleting   = ref(false)

const emptyForm = () => ({ title:'', author:'', category:'', isbn:'', copies:1, available:1, color:'#6366f1', status:'active' })
const form = reactive(emptyForm())

let filterTimer = null
function onFilter() {
  clearTimeout(filterTimer)
  filterTimer = setTimeout(loadBooks, 400)
}

async function loadBooks() {
  loading.value = true
  try {
    const params = { page: page.value }
    if (filterSearch.value)   params.search   = filterSearch.value
    if (filterCategory.value) params.category = filterCategory.value
    if (filterAvail.value)    params.available = filterAvail.value === 'available' ? 1 : 0
    const { data } = await bookApi.list(params)
    books.value    = data.data ?? data
    total.value    = data.total ?? books.value.length
    lastPage.value = data.last_page ?? 1
  } catch {
    books.value = []
  } finally {
    loading.value = false
  }
}

async function loadCategories() {
  try {
    const { data } = await bookApi.categories()
    categoryOptions.value = data.map(c => ({ label: c, value: c }))
  } catch { /* ignore */ }
}

function openAdd() {
  Object.assign(form, emptyForm())
  editId.value = null
  dialog.value = true
}

function openEdit(b) {
  Object.assign(form, {
    title: b.title, author: b.author, category: b.category,
    isbn: b.isbn ?? '', copies: b.copies, available: b.available,
    color: b.color ?? '#6366f1', status: b.status,
  })
  editId.value = b.id
  dialog.value = true
}

async function save() {
  if (!form.title || !form.author || !form.category) {
    $q.notify({ type:'warning', message:'Título, autor y categoría son obligatorios', position:'top-right' }); return
  }
  saving.value = true
  try {
    if (editId.value) {
      await bookApi.update(editId.value, form)
      $q.notify({ type:'positive', message:'Libro actualizado', position:'top-right' })
    } else {
      await bookApi.create(form)
      $q.notify({ type:'positive', message:'Libro agregado', position:'top-right' })
    }
    dialog.value = false
    loadBooks()
    loadCategories()
  } catch {
    $q.notify({ type:'negative', message:'Error al guardar el libro', position:'top-right' })
  } finally {
    saving.value = false
  }
}

function confirmDelete(b) {
  delTarget.value = b
  delDialog.value = true
}

async function doDelete() {
  deleting.value = true
  try {
    await bookApi.destroy(delTarget.value.id)
    $q.notify({ type:'positive', message:'Libro eliminado', position:'top-right' })
    delDialog.value = false
    loadBooks()
    loadCategories()
  } catch {
    $q.notify({ type:'negative', message:'Error al eliminar', position:'top-right' })
  } finally {
    deleting.value = false
  }
}

onMounted(() => {
  loadBooks()
  loadCategories()
})
</script>
