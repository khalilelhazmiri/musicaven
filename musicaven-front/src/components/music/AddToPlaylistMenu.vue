<script setup lang="ts">
import { onMounted, ref } from 'vue'
import type { Track } from '@/types/music'
import { usePlaylistsStore } from '@/stores/playlists'
import { Button } from '@/components/ui/button'
import {
  DropdownMenu,
  DropdownMenuContent,
  DropdownMenuItem,
  DropdownMenuLabel,
  DropdownMenuSeparator,
  DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu'
import Icon from '@/components/icons/Icon.vue'

const props = defineProps<{ track: Track }>()

const playlistsStore = usePlaylistsStore()
const feedback = ref<string | null>(null)
const isCreating = ref(false)

onMounted(() => {
  playlistsStore.fetchAll()
})

async function handleAdd(playlistId: number) {
  feedback.value = null
  try {
    await playlistsStore.addTrack(playlistId, props.track.id)
    feedback.value = 'Added!'
  } catch {
    feedback.value = 'Already in there or failed.'
  }
  setTimeout(() => (feedback.value = null), 1800)
}

async function handleCreateAndAdd() {
  const name = window.prompt('New playlist name')
  if (!name) return
  isCreating.value = true
  try {
    const playlist = await playlistsStore.create(name)
    await playlistsStore.addTrack(playlist.id, props.track.id)
    feedback.value = 'Added!'
  } finally {
    isCreating.value = false
    setTimeout(() => (feedback.value = null), 1800)
  }
}
</script>

<template>
  <DropdownMenu>
    <DropdownMenuTrigger as-child>
      <Button variant="ghost" size="icon-sm" title="Add to playlist" @click.stop>
        <Icon name="plus" :size="14" />
      </Button>
    </DropdownMenuTrigger>
    <DropdownMenuContent align="end">
      <DropdownMenuLabel>{{ feedback ?? 'Add to playlist' }}</DropdownMenuLabel>
      <DropdownMenuSeparator />
      <DropdownMenuItem
        v-for="playlist in playlistsStore.playlists"
        :key="playlist.id"
        @click="handleAdd(playlist.id)"
      >
        {{ playlist.name }}
      </DropdownMenuItem>
      <p v-if="playlistsStore.playlists.length === 0" class="empty">No playlists yet</p>
      <DropdownMenuSeparator />
      <DropdownMenuItem :disabled="isCreating" @click="handleCreateAndAdd">
        <Icon name="plus" :size="14" /> New playlist
      </DropdownMenuItem>
    </DropdownMenuContent>
  </DropdownMenu>
</template>

<style scoped>
.empty {
  padding: 0.4rem 0.6rem;
  font-size: 0.78rem;
  color: var(--text-faint);
}
</style>
