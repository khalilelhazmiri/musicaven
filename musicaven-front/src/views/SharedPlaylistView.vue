<script setup lang="ts">
import { onMounted, ref, watch } from 'vue'
import * as playlistsApi from '@/api/playlists'
import type { Playlist } from '@/types/music'
import { useAuthStore } from '@/stores/auth'
import { usePlayerStore } from '@/stores/player'
import { mediaUrl, formatDuration } from '@/lib/media'
import Icon from '@/components/icons/Icon.vue'
import { Button } from '@/components/ui/button'
import { Skeleton } from '@/components/ui/skeleton'

const props = defineProps<{ token: string }>()
const authStore = useAuthStore()
const player = usePlayerStore()

const playlist = ref<Playlist | null>(null)
const isLoading = ref(true)
const loadError = ref<string | null>(null)

async function load() {
  isLoading.value = true
  loadError.value = null
  try {
    playlist.value = await playlistsApi.fetchSharedPlaylist(props.token)
  } catch {
    loadError.value = 'This playlist is unavailable or is no longer shared.'
  } finally {
    isLoading.value = false
  }
}

onMounted(load)
watch(() => props.token, load)

function playAll(startIndex = 0) {
  if (!playlist.value || playlist.value.playlistTracks.length === 0) return
  const tracks = playlist.value.playlistTracks.map((pt) => pt.track)
  player.playTrack(tracks[startIndex], tracks)
}
</script>

<template>
  <div class="shared-playlist">
    <router-link :to="{ name: 'home' }" class="back-link">
      <Icon name="arrow-left" :size="16" /> Home
    </router-link>

    <div v-if="!authStore.isAuthenticated" class="guest-banner">
      <span>You're viewing a shared playlist.</span>
      <div class="guest-actions">
        <router-link :to="{ name: 'login' }">Log in</router-link>
        <router-link :to="{ name: 'register' }">Sign up</router-link>
      </div>
    </div>

    <div v-if="isLoading" class="loading-state">
      <Skeleton class="title-skeleton" />
      <Skeleton class="row-skeleton" v-for="n in 4" :key="n" />
    </div>

    <p v-else-if="loadError" class="empty-note">{{ loadError }}</p>

    <template v-else-if="playlist">
      <div class="header">
        <div class="cover">
          <Icon name="library" :size="34" />
        </div>
        <div class="info">
          <span class="eyebrow">Shared playlist</span>
          <h1>{{ playlist.name }}</h1>
          <p v-if="playlist.description" class="description">{{ playlist.description }}</p>
          <span class="count">{{ playlist.playlistTracks.length }} tracks</span>
          <div class="actions">
            <Button size="sm" class="rounded-full" :disabled="playlist.playlistTracks.length === 0" @click="playAll()">
              <Icon name="play" :size="14" /> Play
            </Button>
          </div>
        </div>
      </div>

      <p v-if="playlist.playlistTracks.length === 0" class="empty-note">This playlist is empty.</p>

      <ol v-else class="track-list">
        <li
          v-for="(item, index) in playlist.playlistTracks"
          :key="item.id"
          class="track-row"
          :class="{ active: player.currentTrack?.id === item.track.id }"
        >
          <button class="track-main" @click="playAll(index)">
            <div
              class="cover-sm"
              :style="mediaUrl(item.track.album.coverUrl) ? { backgroundImage: `url(${mediaUrl(item.track.album.coverUrl)})` } : {}"
            >
              <Icon name="play" :size="14" />
            </div>
            <span class="meta">
              <span class="title">{{ item.track.title }}</span>
              <span class="artist">{{ item.track.album.artist.name }}</span>
            </span>
          </button>
          <span class="duration">{{ formatDuration(item.track.duration) }}</span>
        </li>
      </ol>
    </template>
  </div>
</template>

<style scoped>
.shared-playlist {
  padding-top: 2rem;
  max-width: 720px;
}

.back-link {
  display: inline-flex;
  align-items: center;
  gap: 0.4rem;
  color: var(--text-faint);
  font-size: 0.85rem;
  margin-bottom: 1.5rem;
}

.back-link:hover {
  color: var(--text);
}

.guest-banner {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 1rem;
  padding: 0.75rem 1rem;
  border-radius: var(--radius-md);
  background: var(--surface);
  border: 1px solid var(--border);
  margin-bottom: 1.5rem;
  font-size: 0.85rem;
  color: var(--text-muted);
}

.guest-actions {
  display: flex;
  gap: 1rem;
  flex-shrink: 0;
}

.guest-actions a {
  color: var(--text);
  font-weight: 600;
}

.loading-state {
  display: flex;
  flex-direction: column;
  gap: 0.75rem;
}

.title-skeleton {
  width: 240px;
  height: 40px;
  border-radius: var(--radius-sm);
}

.row-skeleton {
  width: 100%;
  height: 52px;
  border-radius: var(--radius-sm);
}

.empty-note {
  color: var(--text-faint);
  font-size: 0.9rem;
}

.header {
  display: flex;
  gap: 1.5rem;
  align-items: flex-end;
  margin-bottom: 2rem;
}

.cover {
  width: 120px;
  height: 120px;
  flex-shrink: 0;
  border-radius: var(--radius-md);
  background: var(--gradient-brand);
  display: grid;
  place-items: center;
  color: #0a0710;
}

.info {
  display: flex;
  flex-direction: column;
  gap: 0.35rem;
  min-width: 0;
}

.eyebrow {
  text-transform: uppercase;
  letter-spacing: 0.1em;
  font-size: 0.72rem;
  font-weight: 700;
  color: var(--text-faint);
}

.info h1 {
  font-size: 2rem;
  line-height: 1.1;
}

.description {
  color: var(--text-muted);
  font-size: 0.9rem;
}

.count {
  font-size: 0.8rem;
  color: var(--text-faint);
}

.actions {
  display: flex;
  gap: 0.5rem;
  margin-top: 0.5rem;
  flex-wrap: wrap;
}

.track-list {
  display: flex;
  flex-direction: column;
  gap: 0.25rem;
}

.track-row {
  display: flex;
  align-items: center;
  gap: 0.6rem;
  padding: 0.5rem 0.6rem;
  border-radius: var(--radius-sm);
}

.track-row:hover,
.track-row.active {
  background: var(--surface-hover);
}

.track-main {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  flex: 1;
  min-width: 0;
  text-align: left;
}

.cover-sm {
  width: 40px;
  height: 40px;
  flex-shrink: 0;
  border-radius: var(--radius-sm);
  background: var(--gradient-brand);
  background-size: cover;
  background-position: center;
  display: grid;
  place-items: center;
  color: #0a0710;
}

.meta {
  display: flex;
  flex-direction: column;
  min-width: 0;
}

.title {
  font-size: 0.88rem;
  font-weight: 600;
  color: var(--text);
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.artist {
  font-size: 0.78rem;
  color: var(--text-faint);
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.duration {
  font-size: 0.78rem;
  color: var(--text-faint);
  flex-shrink: 0;
}
</style>
