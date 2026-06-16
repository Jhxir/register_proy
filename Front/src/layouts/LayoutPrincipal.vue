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

        <!-- Search -->
        <q-input
          v-model="search"
          dense dark borderless
          placeholder="Buscar..."
          style="width: 220px; background: rgba(255,255,255,0.06); border-radius: 10px; padding: 0 12px;"
        >
          <template #prepend>
            <q-icon name="search" color="white" style="opacity: 0.4;" size="18px" />
          </template>
        </q-input>

        <!-- Notifications -->
        <q-btn flat round icon="notifications_none" color="white" style="opacity: 0.7; margin-left: 8px;">
          <q-badge color="red" floating rounded>3</q-badge>
        </q-btn>

        <!-- Avatar -->
        <q-avatar size="36px" class="user-avatar q-ml-sm cursor-pointer">
          AD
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
            v-for="item in mainMenuItems"
            :key="item.route"
            v-bind="item"
            :mini="miniMode"
            :active="$route.path === item.route"
          />
        </q-list>

        <div v-if="!miniMode" class="sidebar__section-label">Académico</div>
        <q-list padding>
          <SidebarItem
            v-for="item in academicMenuItems"
            :key="item.route"
            v-bind="item"
            :mini="miniMode"
            :active="$route.path === item.route"
          />
        </q-list>

        <div v-if="!miniMode" class="sidebar__section-label">Administración</div>
        <q-list padding>
          <SidebarItem
            v-for="item in adminMenuItems"
            :key="item.route"
            v-bind="item"
            :mini="miniMode"
            :active="$route.path === item.route"
          />
        </q-list>
      </q-scroll-area>

      <!-- Footer -->
      <div class="sidebar__footer">
        <div style="display: flex; align-items: center; gap: 12px;">
          <q-avatar size="36px" class="user-avatar" style="flex-shrink:0;">{{ userInitials }}</q-avatar>
          <div v-if="!miniMode">
            <div style="font-size: 13px; font-weight: 600; color: rgba(255,255,255,0.9);">{{ user?.name ?? 'Admin' }}</div>
            <div style="font-size: 11px; color: rgba(255,255,255,0.4);">Administrador</div>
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
import { useRoute } from 'vue-router'
import { useRouter } from 'vue-router'
import SidebarItem from 'components/ElementoSidebar.vue'
import { useAuth } from 'src/stores/auth.js'

const route  = useRoute()
const router = useRouter()
const { user, logout } = useAuth()

const sidebarOpen = ref(true)
const miniMode = ref(false)
const search = ref('')

function toggleSidebar () {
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

const mainMenuItems = [
  { label: 'Dashboard',   icon: 'dashboard',        iconClass: 'icon-dashboard',  route: '/' },
  { label: 'Eventos',     icon: 'event',              iconClass: 'icon-events',   route: '/events' },
]

const academicMenuItems = [
  { label: 'Estudiantes', icon: 'people',         iconClass: 'icon-students',   route: '/students' },
  { label: 'Docentes',    icon: 'person',          iconClass: 'icon-teachers',   route: '/teachers' },
  { label: 'Cursos',      icon: 'book',            iconClass: 'icon-courses',    route: '/courses' },
  { label: 'Calificaciones', icon: 'grade',        iconClass: 'icon-grades',     route: '/grades' },
  { label: 'Asistencia',  icon: 'fact_check',      iconClass: 'icon-attendance', route: '/attendance' },
  { label: 'Horarios',    icon: 'schedule',        iconClass: 'icon-schedule',   route: '/schedule' },
  { label: 'Biblioteca',  icon: 'local_library',   iconClass: 'icon-library',    route: '/library' },
]

const adminMenuItems = [
  { label: 'Reportes',    icon: 'bar_chart',       iconClass: 'icon-reports',    route: '/reports' },
  { label: 'Configuración',icon: 'settings',       iconClass: 'icon-settings',   route: '/settings' },
  { label: 'Mi Perfil',   icon: 'account_circle',  iconClass: 'icon-profile',    route: '/profile' },
]

const allItems = [...mainMenuItems, ...academicMenuItems, ...adminMenuItems]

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
