import axios from 'axios'
const api = axios.create({ baseURL: '/api/v1', headers: { 'Accept': 'application/json' } })
api.interceptors.request.use(c => { const t = localStorage.getItem('token'); if (t) c.headers.Authorization = `Bearer ${t}`; return c })
api.interceptors.response.use(r => r, e => { if (e.response?.status === 401) { localStorage.removeItem('token'); window.location.href = '/login' }; return Promise.reject(e) })

export const auth = { login: d => api.post('/auth/login', d), me: () => api.get('/auth/me') }
export const projects = { list: () => api.get('/projects'), show: id => api.get(`/projects/${id}`), dashboard: id => api.get(`/projects/${id}/dashboard`) }
export const tasks = { list: () => api.get('/tasks'), create: d => api.post('/tasks', d), transition: (id, t) => api.patch(`/tasks/${id}/transition`, { transition: t }) }
export const timeEntries = { list: () => api.get('/time-entries'), create: d => api.post('/time-entries', d), approve: id => api.patch(`/time-entries/${id}/approve`) }
export default api
