<template>
  <q-layout view="lHh Lpr lFf">

    <!-- Header -->
    <q-header class="app-header">
      <q-toolbar style="min-height: 64px; padding: 0 20px;">
        <q-btn flat round dense
          :icon="sidebarOpen ? 'menu_open' : 'menu'"
          color="white"
          style="opacity: 0.7;"
          @click="toggleSidebar"
        />

        <!-- Breadcrumb / Page title -->
        <div class="q-ml-md" style="flex: 1;">
          <div style="font-size: 15px; font-weight: 600; color: rgba(255,255,255,0.9);">
            {{ currentPageTitle }}
          </div>
        </div>

        <!-- Search with dropdown -->
        <div style="position: relative;">
          <q-input
            v-model="search"
            dense dark borderless
            placeholder="Buscar..."
            style="width: 220px; background: rgba(255,255,255,0.06); border-radius: 10px; padding: 0 12px;"
            @update:model-value="onSearchInput"
            @focus="searchFocused = true"
            @blur="onSearchBlur"
          >
            <template #prepend>
              <q-icon name="search" color="white" style="opacity: 0.4;" size="18px" />
            </template>
            <template #append>
              <q-spinner v-if="searching" size="14px" color="white" style="opacity:0.5;" />
              <q-icon v-else-if="search" name="close" color="white" size="14px" style="opacity:0.4;cursor:pointer;" @click="clearSearch" />
            </template>
          </q-input>

          <!-- Results dropdown -->
          <div v-if="showResults" style="
            position: absolute; top: calc(100% + 8px); right: 0;
            width: 320px; background: #1e1f2e; border-radius: 14px;
            border: 1px solid rgba(255,255,255,0.08); box-shadow: 0 16px 40px rgba(0,0,0,0.5);
            z-index: 9999; overflow: hidden;
          ">
            <div v-if="searchResults.length === 0" style="padding: 20px; text-align: center; color: rgba(255,255,255,0.4); font-size: 13px;">
              Sin resultados para "{{ search }}"
            </div>
            <div v-for="r in searchResults" :key="`${r.type}-${r.id}`"
              style="display: flex; align-items: center; gap: 12px; padding: 10px 16px; cursor: pointer; transition: background 0.15s;"
              @mouseenter="e => e.currentTarget.style.background='rgba(255,255,255,0.05)'"
              @mouseleave="e => e.currentTarget.style.background=''"
              @mousedown.prevent="goToResult(r)"
            >
              <div :style="`width:36px;height:36px;border-radius:10px;display:flex;align-items:center;justify-content:center;background:${typeColor(r.type)}22;flex-shrink:0;`">
                <q-icon :name="typeIcon(r.type)" size="18px" :style="`color:${typeColor(r.type)};`" />
              </div>
              <div style="flex:1;min-width:0;">
                <div style="font-size:13px;font-weight:600;color:#fff;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ r.name }}</div>
                <div style="font-size:11px;color:rgba(255,255,255,0.4);">{{ r.subtitle }}</div>
              </div>
              <span :style="`font-size:10px;padding:2px 8px;border-radius:6px;background:${typeColor(r.type)}22;color:${typeColor(r.type)};white-space:nowrap;`">{{ r.type }}</span>
            </div>
          </div>
        </div>

        <!-- Notifications -->
        <q-btn flat round icon="notifications_none" color="white" style="opacity: 0.7; margin-left: 8px;">
          <q-badge color="red" floating rounded>3</q-badge>
        </q-btn>

        <!-- Avatar -->
        <q-avatar size="36px" class="user-avatar q-ml-sm cursor-pointer">
          {{ userInitials }}
        </q-avatar>
      </q-toolbar>
    </q-header>

    <!-- Sidebar Drawer -->
    <q-drawer
      v-model="sidebarOpen"
      show-if-above
      :width="280"
      :mini="miniMode"
      :mini-width="80"
      class="sidebar"
    >
      <!-- Logo -->
      <div class="sidebar__logo-area" :class="{ 'text-center': miniMode }">
        <div style="display: flex; align-items: center; gap: 12px;">
          <div style="
            width: 40px; height: 40px; border-radius: 12px; flex-shrink: 0;
            background: linear-gradient(135deg, #6366f1, #ec4899);
            display: flex; align-items: center; justify-content: center;
            font-size: 20px; color: white;
          ">
            <q-icon name="school" />
          </div>
          <div v-if="!miniMode">
            <div class="sidebar__logo-title">Académico</div>
            <div class="sidebar__logo-sub">Sistema Académico </div>
          </div>
        </div>
      </div>

      <!-- Collapse toggle -->
      <div style="display: flex; justify-content: flex-end; padding: 8px 10px 0;">
        <q-btn flat round dense size="sm"
          :icon="miniMode ? 'chevron_right' : 'chevron_left'"
          style="color: rgba(255,255,255,0.3);"
          @click="miniMode = !miniMode"
        />
      </div>

      <!-- Navigation -->
      <q-scroll-area style="height: calc(100% - 180px);">
        <div v-if="!miniMode" class="sidebar__section-label">Principal</div>
        <q-list padding>
          <SidebarItem
            v-for="item in visibleMainItems"
            :key="item.route"
            v-bind="item"
            :mini="miniMode"
            :active="$route.path === item.route"
          />
        </q-list>

        <template v-if="visibleAcademicItems.length">
          <div v-if="!miniMode" class="sidebar__section-label">Académico</div>
          <q-list padding>
            <SidebarItem
              v-for="item in visibleAcademicItems"
              :key="item.route"
              v-bind="item"
              :mini="miniMode"
              :active="$route.path === item.route"
            />
          </q-list>
        </template>

        <template v-if="visibleAdminItems.length">
          <div v-if="!miniMode" class="sidebar__section-label">Administración</div>
          <q-list padding>
            <SidebarItem
              v-for="item in visibleAdminItems"
              :key="item.route"
              v-bind="item"
              :mini="miniMode"
              :active="$route.path === item.route"
            />
          </q-list>
        </template>
      </q-scroll-area>

      <!-- Footer -->
      <div class="sidebar__footer">
        <div style="display: flex; align-items: center; gap: 12px;">
          <q-avatar size="36px" class="user-avatar" style="flex-shrink:0;">{{ userInitials }}</q-avatar>
          <div v-if="!miniMode">
            <div style="font-size: 13px; font-weight: 600; color: rgba(255,255,255,0.9);">{{ user?.name ?? 'Admin' }}</div>
            <div style="font-size: 11px; color: rgba(255,255,255,0.4); text-transform: capitalize;">{{ rolLabel }}</div>
          </div>
          <q-btn v-if="!miniMode" flat round dense icon="logout" size="sm"
            style="color: rgba(255,255,255,0.3); margin-left: auto;"
            @click="handleLogout"
          >
            <q-tooltip>Cerrar sesión</q-tooltip>
          </q-btn>
        </div>
      </div>
    </q-drawer>

    <!-- Page Content -->
    <q-page-container>
      <router-view v-slot="{ Component }">
        <transition name="fade-page" mode="out-in">
          <component :is="Component" />
        </transition>
      </router-view>
    </q-page-container>

  </q-layout>
</template>

<script setup>
import { ref, computed } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import SidebarItem from 'components/ElementoSidebar.vue'
import { useAuth } from 'src/stores/auth.js'
import { authApi } from 'src/services/api.js'

const route  = useRoute()
const router = useRouter()
const { user, logout, isAdmin } = useAuth()

const sidebarOpen = ref(true)
const miniMode    = ref(false)

// Search state
const search        = ref('')
const searching     = ref(false)
const searchResults = ref([])
const searchFocused = ref(false)
let   searchTimer   = null

const showResults = computed(() =>
  searchFocused.value && search.value.length >= 2
)

function onSearchInput() {
  clearTimeout(searchTimer)
  if (search.value.length < 2) { searchResults.value = []; return }
  searchTimer = setTimeout(doSearch, 350)
}

async function doSearch() {
  searching.value = true
  try {
    const { data } = await authApi.search(search.value)
    searchResults.value = data
  } catch {
    searchResults.value = []
  } finally {
    searching.value = false
  }
}

function clearSearch() {
  search.value = ''
  searchResults.value = []
}

function onSearchBlur() {
  setTimeout(() => { searchFocused.value = false }, 200)
}

function goToResult(r) {
  router.push(r.route)
  clearSearch()
  searchFocused.value = false
}

function typeIcon(type) {
  if (type === 'Estudiante') return 'person'
  if (type === 'Docente')    return 'school'
  return 'book'
}

function typeColor(type) {
  if (type === 'Estudiante') return '#6366f1'
  if (type === 'Docente')    return '#10b981'
  return '#f59e0b'
}

function toggleSidebar() {
  if (window.innerWidth < 1024) {
    sidebarOpen.value = !sidebarOpen.value
  } else {
    miniMode.value = !miniMode.value
  }
}

async function handleLogout() {
  await logout()
  router.push('/login')
}

const userInitials = computed(() => {
  const name = user.value?.name ?? 'AD'
  return name.split(' ').slice(0,2).map(w => w[0]).join('').toUpperCase()
})

const rolLabel = computed(() => {
  const r = user.value?.role ?? 'admin'
  return r === 'admin' ? 'Administrador' : r === 'docente' ? 'Docente' : 'Estudiante'
})

const allMainItems = [
  { label: 'Dashboard', icon: 'dashboard', iconClass: 'icon-dashboard', route: '/' },
  { label: 'Eventos',   icon: 'event',     iconClass: 'icon-events',   route: '/events' },
]

const allAcademicItems = [
  { label: 'Estudiantes',    icon: 'people',        iconClass: 'icon-students',   route: '/students',   adminOnly: true },
  { label: 'Docentes',       icon: 'person',        iconClass: 'icon-teachers',   route: '/teachers',   adminOnly: true },
  { label: 'Cursos',         icon: 'book',          iconClass: 'icon-courses',    route: '/courses' },
  { label: 'Calificaciones', icon: 'grade',         iconClass: 'icon-grades',     route: '/grades' },
  { label: 'Asistencia',     icon: 'fact_check',    iconClass: 'icon-attendance', route: '/attendance' },
  { label: 'Horarios',       icon: 'schedule',      iconClass: 'icon-schedule',   route: '/schedule' },
  { label: 'Biblioteca',     icon: 'local_library', iconClass: 'icon-library',    route: '/library' },
]

const allAdminItems = [
  { label: 'Reportes',      icon: 'bar_chart',      iconClass: 'icon-reports',  route: '/reports',  adminOnly: true },
  { label: 'Configuración', icon: 'settings',       iconClass: 'icon-settings', route: '/settings', adminOnly: true },
  { label: 'Mi Perfil',     icon: 'account_circle', iconClass: 'icon-profile',  route: '/profile' },
]

const visibleMainItems     = computed(() => allMainItems)
const visibleAcademicItems = computed(() => allAcademicItems.filter(i => !i.adminOnly || isAdmin.value))
const visibleAdminItems    = computed(() => allAdminItems.filter(i => !i.adminOnly || isAdmin.value))

const allItems = [...allMainItems, ...allAcademicItems, ...allAdminItems]

const currentPageTitle = computed(() => {
  const found = allItems.find(i => i.route === route.path)
  return found ? found.label : 'Sistema Académico'
})
</script>

<style scoped>
.fade-page-enter-active,
.fade-page-leave-active { transition: opacity 0.2s ease, transform 0.2s ease; }
.fade-page-enter-from { opacity: 0; transform: translateY(8px); }
.fade-page-leave-to   { opacity: 0; transform: translateY(-8px); }
</style>
