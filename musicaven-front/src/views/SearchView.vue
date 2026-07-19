<script setup lang="ts">
import { ref, watch } from 'vue'
import { fetchTracks } from '@/api/music'
import { mediaUrl, formatDuration } from '@/lib/media'
import type { Track } from '@/types/music'
import { usePlayerStore } from '@/stores/player'
import { useAuthStore } from '@/stores/auth'
import Icon from '@/components/icons/Icon.vue'
import { Input } from '@/components/ui/input'
import { Button } from '@/components/ui/button'
import AddToPlaylistMenu from '@/components/music/AddToPlaylistMenu.vue'

const player = usePlayerStore()
const authStore = useAuthStore()
const query = ref('')
const results = ref<Track[]>([])
const isLoading = ref(false)
const hasSearched = ref(false)
let debounceTimer: ReturnType<typeof setTimeout> | undefined

async function runSearch() {
  const title = query.value.trim()
  if (!title) {
    results.value = []
    hasSearched.value = false
    return
  }
  isLoading.value = true
  try {
    results.value = await fetchTracks({ title, itemsPerPage: 30 })
  } catch {
    results.value = []
  } finally {
    isLoading.value = false
    hasSearched.value = true
  }
}

watch(query, () => {
  clearTimeout(debounceTimer)
  debounceTimer = setTimeout(runSearch, 350)
})

function play(track: Track) {
  player.playTrack(track, results.value)
}
</script>

<template>
  <div class="search-view">
    <h1>Search</h1>
    <div class="search-box">
      <Icon name="search" :size="18" />
      <Input v-model="query" placeholder="Search for tracks..." class="search-input" />
    </div>

    <p v-if="isLoading" class="status-note">Searching...</p>
    <p v-else-if="hasSearched && results.length === 0" class="status-note">
      No tracks found for "{{ query }}".
    </p>
    <p v-else-if="!hasSearched" class="status-note">
      Start typing to search the catalog by track title.
    </p>

    <ul v-else class="results">
      <li
        v-for="track in results"
        :key="track.id"
        class="result-row"
        :class="{ active: player.currentTrack?.id === track.id }"
      >
        <button class="result-main" @click="play(track)">
          <div
            class="cover"
            :style="mediaUrl(track.album.coverUrl) ? { backgroundImage: `url(${mediaUrl(track.album.coverUrl)})` } : {}"
          >
            <Icon name="play" :size="16" />
          </div>
          <div class="meta">
            <span class="title">{{ track.title }}</span>
            <span class="artist">{{ track.album.artist.name }} · {{ track.album.title }}</span>
          </div>
        </button>
        <span class="duration">{{ formatDuration(track.duration) }}</span>
        <AddToPlaylistMenu v-if="authStore.isAuthenticated" :track="track" />
        <Button
          variant="ghost"
          size="icon-sm"
          title="Play"
          :disabled="!track.streamUrl"
          @click="play(track)"
        >
          <Icon name="play" :size="14" />
        </Button>
      </li>
    </ul>
  </div>
</template>

<style scoped>
.search-view {
  padding-top: 2.5rem;
  max-width: 640px;
}

.search-box {
  display: flex;
  align-items: center;
  gap: 0.6rem;
  margin-top: 1.25rem;
  padding: 0 0.9rem;
  border-radius: var(--radius-pill, 999px);
  background: var(--surface);
  border: 1px solid var(--border);
  color: var(--text-faint);
}

.search-input {
  border: none;
  background: transparent;
  box-shadow: none;
}

.search-input:focus-visible {
  box-shadow: none;
  outline: none;
}

.status-note {
  margin-top: 2rem;
  color: var(--text-faint);
  font-size: 0.9rem;
}

.results {
  margin-top: 1.5rem;
  display: flex;
  flex-direction: column;
  gap: 0.25rem;
}

.result-row {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  padding: 0.5rem 0.5rem;
  border-radius: var(--radius-sm);
}

.result-row:hover,
.result-row.active {
  background: var(--surface-hover);
}

.result-main {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  flex: 1;
  min-width: 0;
  text-align: left;
}

.cover {
  width: 40px;
  height: 40px;
  border-radius: var(--radius-sm);
  background: var(--gradient-brand);
  background-size: cover;
  background-position: center;
  display: grid;
  place-items: center;
  color: #0a0710;
  flex-shrink: 0;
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
  font-variant-numeric: tabular-nums;
}
</style>
