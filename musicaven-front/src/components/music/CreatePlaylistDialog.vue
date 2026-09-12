<script setup lang="ts">
import { ref, watch } from 'vue'
import { useRouter } from 'vue-router'
import { usePlaylistsStore } from '@/stores/playlists'
import {
  Dialog,
  DialogContent,
  DialogDescription,
  DialogFooter,
  DialogHeader,
  DialogTitle,
} from '@/components/ui/dialog'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Label } from '@/components/ui/label'

const open = defineModel<boolean>('open', { default: false })

const router = useRouter()
const playlistsStore = usePlaylistsStore()

const name = ref('')
const description = ref('')
const isCreating = ref(false)
const error = ref<string | null>(null)

watch(open, (isOpen) => {
  if (isOpen) {
    name.value = ''
    description.value = ''
    error.value = null
  }
})

async function handleSubmit() {
  const trimmedName = name.value.trim()
  if (!trimmedName) {
    error.value = 'Give your playlist a name.'
    return
  }

  isCreating.value = true
  error.value = null
  try {
    const playlist = await playlistsStore.create(trimmedName, description.value.trim() || undefined)
    open.value = false
    router.push({ name: 'playlist-detail', params: { id: playlist.id } })
  } catch {
    error.value = 'Could not create the playlist. Try again.'
  } finally {
    isCreating.value = false
  }
}
</script>

<template>
  <Dialog v-model:open="open">
    <DialogContent>
      <DialogHeader>
        <DialogTitle>Create playlist</DialogTitle>
        <DialogDescription>Give it a name to get started — you can add tracks after.</DialogDescription>
      </DialogHeader>

      <form class="fields" @submit.prevent="handleSubmit">
        <div class="field">
          <Label for="playlist-name">Name</Label>
          <Input id="playlist-name" v-model="name" placeholder="My playlist" autofocus />
        </div>
        <div class="field">
          <Label for="playlist-description">Description (optional)</Label>
          <Input id="playlist-description" v-model="description" placeholder="What's this playlist about?" />
        </div>
        <p v-if="error" class="error">{{ error }}</p>

        <DialogFooter>
          <Button type="button" variant="outline" @click="open = false">Cancel</Button>
          <Button type="submit" :disabled="isCreating">{{ isCreating ? 'Creating...' : 'Create' }}</Button>
        </DialogFooter>
      </form>
    </DialogContent>
  </Dialog>
</template>

<style scoped>
.fields {
  display: flex;
  flex-direction: column;
  gap: 1rem;
}

.field {
  display: flex;
  flex-direction: column;
  gap: 0.4rem;
}

.error {
  font-size: 0.82rem;
  color: var(--destructive, #ef4444);
}
</style>
