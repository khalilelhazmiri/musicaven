<script setup lang="ts">
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Label } from '@/components/ui/label'
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card'

const email = ref('')
const password = ref('')
const error = ref<string | null>(null)
const loading = ref(false)

const authStore = useAuthStore()
const router = useRouter()

async function handleSubmit() {
  error.value = null
  loading.value = true
  try {
    await authStore.login(email.value, password.value)
    router.push('/')
  } catch {
    error.value = 'Invalid email or password.'
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <Card class="w-full max-w-sm border-white/10 bg-card">
    <CardHeader>
      <CardTitle class="text-xl">Log in to Musicaven</CardTitle>
      <CardDescription>Pick up right where you left off.</CardDescription>
    </CardHeader>
    <CardContent>
      <form class="flex flex-col gap-5" @submit.prevent="handleSubmit">
        <div class="flex flex-col gap-2">
          <Label for="email">Email</Label>
          <Input id="email" v-model="email" type="email" required autocomplete="email" placeholder="you@example.com" />
        </div>
        <div class="flex flex-col gap-2">
          <Label for="password">Password</Label>
          <Input
            id="password"
            v-model="password"
            type="password"
            required
            autocomplete="current-password"
            placeholder="••••••••"
          />
        </div>
        <p v-if="error" class="text-sm text-destructive">{{ error }}</p>
        <Button type="submit" class="w-full" :disabled="loading">
          {{ loading ? 'Logging in…' : 'Log in' }}
        </Button>
      </form>
      <p class="mt-6 text-sm text-muted-foreground">
        No account yet?
        <router-link to="/register" class="font-semibold text-foreground underline underline-offset-4"
          >Create one</router-link
        >
      </p>
    </CardContent>
  </Card>
</template>
