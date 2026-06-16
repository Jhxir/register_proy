import axios from 'axios'

const api = axios.create({
  baseURL: 'http://localhost:8000/api',
  headers: { 'Accept': 'application/json', 'Content-Type': 'application/json' },
})

api.interceptors.request.use(config => {
  const token = localStorage.getItem('auth_token')
  if (token) config.headers.Authorization = `Bearer ${token}`
  return config
})

api.interceptors.response.use(
  res => res,
  err => {
    if (err.response?.status === 401) {
      localStorage.removeItem('auth_token')
      localStorage.removeItem('auth_user')
      window.location.href = '/login'
    }
    return Promise.reject(err)
  }
)

export default api

// ── Auth ─────────────────────────────────────────────────────────────────────
export const authApi = {
  login:          data => api.post('/login', data),
  logout:         ()   => api.post('/logout'),
  me:             ()   => api.get('/me'),
  updateProfile:  data => api.put('/profile', data),
  changePassword: data => api.put('/profile/password', data),
  search:         q    => api.get('/search', { params: { q } }),
}

// ── Dashboard ─────────────────────────────────────────────────────────────────
export const dashboardApi = {
  stats: () => api.get('/dashboard/stats'),
}

// ── Students ──────────────────────────────────────────────────────────────────
export const studentApi = {
  list:    params      => api.get('/students', { params }),
  show:    id          => api.get(`/students/${id}`),
  create:  data        => api.post('/students', data),
  update:  (id, data)  => api.put(`/students/${id}`, data),
  destroy: id          => api.delete(`/students/${id}`),
}

// ── Teachers ──────────────────────────────────────────────────────────────────
export const teacherApi = {
  list:    params      => api.get('/teachers', { params }),
  show:    id          => api.get(`/teachers/${id}`),
  create:  data        => api.post('/teachers', data),
  update:  (id, data)  => api.put(`/teachers/${id}`, data),
  destroy: id          => api.delete(`/teachers/${id}`),
}

// ── Courses ───────────────────────────────────────────────────────────────────
export const courseApi = {
  list:    params      => api.get('/courses', { params }),
  show:    id          => api.get(`/courses/${id}`),
  create:  data        => api.post('/courses', data),
  update:  (id, data)  => api.put(`/courses/${id}`, data),
  destroy: id          => api.delete(`/courses/${id}`),
}

// ── Grades ────────────────────────────────────────────────────────────────────
export const gradeApi = {
  list:   params      => api.get('/grades', { params }),
  create: data        => api.post('/grades', data),
  update: (id, data)  => api.put(`/grades/${id}`, data),
}

// ── Attendance ────────────────────────────────────────────────────────────────
export const attendanceApi = {
  list:   params      => api.get('/attendance', { params }),
  save:   records     => api.post('/attendance', { records }),
  update: (id, data)  => api.put(`/attendance/${id}`, data),
}

// ── Books ─────────────────────────────────────────────────────────────────────
export const bookApi = {
  list:       params      => api.get('/books', { params }),
  categories: ()          => api.get('/books/categories'),
  create:     data        => api.post('/books', data),
  update:     (id, data)  => api.put(`/books/${id}`, data),
  destroy:    id          => api.delete(`/books/${id}`),
}

// ── Events ────────────────────────────────────────────────────────────────────
export const eventApi = {
  list:    params      => api.get('/events', { params }),
  create:  data        => api.post('/events', data),
  update:  (id, data)  => api.put(`/events/${id}`, data),
  destroy: id          => api.delete(`/events/${id}`),
}

// ── Payments ──────────────────────────────────────────────────────────────────
export const paymentApi = {
  list:    params      => api.get('/payments', { params }),
  create:  data        => api.post('/payments', data),
  update:  (id, data)  => api.put(`/payments/${id}`, data),
  destroy: id          => api.delete(`/payments/${id}`),
}
