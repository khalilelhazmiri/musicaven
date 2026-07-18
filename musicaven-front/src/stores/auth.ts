import { defineStore } from 'pinia'
import { computed, ref } from 'vue'
import { apiClient } from '../api/client'

interface JwtPayload {
  username: string
  roles: string[]
  exp: number
}

function decodeJwt(token: string): JwtPayload | null {
  try {
    const payload = token.split('.')[1]
    return JSON.parse(atob(payload.replace(/-/g, '+').replace(/_/g, '/')))
  } catch {
    return null
  }
}

export const useAuthStore = defineStore('auth', () => {
  const token = ref<string | null>(localStorage.getItem('musicaven_token'))

  const email = computed(() => (token.value ? decodeJwt(token.value)?.username ?? null : null))
  const isAuthenticated = computed(() => {
    if (!token.value) return false
    const payload = decodeJwt(token.value)
    if (!payload) return false
    return payload.exp * 1000 > Date.now()
  })

  function setToken(newToken: string) {
    token.value = newToken
    localStorage.setItem('musicaven_token', newToken)
  }

  function logout() {
    token.value = null
    localStorage.removeItem('musicaven_token')
  }

  async function login(loginEmail: string, password: string) {
    const response = await apiClient.post('/api/login_check', { email: loginEmail, password })
    setToken(response.data.token)
  }

  async function register(registerEmail: string, password: string) {
    await apiClient.post('/api/register', { email: registerEmail, password })
    await login(registerEmail, password)
  }

  return { token, email, isAuthenticated, login, register, logout }
})
