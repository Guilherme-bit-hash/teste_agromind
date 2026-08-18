import { computed, ref } from 'vue'
import { defineStore } from 'pinia'
import api from '../api'

function lerUsuarioSalvo() {
  try {
    const usuarioSalvo =
      localStorage.getItem('sda_user')

    return usuarioSalvo
      ? JSON.parse(usuarioSalvo)
      : null
  } catch {
    localStorage.removeItem('sda_user')
    return null
  }
}

export const useAuthStore = defineStore(
  'auth',
  () => {
    const token = ref(
      localStorage.getItem('sda_token') || null,
    )

    const user = ref(lerUsuarioSalvo())
    const carregando = ref(false)
    const erro = ref(null)

    const autenticado = computed(() => {
      return Boolean(token.value)
    })

    const papel = computed(() => {
      return user.value?.role || null
    })

    function salvarSessao(dados) {
      const novoToken =
        dados?.token ||
        dados?.access_token

      const novoUsuario =
        dados?.user ||
        dados?.usuario

      if (!novoToken || !novoUsuario) {
        throw new Error(
          'Resposta de autenticação inválida.',
        )
      }

      token.value = novoToken
      user.value = novoUsuario

      localStorage.setItem(
        'sda_token',
        novoToken,
      )

      localStorage.setItem(
        'sda_user',
        JSON.stringify(novoUsuario),
      )

      localStorage.setItem(
        'userRole',
        novoUsuario.role || '',
      )
    }

    function limparSessao() {
      token.value = null
      user.value = null
      erro.value = null

      localStorage.removeItem('sda_token')
      localStorage.removeItem('sda_user')
      localStorage.removeItem('userRole')
    }

    async function login(email, password) {
      carregando.value = true
      erro.value = null

      try {
        const { data } = await api.post(
          '/login',
          {
            login: email,
            password,
          },
        )

        salvarSessao(data)

        return user.value?.role || null
      } catch (e) {
        limparSessao()

        erro.value =
          e.response?.data?.message ||
          e.response?.data?.mensagem ||
          'Não foi possível entrar.'

        return null
      } finally {
        carregando.value = false
      }
    }

    async function carregarUsuario() {
      if (!token.value) {
        return null
      }

      carregando.value = true
      erro.value = null

      try {
        const { data } = await api.get('/me')

        user.value =
          data?.user ||
          data?.usuario ||
          data

        localStorage.setItem(
          'sda_user',
          JSON.stringify(user.value),
        )

        localStorage.setItem(
          'userRole',
          user.value?.role || '',
        )

        return user.value
      } catch (e) {
        limparSessao()

        erro.value =
          e.response?.data?.message ||
          'Sessão inválida ou expirada.'

        return null
      } finally {
        carregando.value = false
      }
    }

    async function logout() {
      try {
        if (token.value) {
          await api.post('/logout')
        }
      } catch {
        // Mesmo com erro na API, a sessão local
        // deve ser encerrada.
      } finally {
        limparSessao()
      }
    }

    return {
      token,
      user,
      carregando,
      erro,
      autenticado,
      papel,
      login,
      logout,
      carregarUsuario,
      limparSessao,
    }
  },
)