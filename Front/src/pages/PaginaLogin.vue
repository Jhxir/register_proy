<template>
  <div class="login-bg">
    <!-- Decorative blobs -->
    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>
    <div class="blob blob-3"></div>

    <div class="login-card fade-in-up">

      <!-- Logo -->
      <div class="login-card__logo">
        <div class="logo-icon">
          <q-icon name="school" size="32px" color="white" />
        </div>
        <div>
          <div style="font-size: 22px; font-weight: 800; color: #fff; letter-spacing: -0.5px;">AcadémicoPro</div>
          <div style="font-size: 12px; color: rgba(255,255,255,0.4);">Sistema de Gestión Académica</div>
        </div>
      </div>

      <!-- Title -->
      <div style="margin-bottom: 28px;">
        <h2 style="font-size: 26px; font-weight: 700; color: #fff; margin: 0 0 6px;">Iniciar Sesión</h2>
        <p style="font-size: 14px; color: rgba(255,255,255,0.5); margin: 0;">Ingresa tus credenciales para continuar</p>
      </div>

      <!-- Error alert -->
      <div v-if="errorMsg" class="login-error">
        <q-icon name="error_outline" size="18px" />
        {{ errorMsg }}
      </div>

      <!-- Form -->
      <form @submit.prevent="handleLogin">
        <div class="login-field">
          <label class="login-label">Correo electrónico</label>
          <q-input
            v-model="form.email"
            dark dense outlined
            type="email"
            placeholder="admin@academico.edu"
            color="indigo-4"
            :disable="loading"
            :rules="[v => !!v || 'Campo requerido', v => /.+@.+/.test(v) || 'Email inválido']"
            no-error-icon
          >
            <template #prepend>
              <q-icon name="alternate_email" color="indigo-4" size="18px" />
            </template>
          </q-input>
        </div>

        <div class="login-field">
          <label class="login-label">Contraseña</label>
          <q-input
            v-model="form.password"
            dark dense outlined
            :type="showPassword ? 'text' : 'password'"
            placeholder="••••••••"
            color="indigo-4"
            :disable="loading"
            :rules="[v => !!v || 'Campo requerido']"
            no-error-icon
          >
            <template #prepend>
              <q-icon name="lock_outline" color="indigo-4" size="18px" />
            </template>
            <template #append>
              <q-btn flat round dense size="sm"
                :icon="showPassword ? 'visibility_off' : 'visibility'"
                color="grey-5"
                @click="showPassword = !showPassword"
              />
            </template>
          </q-input>
        </div>

        <!-- Remember / forgot -->
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
          <q-checkbox v-model="form.remember" dark color="indigo-4" label="Recordarme" style="font-size: 13px; color: rgba(255,255,255,0.6);" />
          <span style="font-size: 13px; color: #818cf8; cursor: pointer;">¿Olvidaste tu contraseña?</span>
        </div>

        <!-- Submit -->
        <q-btn
          type="submit"
          :loading="loading"
          class="btn-gradient"
          style="width: 100%; height: 48px; font-size: 15px; font-weight: 600; border-radius: 12px;"
          unelevated
          no-caps
        >
          <template #default>
            <span v-if="!loading">Iniciar Sesión</span>
          </template>
          <template #loading>
            <q-spinner-dots size="24px" color="white" />
          </template>
        </q-btn>
      </form>

      <!-- Demo credentials hint -->
      <div class="login-hint">
        <q-icon name="info_outline" size="14px" style="margin-right: 6px;" />
        Demo: <strong>admin@academico.edu</strong> / <strong>admin1234</strong>
      </div>

      <!-- Footer -->
      <div style="text-align: center; margin-top: 24px; font-size: 12px; color: rgba(255,255,255,0.2);">
        AcadémicoPro v2.0 · © {{ new Date().getFullYear() }}
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuth } from 'src/stores/auth.js'

const router   = useRouter()
const { login } = useAuth()

const form = ref({ email: 'admin@academico.edu', password: 'admin1234', remember: false })
const loading     = ref(false)
const errorMsg    = ref('')
const showPassword = ref(false)

async function handleLogin() {
  errorMsg.value = ''
  if (!form.value.email || !form.value.password) {
    errorMsg.value = 'Por favor completa todos los campos.'
    return
  }
  loading.value = true
  try {
    await login(form.value.email, form.value.password)
    router.push('/')
  } catch (err) {
    errorMsg.value = err.response?.data?.message
      ?? err.response?.data?.errors?.email?.[0]
      ?? 'Error al iniciar sesión. Intenta de nuevo.'
  } finally {
    loading.value = false
  }
}
</script>

<style scoped>
.login-bg {
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  background: linear-gradient(135deg, #0d1117 0%, #0f172a 50%, #1a1f35 100%);
  padding: 24px;
  position: relative;
  overflow: hidden;
}

.blob {
  position: absolute;
  border-radius: 50%;
  filter: blur(80px);
  pointer-events: none;
}
.blob-1 { width: 400px; height: 400px; background: rgba(99,102,241,0.15); top: -100px; left: -100px; }
.blob-2 { width: 350px; height: 350px; background: rgba(236,72,153,0.1);  bottom: -80px; right: -80px; }
.blob-3 { width: 250px; height: 250px; background: rgba(6,182,212,0.08);  top: 40%; left: 55%; }

.login-card {
  width: 100%;
  max-width: 440px;
  background: rgba(255,255,255,0.04);
  border: 1px solid rgba(255,255,255,0.1);
  border-radius: 24px;
  backdrop-filter: blur(20px);
  padding: 40px;
  position: relative;
  z-index: 1;
}

.login-card__logo {
  display: flex;
  align-items: center;
  gap: 14px;
  margin-bottom: 32px;
}

.logo-icon {
  width: 52px;
  height: 52px;
  border-radius: 14px;
  background: linear-gradient(135deg, #6366f1, #ec4899);
  display: flex;
  align-items: center;
  justify-content: center;
  box-shadow: 0 8px 24px rgba(99,102,241,0.35);
}

.login-field { margin-bottom: 16px; }

.login-label {
  display: block;
  font-size: 13px;
  font-weight: 500;
  color: rgba(255,255,255,0.6);
  margin-bottom: 6px;
}

.login-error {
  display: flex;
  align-items: center;
  gap: 8px;
  background: rgba(239,68,68,0.12);
  border: 1px solid rgba(239,68,68,0.3);
  border-radius: 10px;
  padding: 12px 16px;
  font-size: 13px;
  color: #fca5a5;
  margin-bottom: 20px;
}

.login-hint {
  display: flex;
  align-items: center;
  justify-content: center;
  margin-top: 20px;
  padding: 10px 16px;
  background: rgba(99,102,241,0.08);
  border: 1px solid rgba(99,102,241,0.2);
  border-radius: 10px;
  font-size: 12px;
  color: rgba(255,255,255,0.5);
}
.login-hint strong { color: rgba(255,255,255,0.8); margin: 0 2px; }
</style>
