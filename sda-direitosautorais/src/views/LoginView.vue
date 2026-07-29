<template>
  <div class="login-container">
    <div class="login-box">
      <div class="login-header">
        <h1 class="logo-text">SDA</h1>
        <p class="subtitle">Sistema de Direitos Autorais</p>
      </div>

<form @submit.prevent="fazerLogin" class="login-form">
        <div class="input-group">
          <label for="email">E-mail Corporativo</label>
          <input type="email" id="email" v-model="email" placeholder="nome@editorasenac.com.br" required />
        </div>

        <div class="input-group">
          <label for="password">Senha</label>
          <input type="password" id="password" v-model="password" placeholder="••••••••" required />
        </div>
        <div class="form-options">
          <label class="remember-me">
            <input type="checkbox" v-model="rememberMe" />
            Lembrar-me
          </label>
          <a href="#" class="forgot-password">Esqueci minha senha</a>
        </div>
        <button type="submit" class="btn-login">Entrar no Sistema</button>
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

const email = ref('')
const password = ref('')
const rememberMe = ref(false)

const fazerLogin = async () => {
  const role = await auth.login(email.value.toLowerCase(), password.value)

  if (!role) {
    alert(auth.erro || 'Falha no login.')
    return
  }

  if (role === 'admin') router.push('/admin')
  else if (role === 'analista') router.push('/analista')
  else if (role === 'autor') router.push('/autor')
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

.login-header {
  text-align: center;
  margin-bottom: 30px;
}

.logo-text {
  color: #1140A8;
  font-size: 32px;
  font-weight: 790;
  margin: 0;
  letter-spacing: 2px;
}

.subtitle {
  color: #94a3b8;
  font-size: 14px;
  margin-top: 5px;
}

.input-group {
  margin-bottom: 20px;
  display: flex;
  flex-direction: column;
}

/* Estilos para os textos acima do login */
.input-group label {
  color: #626262;
  font-size: 13px;
  margin-bottom: 8px;
  font-weight: 500;
}

.input-group input {
  padding: 12px;
  border-radius: 6px;
  border: 1px solid #334155;
  background-color: #ffffff;
  color: #111928;
  outline: none;
  transition: border-color 0.3s;
}

.input-group input:focus {
  border-color: #3b82f6;
}

.form-options {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 24px;
  font-size: 13px;
}

.remember-me {
  color: #94a3b8;
  display: flex;
  align-items: center;
  gap: 8px;
}

.forgot-password {
  color: #3b82f6;
  text-decoration: none;
}

.forgot-password:hover {
  text-decoration: underline;
}

.btn-login {
  width: 100%;
  padding: 12px;
  background-color: #2563eb;
  color: white;
  border: none;
  border-radius: 6px;
  font-size: 15px;
  font-weight: 600;
  cursor: pointer;
  transition: background-color 0.3s;
}

.btn-login:hover {
  background-color: #1d4ed8;
}
</style>