import { reactive, computed } from 'vue'
import { authApi } from 'src/services/api.js'

const state = reactive({
  token: localStorage.getItem('auth_token') ?? null,
  user:  JSON.parse(localStorage.getItem('auth_user') ?? 'null'),
})

export const useAuth = () => {
  const isAuthenticated = computed(() => !!state.token)
  const user  = computed(() => state.user)
  const role  = computed(() => state.user?.role ?? 'admin')
  const isAdmin    = computed(() => role.value === 'admin')
  const isDocente  = computed(() => role.value === 'docente')
  const isEstudiante = computed(() => role.value === 'estudiante')

  async function login(email, password) {
    const { data } = await authApi.login({ email, password })
    state.token = data.token
    state.user  = data.user
    localStorage.setItem('auth_token', data.token)
    localStorage.setItem('auth_user',  JSON.stringify(data.user))
  }

  async function logout() {
    try { await authApi.logout() } catch { /* token may already be invalid */ }
    state.token = null
    state.user  = null
    localStorage.removeItem('auth_token')
    localStorage.removeItem('auth_user')
  }

  function updateUser(userData) {
    state.user = { ...state.user, ...userData }
    localStorage.setItem('auth_user', JSON.stringify(state.user))
  }

  return { isAuthenticated, user, role, isAdmin, isDocente, isEstudiante, login, logout, updateUser }
}
