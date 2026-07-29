import axios from 'axios'

const api = axios.create({
  baseURL: 'http://127.0.0.1:8000/api',
  headers: {
    'Content-Type': 'application/json',
    Accept: 'application/json',
  },
})

// Antes de cada requisição: anexa o token, se existir.
api.interceptors.request.use((config) => {
  const token = localStorage.getItem('sda_token')
  if (token) {
    config.headers.Authorization = `Bearer ${token}`
  }
  return config
})

// Depois de cada resposta: se vier 401, o token morreu → volta pro login.
api.interceptors.response.use(
  (response) => response,
  (error) => {
    if (error.response?.status === 401) {
      localStorage.removeItem('sda_token')
      localStorage.removeItem('sda_user')
      localStorage.removeItem('userRole')
      if (window.location.pathname !== '/') {
        window.location.href = '/'
      }
    }
    return Promise.reject(error)
  }
)

export default api