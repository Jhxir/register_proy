<template>
  <q-page class="page-wrapper">
    <div class="fade-in-up" style="margin-bottom:24px;">
      <div class="page-title">Mi Perfil</div>
      <div class="page-subtitle">Información de tu cuenta · {{ rolLabel }}</div>
    </div>
    <div class="row q-col-gutter-md">

      <!-- Avatar card -->
      <div class="col-12 col-lg-4 fade-in-up delay-1">
        <q-card flat class="content-card" style="text-align:center;padding:32px 24px;">
          <q-card-section>
            <q-avatar size="90px" style="background:linear-gradient(135deg,#6366f1,#ec4899);font-size:32px;font-weight:800;color:#fff;margin-bottom:16px;">
              {{ initials }}
            </q-avatar>
            <div style="font-size:20px;font-weight:700;color:#fff;">{{ user?.name ?? '—' }}</div>
            <div style="font-size:14px;color:rgba(255,255,255,0.4);margin-top:4px;">{{ user?.email ?? '—' }}</div>
            <div style="margin-top:12px;">
              <span class="badge-active">{{ rolLabel }}</span>
            </div>
            <div style="margin-top:24px;display:flex;justify-content:center;gap:12px;">
              <div style="text-align:center;padding:12px 20px;background:rgba(255,255,255,0.04);border-radius:12px;border:1px solid rgba(255,255,255,0.06);">
                <div style="font-size:22px;font-weight:800;color:#fff;">18</div>
                <div style="font-size:11px;color:rgba(255,255,255,0.4);">Módulos</div>
              </div>
              <div style="text-align:center;padding:12px 20px;background:rgba(255,255,255,0.04);border-radius:12px;border:1px solid rgba(255,255,255,0.06);">
                <div style="font-size:22px;font-weight:800;color:#fff;">Activo</div>
                <div style="font-size:11px;color:rgba(255,255,255,0.4);">Estado</div>
              </div>
            </div>
          </q-card-section>

          <q-separator dark style="opacity:0.08;margin:0 24px;" />

          <q-card-section>
            <q-btn class="btn-outline-light" flat style="width:100%;border-radius:10px;" icon="logout" label="Cerrar Sesión" @click="handleLogout" />
          </q-card-section>
        </q-card>
      </div>

      <!-- Edit form -->
      <div class="col-12 col-lg-8 fade-in-up delay-2">
        <q-card flat class="content-card q-mb-md">
          <div class="content-card__header">
            <div class="content-card__title">Información Personal</div>
          </div>
          <q-card-section style="display:flex;flex-direction:column;gap:16px;padding:24px;">
            <q-input v-model="form.name" dark dense outlined label="Nombre completo" color="indigo-4" />
            <q-input v-model="form.email" dark dense outlined label="Correo electrónico" type="email" color="indigo-4" />
            <q-input dark dense outlined label="Rol" value="Administrador del Sistema" readonly color="grey" />
            <div style="display:flex;justify-content:flex-end;gap:12px;margin-top:8px;">
              <q-btn class="btn-outline-light" flat label="Descartar" @click="resetForm" />
              <q-btn class="btn-gradient" unelevated label="Guardar Cambios" icon="save" :loading="saving" @click="saveProfile" />
            </div>
          </q-card-section>
        </q-card>

        <!-- Change password -->
        <q-card flat class="content-card">
          <div class="content-card__header">
            <div class="content-card__title">Cambiar Contraseña</div>
          </div>
          <q-card-section style="display:flex;flex-direction:column;gap:16px;padding:24px;">
            <q-input v-model="passForm.current" dark dense outlined label="Contraseña actual" :type="showPass?'text':'password'" color="indigo-4">
              <template #append><q-btn flat round dense :icon="showPass?'visibility_off':'visibility'" size="sm" color="grey-5" @click="showPass=!showPass" /></template>
            </q-input>
            <q-input v-model="passForm.new" dark dense outlined label="Nueva contraseña" :type="showPass?'text':'password'" color="indigo-4" />
            <q-input v-model="passForm.confirm" dark dense outlined label="Confirmar contraseña" :type="showPass?'text':'password'" color="indigo-4" />
            <div v-if="passForm.new && passForm.confirm && passForm.new !== passForm.confirm"
              style="font-size:13px;color:#fca5a5;display:flex;align-items:center;gap:6px;">
              <q-icon name="error_outline" size="16px" /> Las contraseñas no coinciden
            </div>
            <div style="display:flex;justify-content:flex-end;">
              <q-btn class="btn-gradient" unelevated label="Cambiar Contraseña" icon="lock_reset" :loading="savingPw" @click="changePassword" />
            </div>
          </q-card-section>
        </q-card>
      </div>
    </div>
  </q-page>
</template>

<script setup>
import { ref, reactive, computed } from 'vue'
import { useRouter } from 'vue-router'
import { useQuasar } from 'quasar'
import { useAuth } from 'src/stores/auth.js'
import { authApi } from 'src/services/api.js'

const $q    = useQuasar()
const router = useRouter()
const { user, logout, updateUser } = useAuth()

const saving   = ref(false)
const showPass = ref(false)
const savingPw = ref(false)

const form = reactive({
  name:  user.value?.name  ?? '',
  email: user.value?.email ?? '',
})

const passForm = reactive({ current:'', new:'', confirm:'' })

const initials = computed(() => {
  const name = user.value?.name ?? 'AD'
  return name.split(' ').slice(0,2).map(w=>w[0]).join('').toUpperCase()
})

const rolLabel = computed(() => {
  const r = user.value?.role ?? 'admin'
  return r === 'admin' ? 'Administrador' : r === 'docente' ? 'Docente' : 'Estudiante'
})

function resetForm() {
  form.name  = user.value?.name  ?? ''
  form.email = user.value?.email ?? ''
}

async function saveProfile() {
  if (!form.name || !form.email) {
    $q.notify({ type:'warning', message:'Nombre y correo son obligatorios', position:'top-right' }); return
  }
  saving.value = true
  try {
    const { data } = await authApi.updateProfile({ name: form.name, email: form.email })
    updateUser(data)
    $q.notify({ type:'positive', message:'Perfil actualizado correctamente', position:'top-right' })
  } catch (err) {
    const msg = err.response?.data?.message ?? 'Error al actualizar el perfil'
    $q.notify({ type:'negative', message: msg, position:'top-right' })
  } finally {
    saving.value = false
  }
}

async function changePassword() {
  if (!passForm.current || !passForm.new) {
    $q.notify({ type:'warning', message:'Completa todos los campos', position:'top-right' }); return
  }
  if (passForm.new !== passForm.confirm) {
    $q.notify({ type:'negative', message:'Las contraseñas no coinciden', position:'top-right' }); return
  }
  savingPw.value = true
  try {
    await authApi.changePassword({ current: passForm.current, new: passForm.new })
    $q.notify({ type:'positive', message:'Contraseña actualizada correctamente', position:'top-right' })
    Object.assign(passForm, { current:'', new:'', confirm:'' })
  } catch (err) {
    const msg = err.response?.data?.message ?? 'Error al cambiar la contraseña'
    $q.notify({ type:'negative', message: msg, position:'top-right' })
  } finally {
    savingPw.value = false
  }
}

async function handleLogout() {
  await logout()
  router.push('/login')
}
</script>
