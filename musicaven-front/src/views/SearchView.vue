<script setup lang="ts">
import { onMounted, ref, watch } from 'vue'
import * as musicApi from '@/api/music'
import { mediaUrl, formatDuration } from '@/lib/media'
import type { Album, Artist, Track } from '@/types/music'
import { usePlayerStore } from '@/stores/player'
import { useAuthStore } from '@/stores/auth'
import Icon from '@/components/icons/Icon.vue'
import { Input } from '@/components/ui/input'
import { Button } from '@/components/ui/button'
import AddToPlaylistMenu from '@/components/music/AddToPlaylistMenu.vue'
import LikeButton from '@/components/music/LikeButton.vue'

type Tab = 'all' | 'tracks' | 'artists' | 'albums'

const tabs: { id: Tab; label: string }[] = [
  { id: 'all', label: 'All' },
  { id: 'tracks', label: 'Tracks' },
  { id: 'artists', label: 'Artists' },
  { id: 'albums', label: 'Albums' },
]

const player = usePlayerStore()
const authStore = useAuthStore()
const query = ref('')
const activeTab = ref<Tab>('all')

const tracks = ref<Track[]>([])
const artists = ref<Artist[]>([])
const albums = ref<Album[]>([])
const isLoading = ref(false)
const hasSearched = ref(false)

const browseArtists = ref<Artist[]>([])
const browseAlbums = ref<Album[]>([])
const isBrowseLoading = ref(true)

let debounceTimer: ReturnType<typeof setTimeout> | undefined

async function runSearch() {
  const title = query.value.trim()
  if (!title) {
    tracks.value = []
    artists.value = []
    albums.value = []
    hasSearched.value = false
    return
  }
  isLoading.value = true
  try {
    const limit = activeTab.value === 'all' ? 6 : 30
    const wantTracks = activeTab.value === 'all' || activeTab.value === 'tracks'
    const wantArtists = activeTab.value === 'all' || activeTab.value === 'artists'
    const wantAlbums = activeTab.value === 'all' || activeTab.value === 'albums'

    const [trackResults, artistResults, albumResults] = await Promise.all([
      wantTracks ? musicApi.fetchTracks({ title, itemsPerPage: limit }) : Promise.resolve([]),
      wantArtists ? musicApi.fetchArtists({ name: title, itemsPerPage: limit }) : Promise.resolve([]),
      wantAlbums ? musicApi.fetchAlbums({ title, itemsPerPage: limit }) : Promise.resolve([]),
    ])
    tracks.value = trackResults
    artists.value = artistResults
    albums.value = albumResults
  } catch {
    tracks.value = []
    artists.value = []
    albums.value = []
  } finally {
    isLoading.value = false
    hasSearched.value = true
  }
}

watch(query, () => {
  clearTimeout(debounceTimer)
  debounceTimer = setTimeout(runSearch, 350)
})

watch(activeTab, () => {
  if (query.value.trim()) runSearch()
})

onMounted(async () => {
  try {
    const [artistResults, albumResults] = await Promise.all([
      musicApi.fetchArtists({ itemsPerPage: 12 }),
      musicApi.fetchAlbums({ itemsPerPage: 12 }),
    ])
    browseArtists.value = artistResults
    browseAlbums.value = albumResults
  } finally {
    isBrowseLoading.value = false
  }
})

function play(track: Track, queue: Track[]) {
  player.playTrack(track, queue)
}

const hasAnyResults = () => tracks.value.length > 0 || artists.value.length > 0 || albums.value.length > 0
</script>

<template>
  <div class="search-view">
    <h1>Search</h1>
    <div class="search-box">
      <Icon name="search" :size="18" />
      <Input v-model="query" placeholder="Search tracks, artists, albums..." class="search-input" />
    </div>

    <div class="tabs">
      <button
        v-for="tab in tabs"
        :key="tab.id"
        class="tab"
        :class="{ active: activeTab === tab.id }"
        @click="activeTab = tab.id"
      >
        {{ tab.label }}
      </button>
    </div>

    <template v-if="query.trim()">
      <p v-if="isLoading" class="status-note">Searching...</p>
      <p v-else-if="hasSearched && !hasAnyResults()" class="status-note">
        No results found for "{{ query }}".
      </p>

      <template v-else-if="hasSearched">
        <section v-if="artists.length > 0" class="result-section">
          <h2 v-if="activeTab === 'all'">Artists</h2>
          <div class="grid">
            <router-link
              v-for="artist in artists"
              :key="artist.id"
              :to="{ name: 'artist-detail', params: { id: artist.id } }"
              class="artist-card"
            >
              <div
                class="avatar"
                :style="mediaUrl(artist.imageUrl) ? { backgroundImage: `url(${mediaUrl(artist.imageUrl)})` } : {}"
              >
                <Icon v-if="!artist.imageUrl" name="user" :size="22" />
              </div>
              <span class="card-title">{{ artist.name }}</span>
            </router-link>
          </div>
        </section>

        <section v-if="albums.length > 0" class="result-section">
          <h2 v-if="activeTab === 'all'">Albums</h2>
          <div class="grid">
            <router-link
              v-for="album in albums"
              :key="album.id"
              :to="{ name: 'album-detail', params: { id: album.id } }"
              class="album-card"
            >
              <div
                class="cover"
                :style="mediaUrl(album.coverUrl) ? { backgroundImage: `url(${mediaUrl(album.coverUrl)})` } : {}"
              >
                <Icon v-if="!album.coverUrl" name="library" :size="22" />
              </div>
              <span class="card-title">{{ album.title }}</span>
              <span class="card-subtitle">{{ album.artist.name }}</span>
            </router-link>
          </div>
        </section>

        <section v-if="tracks.length > 0" class="result-section">
          <h2 v-if="activeTab === 'all'">Tracks</h2>
          <ul class="results">
            <li
              v-for="track in tracks"
              :key="track.id"
              class="result-row"
              :class="{ active: player.currentTrack?.id === track.id }"
            >
              <button class="result-main" @click="play(track, tracks)">
                <div
                  class="track-cover"
                  :style="mediaUrl(track.album.coverUrl) ? { backgroundImage: `url(${mediaUrl(track.album.coverUrl)})` } : {}"
                >
                  <Icon name="play" :size="16" />
                </div>
                <div class="meta">
                  <span class="title">{{ track.title }}</span>
                  <span class="subtitle">
                    <router-link
                      :to="{ name: 'artist-detail', params: { id: track.album.artist.id } }"
                      @click.stop
                    >{{ track.album.artist.name }}</router-link>
                    ·
                    <router-link :to="{ name: 'album-detail', params: { id: track.album.id } }" @click.stop>
                      {{ track.album.title }}
                    </router-link>
                  </span>
                </div>
              </button>
              <span class="duration">{{ formatDuration(track.duration) }}</span>
              <template v-if="authStore.isAuthenticated">
                <LikeButton :track="track" />
                <AddToPlaylistMenu :track="track" />
              </template>
              <Button
                variant="ghost"
                size="icon-sm"
                title="Play"
                :disabled="!track.streamUrl"
                @click="play(track, tracks)"
              >
                <Icon name="play" :size="14" />
              </Button>
            </li>
          </ul>
        </section>
      </template>
    </template>

    <template v-else>
      <p class="status-note">Start typing to search, or browse below.</p>

      <section class="result-section">
        <h2>Browse artists</h2>
        <div v-if="isBrowseLoading" class="grid">
          <div class="skeleton-card" v-for="n in 6" :key="n" />
        </div>
        <p v-else-if="browseArtists.length === 0" class="status-note">No artists yet.</p>
        <div v-else class="grid">
          <router-link
            v-for="artist in browseArtists"
            :key="artist.id"
            :to="{ name: 'artist-detail', params: { id: artist.id } }"
            class="artist-card"
          >
            <div
              class="avatar"
              :style="mediaUrl(artist.imageUrl) ? { backgroundImage: `url(${mediaUrl(artist.imageUrl)})` } : {}"
            >
              <Icon v-if="!artist.imageUrl" name="user" :size="22" />
            </div>
            <span class="card-title">{{ artist.name }}</span>
          </router-link>
        </div>
      </section>

      <section class="result-section">
        <h2>Browse albums</h2>
        <div v-if="isBrowseLoading" class="grid">
          <div class="skeleton-card" v-for="n in 6" :key="n" />
        </div>
        <p v-else-if="browseAlbums.length === 0" class="status-note">No albums yet.</p>
        <div v-else class="grid">
          <router-link
            v-for="album in browseAlbums"
            :key="album.id"
            :to="{ name: 'album-detail', params: { id: album.id } }"
            class="album-card"
          >
            <div
              class="cover"
              :style="mediaUrl(album.coverUrl) ? { backgroundImage: `url(${mediaUrl(album.coverUrl)})` } : {}"
            >
              <Icon v-if="!album.coverUrl" name="library" :size="22" />
            </div>
            <span class="card-title">{{ album.title }}</span>
            <span class="card-subtitle">{{ album.artist.name }}</span>
          </router-link>
        </div>
      </section>
    </template>
  </div>
</template>

<style scoped>
.search-view {
  padding-top: 2.5rem;
  max-width: 860px;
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

.tabs {
  display: flex;
  gap: 0.5rem;
  margin-top: 1.1rem;
}

.tab {
  padding: 0.4rem 0.9rem;
  border-radius: var(--radius-pill, 999px);
  background: transparent;
  border: 1px solid var(--border);
  color: var(--text-muted);
  font-size: 0.82rem;
  font-weight: 600;
  transition: background 0.15s ease, color 0.15s ease;
}

.tab:hover {
  background: var(--surface-hover);
}

.tab.active {
  background: var(--surface);
  color: var(--text);
  border-color: var(--border-strong, var(--border));
}

.status-note {
  margin-top: 1.5rem;
  color: var(--text-faint);
  font-size: 0.9rem;
}

.result-section {
  margin-top: 2rem;
}

.result-section h2 {
  font-size: 1rem;
  margin-bottom: 0.9rem;
}

.grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
  gap: 1rem;
}

.skeleton-card {
  aspect-ratio: 0.85;
  border-radius: var(--radius-md);
  background: var(--surface);
  border: 1px solid var(--border);
}

.artist-card,
.album-card {
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
  padding: 0.85rem;
  border-radius: var(--radius-md);
  background: var(--surface);
  border: 1px solid var(--border);
  transition: background 0.15s ease, transform 0.15s ease;
}

.artist-card:hover,
.album-card:hover {
  background: var(--surface-hover);
  transform: translateY(-3px);
}

.avatar,
.cover {
  width: 100%;
  aspect-ratio: 1;
  background: var(--gradient-brand);
  background-size: cover;
  background-position: center;
  display: grid;
  place-items: center;
  color: #0a0710;
}

.avatar {
  border-radius: 50%;
}

.cover {
  border-radius: var(--radius-sm);
}

.card-title {
  font-size: 0.86rem;
  font-weight: 600;
  color: var(--text);
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.card-subtitle {
  font-size: 0.76rem;
  color: var(--text-faint);
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.results {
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

.track-cover {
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

.subtitle {
  font-size: 0.78rem;
  color: var(--text-faint);
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.subtitle a:hover {
  color: var(--text);
  text-decoration: underline;
}

.duration {
  font-size: 0.78rem;
  color: var(--text-faint);
  font-variant-numeric: tabular-nums;
}

@media (max-width: 480px) {
  .duration {
    display: none;
  }
  .grid {
    grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
    gap: 0.75rem;
  }
}
</style>
