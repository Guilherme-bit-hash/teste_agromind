<template>
  <div class="login-container">
    <div class="login-box">
      <div class="login-header">
        <h1 class="logo-text">SDA</h1>
        <p class="subtitle">Defina sua nova senha de acesso</p>
      </div>

      <div class="aviso">
        <i class="fa-solid fa-shield-halved"></i>
        Este é seu primeiro acesso. Por segurança, defina uma nova senha antes de continuar.
      </div>

      <form @submit.prevent="trocar" class="login-form">
        <div class="input-group">
          <label>Senha temporária (recebida do administrador)</label>
          <div class="input-senha">
            <input
              :type="mostrar1 ? 'text' : 'password'"
              v-model="senhaAtual"
              placeholder="••••••••"
              required
            />
            <button type="button" class="btn-olho" @click="mostrar1 = !mostrar1">
              <i :class="mostrar1 ? 'fa-solid fa-eye-slash' : 'fa-solid fa-eye'"></i>
            </button>
          </div>
        </div>

        <div class="input-group">
          <label>Nova senha (mínimo 8 caracteres)</label>
          <div class="input-senha">
            <input
              :type="mostrar2 ? 'text' : 'password'"
              v-model="novaSenha"
              placeholder="••••••••"
              required
              minlength="8"
            />
            <button type="button" class="btn-olho" @click="mostrar2 = !mostrar2">
              <i :class="mostrar2 ? 'fa-solid fa-eye-slash' : 'fa-solid fa-eye'"></i>
            </button>
          </div>
        </div>

        <div class="input-group">
          <label>Confirme a nova senha</label>
          <div class="input-senha">
            <input
              :type="mostrar3 ? 'text' : 'password'"
              v-model="confirmacao"
              placeholder="••••••••"
              required
            />
            <button type="button" class="btn-olho" @click="mostrar3 = !mostrar3">
              <i :class="mostrar3 ? 'fa-solid fa-eye-slash' : 'fa-solid fa-eye'"></i>
            </button>
          </div>
        </div>

        <div v-if="erro" class="erro-msg">
          <i class="fa-solid fa-circle-exclamation"></i> {{ erro }}
        </div>

        <button type="submit" class="btn-login" :disabled="carregando">
          {{ carregando ? 'Salvando...' : 'Definir nova senha e entrar' }}
        </button>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'
import api from '../api'

const router = useRouter()
const auth = useAuthStore()

const senhaAtual  = ref('')
const novaSenha   = ref('')
const confirmacao = ref('')
const erro        = ref('')
const carregando  = ref(false)
const mostrar1    = ref(false)
const mostrar2    = ref(false)
const mostrar3    = ref(false)

const trocar = async () => {
  erro.value = ''

  if (novaSenha.value !== confirmacao.value) {
    erro.value = 'As senhas não coincidem.'
    return
  }

  if (novaSenha.value.length < 8) {
    erro.value = 'A nova senha deve ter pelo menos 8 caracteres.'
    return
  }

  carregando.value = true
  try {
    /*
     * Chama POST /api/trocar-senha com a senha atual e a nova.
     * O backend (AuthController@trocarSenha) valida e muda deve_trocar_senha
     * para false, liberando o acesso normal ao sistema.
     */
    await api.post('/trocar-senha', {
      senha_atual:          senhaAtual.value,
      nova_senha:           novaSenha.value,
      nova_senha_confirmation: confirmacao.value,
    })

    // Atualiza o user no store para refletir deve_trocar_senha = false
    if (auth.user) {
      auth.user.deve_trocar_senha = false
      localStorage.setItem('sda_user', JSON.stringify(auth.user))
    }

    // Redireciona para o dashboard do perfil do usuário
    const role = auth.user?.role
    if (role === 'admin')    router.push('/admin')
    else if (role === 'analista') router.push('/analista')
    else router.push('/autor')

  } catch (err) {
    const data = err.response?.data
    if (data?.errors) {
      erro.value = Object.values(data.errors).flat().join(' ')
    } else {
      erro.value = data?.message ?? 'Erro ao trocar senha.'
    }
  } finally {
    carregando.value = false
  }
}
</script>

<style scoped>
.login-container {
  min-height: 100vh; display: flex; align-items: center;
  justify-content: center;
  background: linear-gradient(135deg, #00195d, #2267fa);
  font-family: 'Inter', sans-serif;
}
.login-box {
  background: #fff; padding: 40px; border-radius: 18px;
  width: 100%; max-width: 420px;
  box-shadow: 0 10px 25px rgba(0,0,0,0.5);
}
.login-header { text-align: center; margin-bottom: 20px; }
.logo-text { color: #1140A8; font-size: 32px; font-weight: 790; margin: 0; letter-spacing: 2px; }
.subtitle { color: #94a3b8; font-size: 14px; margin-top: 5px; }
.aviso {
  background: #eff6ff; border: 1px solid #bfdbfe; color: #1d4ed8;
  border-radius: 8px; padding: 12px 14px; font-size: 13px;
  margin-bottom: 24px; display: flex; gap: 10px; align-items: flex-start;
}
.aviso i { margin-top: 2px; flex-shrink: 0; }
.input-group { margin-bottom: 18px; display: flex; flex-direction: column; }
.input-group label { color: #626262; font-size: 13px; margin-bottom: 8px; font-weight: 500; }
.input-grupo input {
  padding: 12px; border-radius: 6px; border: 1px solid #334155;
  background: #fff; color: #111928; outline: none; transition: border-color 0.3s;
}
.input-senha { position: relative; display: flex; align-items: center; }
.input-senha input {
  width: 100%; padding: 12px; padding-right: 42px; border-radius: 6px;
  border: 1px solid #334155; background: #fff; color: #111928;
  outline: none; transition: border-color 0.3s;
}
.input-senha input:focus { border-color: #3b82f6; }
.btn-olho {
  position: absolute; right: 10px; background: none; border: none;
  color: #94a3b8; cursor: pointer; font-size: 15px;
}
.erro-msg {
  background: #fef2f2; border: 1px solid #fecaca; color: #dc2626;
  border-radius: 6px; padding: 10px 12px; font-size: 13px;
  margin-bottom: 16px; display: flex; align-items: center; gap: 8px;
}
.btn-login {
  width: 100%; padding: 12px; background: #2563eb; color: #fff;
  border: none; border-radius: 6px; font-size: 15px; font-weight: 600;
  cursor: pointer; transition: background-color 0.3s; margin-top: 8px;
}
.btn-login:hover:not(:disabled) { background: #1d4ed8; }
.btn-login:disabled { opacity: 0.7; cursor: not-allowed; }
</style>