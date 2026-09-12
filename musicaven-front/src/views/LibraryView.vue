<script setup lang="ts">
import { onMounted, ref } from 'vue'
import { usePlaylistsStore } from '@/stores/playlists'
import Icon from '@/components/icons/Icon.vue'
import { Button } from '@/components/ui/button'
import { Skeleton } from '@/components/ui/skeleton'
import CreatePlaylistDialog from '@/components/music/CreatePlaylistDialog.vue'

const playlistsStore = usePlaylistsStore()
const isCreateDialogOpen = ref(false)

onMounted(() => {
  playlistsStore.fetchAll()
})
</script>

<template>
  <div class="library-view">
    <div class="header">
      <h1>Your library</h1>
      <Button size="sm" class="rounded-full" @click="isCreateDialogOpen = true">
        <Icon name="plus" :size="14" /> New playlist
      </Button>
    </div>

    <CreatePlaylistDialog v-model:open="isCreateDialogOpen" />

    <div v-if="playlistsStore.isLoading && !playlistsStore.loaded" class="grid">
      <Skeleton v-for="n in 6" :key="n" class="card-skeleton" />
    </div>

    <p v-else-if="playlistsStore.playlists.length === 0" class="empty-note">
      No playlists yet. Create one to start collecting tracks.
    </p>

    <div v-else class="grid">
      <router-link
        v-for="playlist in playlistsStore.playlists"
        :key="playlist.id"
        :to="{ name: 'playlist-detail', params: { id: playlist.id } }"
        class="playlist-card"
      >
        <div class="cover">
          <Icon name="library" :size="26" />
        </div>
        <span class="name">{{ playlist.name }}</span>
        <span class="count">{{ playlist.playlistTracks.length }} tracks</span>
      </router-link>
    </div>
  </div>
</template>

<style scoped>
.library-view {
  padding-top: 2.5rem;
  max-width: 960px;
}

.header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 1rem;
  margin-bottom: 1.75rem;
}

.empty-note {
  color: var(--text-faint);
  font-size: 0.9rem;
}

.grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
  gap: 1.1rem;
}

.card-skeleton {
  width: 100%;
  height: 200px;
  border-radius: var(--radius-md);
}

.playlist-card {
  display: flex;
  flex-direction: column;
  gap: 0.6rem;
  padding: 0.9rem;
  border-radius: var(--radius-md);
  background: var(--surface);
  border: 1px solid var(--border);
  transition: background 0.15s ease, transform 0.15s ease;
}

.playlist-card:hover {
  background: var(--surface-hover);
  transform: translateY(-3px);
}

.cover {
  width: 100%;
  aspect-ratio: 1;
  border-radius: var(--radius-sm);
  background: var(--gradient-brand);
  display: grid;
  place-items: center;
  color: #0a0710;
}

.name {
  font-size: 0.9rem;
  font-weight: 600;
  color: var(--text);
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.count {
  font-size: 0.78rem;
  color: var(--text-faint);
}

@media (max-width: 480px) {
  .library-view {
    padding-top: 1.5rem;
  }
  .header h1 {
    font-size: 1.75rem;
  }
  .grid {
    grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
    gap: 0.75rem;
  }
}
</style>
