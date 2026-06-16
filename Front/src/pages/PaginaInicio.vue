<template>
  <q-page class="page-wrapper">

    <!-- Header -->
    <div class="fade-in-up" style="margin-bottom: 28px;">
      <div class="page-title">Panel de Control</div>
      <div class="page-subtitle">Bienvenido de vuelta · {{ today }}</div>
    </div>

    <!-- Loading skeleton -->
    <template v-if="loading">
      <div class="row q-col-gutter-md q-mb-lg">
        <div class="col-12 col-sm-6 col-lg-3" v-for="i in 4" :key="i">
          <q-card flat class="content-card" style="height: 140px;">
            <q-card-section>
              <q-skeleton type="rect" style="height: 20px; width: 60%; margin-bottom: 12px;" dark />
              <q-skeleton type="rect" style="height: 40px; width: 40%;" dark />
            </q-card-section>
          </q-card>
        </div>
      </div>
    </template>

    <!-- Stats loaded -->
    <template v-else>
      <!-- Stat Cards -->
      <div class="row q-col-gutter-md q-mb-lg">
        <div class="col-12 col-sm-6 col-lg-3 fade-in-up" :class="`delay-${i+1}`"
          v-for="(card, i) in statCards" :key="card.label">
          <q-card flat class="stat-card" :class="card.colorClass">
            <q-card-section style="padding: 24px; position: relative; overflow: hidden;">
              <div class="stat-card__circle"></div>
              <div class="stat-card__circle-inner"></div>
              <div class="stat-card__icon">
                <q-icon :name="card.icon" size="26px" color="white" />
              </div>
              <div class="stat-card__value">{{ card.value }}</div>
              <div class="stat-card__label">{{ card.label }}</div>
              <div class="stat-card__trend">
                <span class="trend-up">↑ {{ card.trend }}</span>&nbsp;este mes
              </div>
            </q-card-section>
          </q-card>
        </div>
      </div>

      <!-- Bottom Row -->
      <div class="row q-col-gutter-md">

        <!-- Recent Students -->
        <div class="col-12 fade-in-up delay-4">
          <q-card flat class="content-card">
            <div class="content-card__header">
              <div class="content-card__title">Estudiantes Recientes</div>
              <q-btn flat dense label="Ver todos" color="indigo-4" size="sm" to="/students" />
            </div>
            <q-card-section style="padding-top:0;">
              <template v-if="stats.recentStudents?.length">
                <q-item v-for="s in stats.recentStudents" :key="s.id"
                  style="padding:12px 0; border-bottom:1px solid rgba(255,255,255,0.05);">
                  <q-item-section avatar>
                    <q-avatar size="38px" class="user-avatar" style="font-size:13px;">{{ s.avatar }}</q-avatar>
                  </q-item-section>
                  <q-item-section>
                    <q-item-label style="color:rgba(255,255,255,0.9);font-weight:500;font-size:14px;">{{ s.name }}</q-item-label>
                    <q-item-label caption style="color:rgba(255,255,255,0.4);font-size:12px;">{{ s.code }}</q-item-label>
                  </q-item-section>
                  <q-item-section side>
                    <div style="text-align:right;">
                      <div style="font-size:15px;font-weight:700;color:#fff;">{{ s.gpa ?? '—' }}</div>
                      <span :class="s.status==='active'?'badge-active':s.status==='pending'?'badge-pending':'badge-inactive'">
                        {{ statusLabel(s.status) }}
                      </span>
                    </div>
                  </q-item-section>
                </q-item>
              </template>
              <div v-else style="text-align:center;padding:32px;color:rgba(255,255,255,0.3);font-size:14px;">
                <q-icon name="people_outline" size="40px" style="display:block;margin:0 auto 8px;opacity:0.3;" />
                No hay estudiantes registrados aún
              </div>
            </q-card-section>
          </q-card>
        </div>
      </div>
    </template>
  </q-page>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { dashboardApi } from 'src/services/api.js'
import { useQuasar } from 'quasar'

const $q      = useQuasar()
const loading = ref(true)
const stats   = ref({})
const today = computed(() =>
  new Date().toLocaleDateString('es-ES', { weekday: 'long', day: 'numeric', month: 'long' })
)

const statCards = computed(() => [
  { icon:'people',   label:'Total Estudiantes', value: stats.value.totalStudents ?? 0, trend:'+12%', colorClass:'stat-card--purple' },
  { icon:'person',   label:'Docentes Activos',  value: stats.value.activeTeachers ?? 0, trend:'+3%',  colorClass:'stat-card--green'  },
  { icon:'book',     label:'Cursos Activos',    value: stats.value.totalCourses ?? 0,   trend:'+5%',  colorClass:'stat-card--blue'   },
  { icon:'grade',    label:'Promedio General',  value: stats.value.avgGpa ?? '0.00',    trend:'+0.4', colorClass:'stat-card--orange' },
])

function statusLabel(s) {
  return s === 'active' ? 'Activo' : s === 'pending' ? 'Pendiente' : 'Inactivo'
}

async function loadStats() {
  loading.value = true
  try {
    const { data } = await dashboardApi.stats()
    stats.value = data
  } catch {
    $q.notify({ type: 'negative', message: 'No se pudieron cargar las estadísticas', position: 'top-right' })
  } finally {
    loading.value = false
  }
}

onMounted(loadStats)
</script>
