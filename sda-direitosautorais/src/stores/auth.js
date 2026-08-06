import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import api from '../api'

export const useAuthStore = defineStore('auth', () => {
  const token = ref(localStorage.getItem('sda_token') || null)
  const user = ref(JSON.parse(localStorage.getItem('sda_user') || 'null'))
  const carregando = ref(false)
  const erro = ref(null)

  const autenticado = computed(() => !!token.value)
  const papel = computed(() => user.value?.role || null)

  function salvarSessao(dados) {
    token.value = dados.token
    user.value = dados.user
    localStorage.setItem('sda_token', dados.token)
    localStorage.setItem('sda_user', JSON.stringify(dados.user))
    localStorage.setItem('userRole', dados.user.role) // mantém compatível com telas antigas
  }

  function limparSessao() {
    token.value = null
    user.value = null
    localStorage.removeItem('sda_token')
    localStorage.removeItem('sda_user')
    localStorage.removeItem('userRole')
  }

  async function login(email, password) {
    carregando.value = true
    erro.value = null
    try {
      const { data } = await api.post(`/login`, { login: email, password })
      salvarSessao(data)
      return data.user.role
    } catch (e) {
      erro.value = e.response?.data?.message || 'Não foi possível entrar.'
      return null
    } finally {
      carregando.value = false
    }
  }

  async function logout() {
    try {
      await api.post('/logout')
    } catch (e) {
      // token já inválido: limpamos localmente do mesmo jeito
    } finally {
      limparSessao()
    }
  }

  return { token, user, carregando, erro, autenticado, papel, login, logout, limparSessao }
})