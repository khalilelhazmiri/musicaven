<script setup lang="ts">
import { onMounted, ref } from 'vue'
import { useAuthStore } from '@/stores/auth'
import { usePlayerStore } from '@/stores/player'
import { fetchTracks } from '@/api/music'
import { mediaUrl } from '@/lib/media'
import type { Track } from '@/types/music'
import Icon from '@/components/icons/Icon.vue'
import { Button } from '@/components/ui/button'
import { Skeleton } from '@/components/ui/skeleton'
import AddToPlaylistMenu from '@/components/music/AddToPlaylistMenu.vue'
import LikeButton from '@/components/music/LikeButton.vue'

const authStore = useAuthStore()
const player = usePlayerStore()

const tracks = ref<Track[]>([])
const isLoading = ref(true)
const loadError = ref<string | null>(null)

onMounted(async () => {
  try {
    tracks.value = await fetchTracks({ itemsPerPage: 12 })
  } catch {
    loadError.value = 'Could not load tracks. Is the backend running?'
  } finally {
    isLoading.value = false
  }
})

function play(track: Track) {
  player.playTrack(track, tracks.value)
}
</script>

<template>
  <section class="hero">
    <div class="hero-glow" />
    <p class="eyebrow">Welcome back</p>
    <h1>
      <span v-if="authStore.isAuthenticated" class="gradient-text">{{ authStore.email }}</span>
      <template v-else>
        Your sound,
        <br />
        <span class="gradient-text">everywhere.</span>
      </template>
    </h1>
    <p class="hero-subtitle">
      Stream your favorite tracks, build playlists that hit different, and share them with anyone.
    </p>
    <div v-if="!authStore.isAuthenticated" class="hero-actions">
      <Button as-child size="lg" class="rounded-full">
        <router-link to="/register">Get started free</router-link>
      </Button>
      <Button as-child size="lg" variant="outline" class="rounded-full">
        <router-link to="/login">I already have an account</router-link>
      </Button>
    </div>
  </section>

  <section class="row">
    <div class="row-header">
      <h2>Recently added</h2>
      <span class="row-note">Fresh from the catalog</span>
    </div>

    <div v-if="isLoading" class="card-scroll">
      <Skeleton v-for="n in 6" :key="n" class="track-card-skeleton" />
    </div>

    <p v-else-if="loadError" class="empty-note">{{ loadError }}</p>

    <p v-else-if="tracks.length === 0" class="empty-note">
      No tracks yet — upload some via the API to see them here.
    </p>

    <div v-else class="card-scroll">
      <div
        v-for="track in tracks"
        :key="track.id"
        class="track-card"
        :class="{ active: player.currentTrack?.id === track.id }"
      >
        <button class="cover-btn" @click="play(track)">
          <div
            class="cover"
            :style="mediaUrl(track.album.coverUrl) ? { backgroundImage: `url(${mediaUrl(track.album.coverUrl)})` } : {}"
          >
            <span class="play-overlay"><Icon name="play" :size="20" /></span>
          </div>
        </button>
        <div class="track-info-row">
          <div class="track-info">
            <span class="track-title">{{ track.title }}</span>
            <span class="track-artist">{{ track.album.artist.name }}</span>
          </div>
          <template v-if="authStore.isAuthenticated">
            <LikeButton :track="track" />
            <AddToPlaylistMenu :track="track" />
          </template>
        </div>
      </div>
    </div>
  </section>
</template>

<style scoped>
.hero {
  position: relative;
  padding: 3.5rem 0 2.5rem;
  overflow: hidden;
}

.hero-glow {
  position: absolute;
  inset: -20% -10% auto -10%;
  height: 320px;
  background: var(--gradient-glow);
  filter: blur(10px);
  z-index: -1;
}

.eyebrow {
  text-transform: uppercase;
  letter-spacing: 0.14em;
  font-size: 0.75rem;
  font-weight: 700;
  color: var(--text-faint);
  margin-bottom: 0.75rem;
}

.hero h1 {
  font-size: 3rem;
  line-height: 1.05;
}

.hero-subtitle {
  margin-top: 1rem;
  max-width: 480px;
  font-size: 1.05rem;
}

.hero-actions {
  margin-top: 1.75rem;
  display: flex;
  gap: 0.85rem;
  flex-wrap: wrap;
}

.row {
  padding: 1.5rem 0;
}

.row-header {
  display: flex;
  align-items: baseline;
  justify-content: space-between;
  gap: 1rem;
  margin-bottom: 1rem;
}

.row-note {
  font-size: 0.78rem;
  color: var(--text-faint);
  white-space: nowrap;
}

.empty-note {
  color: var(--text-faint);
  font-size: 0.9rem;
}

.card-scroll {
  display: grid;
  grid-auto-flow: column;
  grid-auto-columns: 168px;
  gap: 1.1rem;
  overflow-x: auto;
  padding-bottom: 0.5rem;
}

.track-card-skeleton {
  width: 168px;
  height: 220px;
  border-radius: var(--radius-md);
}

.track-card {
  display: flex;
  flex-direction: column;
  gap: 0.6rem;
  padding: 0.9rem;
  border-radius: var(--radius-md);
  background: var(--surface);
  border: 1px solid var(--border);
  text-align: left;
  transition: background 0.15s ease, transform 0.15s ease;
}

.cover-btn {
  display: block;
  width: 100%;
  text-align: left;
}

.track-info-row {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 0.4rem;
  min-width: 0;
}

.track-info {
  display: flex;
  flex-direction: column;
  min-width: 0;
  flex: 1;
}

.track-card:hover {
  background: var(--surface-hover);
  transform: translateY(-3px);
}

.track-card.active {
  border-color: var(--accent-a, var(--text));
}

.cover {
  width: 100%;
  aspect-ratio: 1;
  border-radius: var(--radius-sm);
  background: var(--gradient-brand);
  background-size: cover;
  background-position: center;
  display: grid;
  place-items: center;
  position: relative;
}

.play-overlay {
  display: grid;
  place-items: center;
  width: 40px;
  height: 40px;
  border-radius: 50%;
  background: rgba(8, 7, 12, 0.55);
  color: #fff;
  opacity: 0;
  transition: opacity 0.15s ease;
}

.track-card:hover .play-overlay {
  opacity: 1;
}

.track-title {
  font-size: 0.88rem;
  font-weight: 600;
  color: var(--text);
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.track-artist {
  font-size: 0.78rem;
  color: var(--text-faint);
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

@media (max-width: 640px) {
  .hero {
    padding: 2rem 0 1.5rem;
  }
  .hero h1 {
    font-size: 2rem;
  }
  .hero-subtitle {
    font-size: 0.95rem;
  }
}
</style>
