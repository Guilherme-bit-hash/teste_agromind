import axios from 'axios'

const api = axios.create({
  baseURL: 'http://127.0.0.1:8000/api',
  timeout: 30000,

  headers: {
    Accept: 'application/json',
    'Content-Type': 'application/json',
  },
})

api.interceptors.request.use(
  (config) => {
    const token = localStorage.getItem('sda_token')

    if (token) {
      config.headers.Authorization = `Bearer ${token}`
    }

    /*
     * Para uploads (FormData) deixa o navegador
     * definir automaticamente o Content-Type.
     */
    if (config.data instanceof FormData) {
      delete config.headers['Content-Type']
    }

    return config
  },

  (error) => Promise.reject(error),
)

api.interceptors.response.use(
  (response) => response,

  (error) => {
    if (error.response?.status === 401) {
      localStorage.removeItem('sda_token')
      localStorage.removeItem('sda_user')
      localStorage.removeItem('userRole')

      if (window.location.pathname !== '/') {
        window.location.replace('/')
      }
    }

    return Promise.reject(error)
  },
)

export default api