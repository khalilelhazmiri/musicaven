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
  if (password.value.length < 8) {
    error.value = 'Password must be at least 8 characters long.'
    return
  }
  loading.value = true
  try {
    await authStore.register(email.value, password.value)
    router.push('/')
  } catch (err: unknown) {
    const message =
      (err as { response?: { data?: { error?: string } } })?.response?.data?.error ??
      'Could not create account.'
    error.value = message
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <Card class="w-full max-w-sm border-white/10 bg-card">
    <CardHeader>
      <CardTitle class="text-xl">Create your account</CardTitle>
      <CardDescription>Start streaming and building playlists in seconds.</CardDescription>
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
            autocomplete="new-password"
            placeholder="At least 8 characters"
          />
        </div>
        <p v-if="error" class="text-sm text-destructive">{{ error }}</p>
        <Button type="submit" class="w-full" :disabled="loading">
          {{ loading ? 'Creating…' : 'Create account' }}
        </Button>
      </form>
      <p class="mt-6 text-sm text-muted-foreground">
        Already have an account?
        <router-link to="/login" class="font-semibold text-foreground underline underline-offset-4"
          >Log in</router-link
        >
      </p>
    </CardContent>
  </Card>
</template>
