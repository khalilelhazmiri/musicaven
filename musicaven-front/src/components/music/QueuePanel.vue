<script setup lang="ts">
import { computed, ref } from 'vue'
import type { Track } from '@/types/music'
import { usePlayerStore } from '@/stores/player'
import { mediaUrl, formatDuration } from '@/lib/media'
import Icon from '@/components/icons/Icon.vue'
import { Button } from '@/components/ui/button'

const emit = defineEmits<{ close: [] }>()

const player = usePlayerStore()

const upcoming = computed(() => player.queue.slice(player.queueIndex + 1))

function handlePlay(index: number) {
  player.playAt(player.queueIndex + 1 + index)
}

function handleRemove(index: number) {
  player.removeFromQueue(player.queueIndex + 1 + index)
}

const isDragging = ref(false)
let dragCurrentIndex = -1
let dragStartY = 0
let dragRowHeight = 0
let dragWorking: Track[] = []

function handleDragStart(event: PointerEvent, index: number) {
  if (event.button !== 0) return
  const row = (event.currentTarget as HTMLElement).closest('.queue-row') as HTMLElement | null
  if (!row) return

  event.preventDefault()
  dragRowHeight = row.getBoundingClientRect().height
  dragCurrentIndex = index
  dragStartY = event.clientY
  dragWorking = [...upcoming.value]
  isDragging.value = true

  window.addEventListener('pointermove', handleDragMove)
  window.addEventListener('pointerup', handleDragEnd)
}

function handleDragMove(event: PointerEvent) {
  if (!isDragging.value || dragRowHeight === 0) return
  const deltaY = event.clientY - dragStartY
  if (Math.abs(deltaY) < dragRowHeight / 2) return

  const targetIndex = dragCurrentIndex + (deltaY > 0 ? 1 : -1)
  if (targetIndex < 0 || targetIndex >= dragWorking.length) return

  const [moved] = dragWorking.splice(dragCurrentIndex, 1)
  dragWorking.splice(targetIndex, 0, moved)
  dragCurrentIndex = targetIndex
  dragStartY = event.clientY
  player.reorderUpcoming([...dragWorking])
}

function handleDragEnd() {
  window.removeEventListener('pointermove', handleDragMove)
  window.removeEventListener('pointerup', handleDragEnd)
  isDragging.value = false
}
</script>

<template>
  <div class="queue-panel glass">
    <div class="queue-header">
      <h3>Queue</h3>
      <Button variant="ghost" size="icon-sm" title="Close queue" @click="emit('close')">
        <Icon name="close" :size="16" />
      </Button>
    </div>

    <div class="queue-body">
      <section v-if="player.currentTrack" class="queue-section">
        <h4>Now playing</h4>
        <div class="queue-row now-playing">
          <div
            class="cover-sm"
            :style="mediaUrl(player.currentTrack.album.coverUrl) ? { backgroundImage: `url(${mediaUrl(player.currentTrack.album.coverUrl)})` } : {}"
          >
            <Icon name="play" :size="14" />
          </div>
          <span class="meta">
            <span class="title">{{ player.currentTrack.title }}</span>
            <span class="artist">{{ player.currentTrack.album.artist.name }}</span>
          </span>
        </div>
      </section>

      <section class="queue-section">
        <h4>Next up</h4>
        <p v-if="upcoming.length === 0" class="empty-note">No more tracks queued.</p>
        <TransitionGroup
          v-else
          tag="ol"
          name="queue-reorder"
          class="queue-list"
          :class="{ dragging: isDragging }"
        >
          <li v-for="(track, index) in upcoming" :key="track.id" class="queue-row">
            <button
              class="drag-handle"
              type="button"
              title="Drag to reorder"
              @pointerdown="handleDragStart($event, index)"
            >
              <Icon name="grip" :size="16" />
            </button>
            <button class="track-main" @click="handlePlay(index)">
              <div
                class="cover-sm"
                :style="mediaUrl(track.album.coverUrl) ? { backgroundImage: `url(${mediaUrl(track.album.coverUrl)})` } : {}"
              >
                <Icon name="play" :size="14" />
              </div>
              <span class="meta">
                <span class="title">{{ track.title }}</span>
                <span class="artist">{{ track.album.artist.name }}</span>
              </span>
            </button>
            <span class="duration">{{ formatDuration(track.duration) }}</span>
            <Button variant="ghost" size="icon-sm" title="Remove from queue" @click="handleRemove(index)">
              <Icon name="trash" :size="14" />
            </Button>
          </li>
        </TransitionGroup>
      </section>
    </div>
  </div>
</template>

<style scoped>
.queue-panel {
  position: fixed;
  right: 1.5rem;
  bottom: 92px;
  width: min(360px, calc(100vw - 2rem));
  max-height: min(440px, 60vh);
  display: flex;
  flex-direction: column;
  border-radius: var(--radius-md);
  box-shadow: var(--shadow-soft);
  z-index: 20;
}

.queue-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 0.85rem 1rem;
  border-bottom: 1px solid var(--border);
  flex-shrink: 0;
}

.queue-header h3 {
  font-size: 0.95rem;
}

.queue-body {
  overflow-y: auto;
  padding: 0.75rem 0.5rem;
  display: flex;
  flex-direction: column;
  gap: 1rem;
}

.queue-section h4 {
  font-family: var(--sans);
  font-size: 0.72rem;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.06em;
  color: var(--text-faint);
  padding: 0 0.5rem;
  margin-bottom: 0.4rem;
}

.empty-note {
  padding: 0 0.5rem;
  font-size: 0.82rem;
  color: var(--text-faint);
}

.queue-list {
  display: flex;
  flex-direction: column;
  gap: 0.1rem;
}

.queue-row {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  padding: 0.4rem 0.5rem;
  border-radius: var(--radius-sm);
}

.queue-row:not(.now-playing):hover {
  background: var(--surface-hover);
}

.queue-row.now-playing {
  color: var(--text);
}

.drag-handle {
  display: grid;
  place-items: center;
  flex-shrink: 0;
  width: 20px;
  height: 28px;
  color: var(--text-faint);
  cursor: grab;
  touch-action: none;
}

.drag-handle:hover {
  color: var(--text);
}

.queue-list.dragging {
  user-select: none;
}

.queue-list.dragging .drag-handle {
  cursor: grabbing;
}

.queue-reorder-move {
  transition: transform 0.2s ease;
}

.track-main {
  display: flex;
  align-items: center;
  gap: 0.6rem;
  flex: 1;
  min-width: 0;
  text-align: left;
}

.cover-sm {
  width: 34px;
  height: 34px;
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
  font-size: 0.85rem;
  font-weight: 600;
  color: var(--text);
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.artist {
  font-size: 0.76rem;
  color: var(--text-faint);
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.duration {
  font-size: 0.76rem;
  color: var(--text-faint);
  flex-shrink: 0;
}

@media (max-width: 860px) {
  .queue-panel {
    bottom: 150px;
    right: 1rem;
  }
}
</style>
