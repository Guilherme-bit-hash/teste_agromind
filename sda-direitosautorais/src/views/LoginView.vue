<template>
  <div class="login-container">
    <div class="login-box">
      <div class="login-header">
        <h1 class="logo-text">SDA</h1>
        <p class="subtitle">Sistema de Direitos Autorais</p>
      </div>

      <form @submit.prevent="fazerLogin" class="login-form">
        <div class="input-group">
          <!--
            👉 ALTERADO — era type="email" com label "E-mail Corporativo"
               Agora é type="text" e aceita e-mail ou CPF/CNPJ.
               O backend identifica automaticamente pelo @ no valor.
          -->
          <label for="login">E-mail ou CPF/CNPJ</label>
          <input
            type="text"
            id="login"
            v-model="login"
            placeholder="nome@editora.com.br ou 000.000.000-00"
            required
          />
        </div>

        <div class="input-group">
          <label for="password">Senha</label>
          <div class="input-senha">
            <input
              :type="mostrarSenha ? 'text' : 'password'"
              id="password"
              v-model="password"
              placeholder="••••••••"
              required
            />
            <!-- Botão para mostrar/ocultar senha -->
            <button type="button" class="btn-olho" @click="mostrarSenha = !mostrarSenha">
              <i :class="mostrarSenha ? 'fa-solid fa-eye-slash' : 'fa-solid fa-eye'"></i>
            </button>
          </div>
        </div>

        <div v-if="erro" class="erro-msg">
          <i class="fa-solid fa-circle-exclamation"></i> {{ erro }}
        </div>

        <div class="form-options">
          <label class="remember-me">
            <input type="checkbox" v-model="rememberMe" />
            Lembrar-me
          </label>
          <a href="#" class="forgot-password">Esqueci minha senha</a>
        </div>

        <button type="submit" class="btn-login" :disabled="carregando">
          {{ carregando ? 'Entrando...' : 'Entrar no Sistema' }}
        </button>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'

const router = useRouter()
const auth = useAuthStore()

const login = ref('')
const password = ref('')
const rememberMe = ref(false)
const mostrarSenha = ref(false)
const erro = ref('')
const carregando = ref(false)

const fazerLogin = async () => {
  erro.value = ''
  carregando.value = true

  /*
   * 👉 ALTERADO — antes chamava auth.login(email, password)
   *    Agora chama auth.login(login, password) onde login
   *    pode ser e-mail ou CPF.
   *    O backend (AuthController) decide como buscar pelo valor.
   */
  const resultado = await auth.login(login.value.trim(), password.value)

  carregando.value = false

  if (!resultado) {
    erro.value = auth.erro || 'E-mail/CPF ou senha incorretos.'
    return
  }

  /*
   * 👉 NOVO — se deve_trocar_senha = true, redireciona para
   *    a tela de troca de senha antes de entrar no sistema.
   *    O autor não consegue acessar nada sem trocar primeiro.
   */
  if (auth.user?.deve_trocar_senha) {
    router.push('/trocar-senha')
    return
  }

  if (resultado === 'admin')    router.push('/admin')
  else if (resultado === 'analista') router.push('/analista')
  else if (resultado === 'autor')    router.push('/autor')
  else router.push('/')
}
</script>

<style scoped>
.login-container {
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  background: linear-gradient(135deg, #00195d, #2267fa);
  font-family: 'Inter', sans-serif;
}
.login-box {
  background-color: #FFFFFF;
  padding: 40px;
  border-radius: 18px;
  width: 100%;
  max-width: 400px;
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.5);
}
.login-header { text-align: center; margin-bottom: 30px; }
.logo-text { color: #1140A8; font-size: 32px; font-weight: 790; margin: 0; letter-spacing: 2px; }
.subtitle { color: #94a3b8; font-size: 14px; margin-top: 5px; }
.input-group { margin-bottom: 20px; display: flex; flex-direction: column; }
.input-group label { color: #626262; font-size: 13px; margin-bottom: 8px; font-weight: 500; }
.input-group input {
  padding: 12px; border-radius: 6px; border: 1px solid #334155;
  background-color: #ffffff; color: #111928; outline: none; transition: border-color 0.3s;
}
.input-group input:focus { border-color: #3b82f6; }
.input-senha { position: relative; display: flex; align-items: center; }
.input-senha input { width: 100%; padding-right: 42px; }
.btn-olho {
  position: absolute; right: 10px; background: none; border: none;
  color: #94a3b8; cursor: pointer; font-size: 15px;
}
.erro-msg {
  background: #fef2f2; border: 1px solid #fecaca; color: #dc2626;
  border-radius: 6px; padding: 10px 12px; font-size: 13px;
  margin-bottom: 16px; display: flex; align-items: center; gap: 8px;
}
.form-options {
  display: flex; justify-content: space-between; align-items: center;
  margin-bottom: 24px; font-size: 13px;
}
.remember-me { color: #94a3b8; display: flex; align-items: center; gap: 8px; }
.forgot-password { color: #3b82f6; text-decoration: none; }
.forgot-password:hover { text-decoration: underline; }
.btn-login {
  width: 100%; padding: 12px; background-color: #2563eb; color: white;
  border: none; border-radius: 6px; font-size: 15px; font-weight: 600;
  cursor: pointer; transition: background-color 0.3s;
}
.btn-login:hover:not(:disabled) { background-color: #1d4ed8; }
.btn-login:disabled { opacity: 0.7; cursor: not-allowed; }
</style>