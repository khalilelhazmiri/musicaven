<script setup lang="ts">
import { computed, onMounted, ref, watch } from 'vue'
import * as musicApi from '@/api/music'
import { mediaUrl, formatDuration } from '@/lib/media'
import type { Album, Track } from '@/types/music'
import { usePlayerStore } from '@/stores/player'
import { useAuthStore } from '@/stores/auth'
import Icon from '@/components/icons/Icon.vue'
import { Button } from '@/components/ui/button'
import { Skeleton } from '@/components/ui/skeleton'
import AddToPlaylistMenu from '@/components/music/AddToPlaylistMenu.vue'
import LikeButton from '@/components/music/LikeButton.vue'

const props = defineProps<{ id: number }>()
const player = usePlayerStore()
const authStore = useAuthStore()

const album = ref<Album | null>(null)
const tracks = ref<Track[]>([])
const isLoading = ref(true)
const loadError = ref<string | null>(null)

async function load() {
  isLoading.value = true
  loadError.value = null
  try {
    const [albumData, trackData] = await Promise.all([
      musicApi.fetchAlbum(props.id),
      musicApi.fetchTracks({ albumId: props.id, itemsPerPage: 200 }),
    ])
    album.value = albumData
    tracks.value = [...trackData].sort(
      (a, b) => (a.trackNumber ?? Infinity) - (b.trackNumber ?? Infinity) || a.id - b.id,
    )
  } catch {
    loadError.value = 'Could not load this album.'
  } finally {
    isLoading.value = false
  }
}

onMounted(load)
watch(() => props.id, load)

const totalDuration = computed(() =>
  tracks.value.reduce((sum, track) => sum + (track.duration ?? 0), 0),
)

function playAll(startIndex = 0) {
  if (tracks.value.length === 0) return
  player.playTrack(tracks.value[startIndex], tracks.value)
}
</script>

<template>
  <div class="album-detail">
    <router-link :to="{ name: 'search' }" class="back-link">
      <Icon name="arrow-left" :size="16" /> Back
    </router-link>

    <div v-if="isLoading" class="loading-state">
      <Skeleton class="title-skeleton" />
      <Skeleton class="row-skeleton" v-for="n in 4" :key="n" />
    </div>

    <p v-else-if="loadError" class="empty-note">{{ loadError }}</p>

    <template v-else-if="album">
      <div class="header">
        <div
          class="cover"
          :style="mediaUrl(album.coverUrl) ? { backgroundImage: `url(${mediaUrl(album.coverUrl)})` } : {}"
        >
          <Icon v-if="!album.coverUrl" name="library" :size="34" />
        </div>
        <div class="info">
          <span class="eyebrow">Album</span>
          <h1>{{ album.title }}</h1>
          <router-link :to="{ name: 'artist-detail', params: { id: album.artist.id } }" class="artist-link">
            {{ album.artist.name }}
          </router-link>
          <span class="count">
            {{ tracks.length }} tracks
            <template v-if="album.releaseYear"> · {{ album.releaseYear }}</template>
            <template v-if="totalDuration"> · {{ formatDuration(totalDuration) }}</template>
          </span>
          <div class="actions">
            <Button size="sm" class="rounded-full" :disabled="tracks.length === 0" @click="playAll()">
              <Icon name="play" :size="14" /> Play
            </Button>
          </div>
        </div>
      </div>

      <p v-if="tracks.length === 0" class="empty-note">No tracks in this album yet.</p>

      <ol v-else class="track-list">
        <li
          v-for="(track, index) in tracks"
          :key="track.id"
          class="track-row"
          :class="{ active: player.currentTrack?.id === track.id }"
        >
          <button class="track-main" @click="playAll(index)">
            <span class="track-number">{{ track.trackNumber ?? index + 1 }}</span>
            <span class="title">{{ track.title }}</span>
          </button>
          <span class="duration">{{ formatDuration(track.duration) }}</span>
          <template v-if="authStore.isAuthenticated">
            <LikeButton :track="track" />
            <AddToPlaylistMenu :track="track" />
          </template>
        </li>
      </ol>
    </template>
  </div>
</template>

<style scoped>
.album-detail {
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
  background-size: cover;
  background-position: center;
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

.artist-link {
  font-size: 0.95rem;
  font-weight: 600;
  color: var(--text-muted);
  width: fit-content;
}

.artist-link:hover {
  color: var(--text);
  text-decoration: underline;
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
  gap: 0.85rem;
  flex: 1;
  min-width: 0;
  text-align: left;
}

.track-number {
  width: 1.5rem;
  flex-shrink: 0;
  text-align: right;
  font-size: 0.82rem;
  color: var(--text-faint);
  font-variant-numeric: tabular-nums;
}

.title {
  font-size: 0.88rem;
  font-weight: 600;
  color: var(--text);
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.duration {
  font-size: 0.78rem;
  color: var(--text-faint);
  flex-shrink: 0;
  font-variant-numeric: tabular-nums;
}

@media (max-width: 480px) {
  .duration {
    display: none;
  }
  .header {
    gap: 1rem;
  }
  .cover {
    width: 90px;
    height: 90px;
  }
  .info h1 {
    font-size: 1.5rem;
  }
}
</style>
