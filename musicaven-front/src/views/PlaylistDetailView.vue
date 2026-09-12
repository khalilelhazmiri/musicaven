<script setup lang="ts">
import { computed, onMounted, ref, watch } from 'vue'
import { useRouter } from 'vue-router'
import * as playlistsApi from '@/api/playlists'
import { fetchTracks } from '@/api/music'
import type { Playlist, PlaylistTrackItem, SharePlaylistState, Track } from '@/types/music'
import { usePlaylistsStore } from '@/stores/playlists'
import { usePlayerStore } from '@/stores/player'
import { mediaUrl, formatDuration } from '@/lib/media'
import Icon from '@/components/icons/Icon.vue'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Skeleton } from '@/components/ui/skeleton'
import LikeButton from '@/components/music/LikeButton.vue'

const props = defineProps<{ id: number }>()
const router = useRouter()
const playlistsStore = usePlaylistsStore()
const player = usePlayerStore()

const playlist = ref<Playlist | null>(null)
const isLoading = ref(true)
const loadError = ref<string | null>(null)

const shareState = ref<SharePlaylistState | null>(null)
const isSharePanelOpen = ref(false)
const isShareToggling = ref(false)
const isCopied = ref(false)

const searchQuery = ref('')
const searchResults = ref<Track[]>([])
const isSearching = ref(false)
let debounceTimer: ReturnType<typeof setTimeout> | undefined

async function load() {
  isLoading.value = true
  loadError.value = null
  isSharePanelOpen.value = false
  try {
    playlist.value = await playlistsApi.fetchPlaylist(props.id)
    shareState.value = await playlistsApi.getShareStatus(props.id)
  } catch {
    loadError.value = 'Could not load this playlist.'
  } finally {
    isLoading.value = false
  }
}

onMounted(load)
watch(() => props.id, load)

const shareUrl = computed(() =>
  shareState.value?.shareToken ? `${window.location.origin}/share/${shareState.value.shareToken}` : '',
)

async function handleToggleShare() {
  if (!playlist.value) return
  isShareToggling.value = true
  try {
    shareState.value = shareState.value?.isPublic
      ? await playlistsApi.disableSharing(playlist.value.id)
      : await playlistsApi.enableSharing(playlist.value.id)
  } finally {
    isShareToggling.value = false
  }
}

async function handleCopyLink() {
  if (!shareUrl.value) return
  await navigator.clipboard.writeText(shareUrl.value)
  isCopied.value = true
  setTimeout(() => (isCopied.value = false), 2000)
}

function playAll(startIndex = 0) {
  if (!playlist.value || playlist.value.playlistTracks.length === 0) return
  const tracks = playlist.value.playlistTracks.map((pt) => pt.track)
  player.playTrack(tracks[startIndex], tracks)
}

async function handleRename() {
  if (!playlist.value) return
  const name = window.prompt('Playlist name', playlist.value.name)
  if (!name || name === playlist.value.name) return
  playlist.value = await playlistsApi.updatePlaylist(playlist.value.id, { name })
  await playlistsStore.fetchAll(true)
}

async function handleDelete() {
  if (!playlist.value) return
  if (!window.confirm(`Delete playlist "${playlist.value.name}"? This cannot be undone.`)) return
  await playlistsStore.remove(playlist.value.id)
  router.push({ name: 'library' })
}

async function handleRemoveTrack(trackId: number) {
  if (!playlist.value) return
  await playlistsApi.removeTrackFromPlaylist(playlist.value.id, trackId)
  await load()
}

const isDragging = ref(false)
let dragFromIndex = -1
let dragCurrentIndex = -1
let dragStartY = 0
let dragRowHeight = 0
let dragWorkingOrder: PlaylistTrackItem[] = []

function handleDragStart(event: PointerEvent, index: number) {
  if (!playlist.value || event.button !== 0) return
  const row = (event.currentTarget as HTMLElement).closest('.track-row') as HTMLElement | null
  if (!row) return

  event.preventDefault()
  dragRowHeight = row.getBoundingClientRect().height
  dragFromIndex = index
  dragCurrentIndex = index
  dragStartY = event.clientY
  dragWorkingOrder = [...playlist.value.playlistTracks]
  isDragging.value = true

  window.addEventListener('pointermove', handleDragMove)
  window.addEventListener('pointerup', handleDragEnd)
}

function handleDragMove(event: PointerEvent) {
  if (!isDragging.value || !playlist.value || dragRowHeight === 0) return
  const deltaY = event.clientY - dragStartY
  if (Math.abs(deltaY) < dragRowHeight / 2) return

  const targetIndex = dragCurrentIndex + (deltaY > 0 ? 1 : -1)
  if (targetIndex < 0 || targetIndex >= dragWorkingOrder.length) return

  const [moved] = dragWorkingOrder.splice(dragCurrentIndex, 1)
  dragWorkingOrder.splice(targetIndex, 0, moved)
  dragCurrentIndex = targetIndex
  dragStartY = event.clientY
  playlist.value.playlistTracks = [...dragWorkingOrder]
}

async function handleDragEnd() {
  window.removeEventListener('pointermove', handleDragMove)
  window.removeEventListener('pointerup', handleDragEnd)
  isDragging.value = false

  if (!playlist.value || dragCurrentIndex === dragFromIndex) return

  const order = dragWorkingOrder.map((item) => item.track.id)
  try {
    await playlistsApi.reorderPlaylistTracks(playlist.value.id, order)
  } catch {
    await load()
  }
}

watch(searchQuery, () => {
  clearTimeout(debounceTimer)
  const title = searchQuery.value.trim()
  if (!title) {
    searchResults.value = []
    return
  }
  debounceTimer = setTimeout(async () => {
    isSearching.value = true
    try {
      searchResults.value = await fetchTracks({ title, itemsPerPage: 10 })
    } finally {
      isSearching.value = false
    }
  }, 350)
})

async function handleAddTrack(track: Track) {
  if (!playlist.value) return
  try {
    await playlistsApi.addTrackToPlaylist(playlist.value.id, track.id)
    await load()
  } catch {
    // likely already in the playlist
  }
}
</script>

<template>
  <div class="playlist-detail">
    <router-link :to="{ name: 'library' }" class="back-link">
      <Icon name="arrow-left" :size="16" /> Library
    </router-link>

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
          <span class="eyebrow">Playlist</span>
          <h1>{{ playlist.name }}</h1>
          <p v-if="playlist.description" class="description">{{ playlist.description }}</p>
          <span class="count">{{ playlist.playlistTracks.length }} tracks</span>
          <div class="actions">
            <Button size="sm" class="rounded-full" :disabled="playlist.playlistTracks.length === 0" @click="playAll()">
              <Icon name="play" :size="14" /> Play
            </Button>
            <Button size="sm" variant="outline" class="rounded-full" @click="handleRename">
              <Icon name="edit" :size="14" /> Rename
            </Button>
            <Button
              size="sm"
              variant="outline"
              class="rounded-full"
              @click="isSharePanelOpen = !isSharePanelOpen"
            >
              <Icon name="link" :size="14" /> Share
            </Button>
            <Button size="sm" variant="ghost" class="rounded-full" @click="handleDelete">
              <Icon name="trash" :size="14" /> Delete
            </Button>
          </div>

          <div v-if="isSharePanelOpen" class="share-panel">
            <div class="share-row">
              <span class="share-status">
                {{ shareState?.isPublic ? 'Anyone with the link can view this playlist.' : 'This playlist is private.' }}
              </span>
              <Button size="sm" variant="outline" class="rounded-full" :disabled="isShareToggling" @click="handleToggleShare">
                {{ shareState?.isPublic ? 'Make private' : 'Make public' }}
              </Button>
            </div>
            <div v-if="shareState?.isPublic" class="share-link-row">
              <Input :model-value="shareUrl" readonly class="share-link-input" @click="($event.target as HTMLInputElement)?.select()" />
              <Button size="sm" variant="outline" class="rounded-full" @click="handleCopyLink">
                <Icon :name="isCopied ? 'check' : 'copy'" :size="14" /> {{ isCopied ? 'Copied' : 'Copy' }}
              </Button>
            </div>
          </div>
        </div>
      </div>

      <div class="add-track">
        <Icon name="search" :size="16" />
        <Input v-model="searchQuery" placeholder="Add tracks to this playlist..." class="search-input" />
      </div>
      <ul v-if="searchQuery.trim()" class="search-results">
        <li v-if="isSearching" class="status-note">Searching...</li>
        <li v-else-if="searchResults.length === 0" class="status-note">No tracks found.</li>
        <li v-for="track in searchResults" :key="track.id" class="search-result-row">
          <span class="meta">
            <span class="title">{{ track.title }}</span>
            <span class="artist">{{ track.album.artist.name }}</span>
          </span>
          <Button variant="ghost" size="icon-sm" title="Add to playlist" @click="handleAddTrack(track)">
            <Icon name="plus" :size="14" />
          </Button>
        </li>
      </ul>

      <p v-if="playlist.playlistTracks.length === 0" class="empty-note">
        This playlist is empty. Search above to add your first track.
      </p>

      <TransitionGroup
        v-else
        tag="ol"
        name="track-reorder"
        class="track-list"
        :class="{ dragging: isDragging }"
      >
        <li
          v-for="(item, index) in playlist.playlistTracks"
          :key="item.id"
          class="track-row"
          :class="{ active: player.currentTrack?.id === item.track.id }"
        >
          <button
            class="drag-handle"
            type="button"
            title="Drag to reorder"
            @pointerdown="handleDragStart($event, index)"
          >
            <Icon name="grip" :size="16" />
          </button>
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
          <LikeButton :track="item.track" />
          <div class="row-actions">
            <Button variant="ghost" size="icon-sm" title="Remove from playlist" @click="handleRemoveTrack(item.track.id)">
              <Icon name="trash" :size="14" />
            </Button>
          </div>
        </li>
      </TransitionGroup>
    </template>
  </div>
</template>

<style scoped>
.playlist-detail {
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

.share-panel {
  display: flex;
  flex-direction: column;
  gap: 0.6rem;
  margin-top: 0.75rem;
  padding: 0.75rem 0.9rem;
  border-radius: var(--radius-md);
  background: var(--surface);
  border: 1px solid var(--border);
}

.share-row {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 0.75rem;
}

.share-status {
  font-size: 0.82rem;
  color: var(--text-muted);
}

.share-link-row {
  display: flex;
  align-items: center;
  gap: 0.5rem;
}

.share-link-input {
  flex: 1;
  min-width: 0;
  font-size: 0.82rem;
}

.add-track {
  display: flex;
  align-items: center;
  gap: 0.6rem;
  padding: 0.6rem 0.9rem;
  border-radius: var(--radius-pill);
  background: var(--surface);
  border: 1px solid var(--border);
  margin-bottom: 0.5rem;
  color: var(--text-faint);
}

.search-input {
  border: none;
  background: transparent;
  box-shadow: none;
  padding: 0;
  height: auto;
}

.search-results {
  margin-bottom: 1.5rem;
  border-radius: var(--radius-md);
  background: var(--surface);
  border: 1px solid var(--border);
  overflow: hidden;
}

.status-note {
  padding: 0.6rem 0.9rem;
  font-size: 0.82rem;
  color: var(--text-faint);
}

.search-result-row {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 0.6rem;
  padding: 0.5rem 0.9rem;
}

.search-result-row:hover {
  background: var(--surface-hover);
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

.row-actions {
  display: flex;
  gap: 0.15rem;
  flex-shrink: 0;
}

.drag-handle {
  display: grid;
  place-items: center;
  flex-shrink: 0;
  width: 24px;
  height: 32px;
  color: var(--text-faint);
  cursor: grab;
  touch-action: none;
}

.drag-handle:hover {
  color: var(--text);
}

.track-list.dragging {
  user-select: none;
}

.track-list.dragging .drag-handle {
  cursor: grabbing;
}

.track-reorder-move {
  transition: transform 0.2s ease;
}

@media (max-width: 480px) {
  .duration {
    display: none;
  }
  .actions {
    gap: 0.35rem;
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
